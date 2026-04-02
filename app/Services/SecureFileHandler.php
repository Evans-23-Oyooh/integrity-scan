<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SecureFileHandler
{
    private const ALLOWED_EXTENSIONS = ['txt', 'pdf', 'doc', 'docx'];
    private const ALLOWED_MIME_TYPES = [
        'text/plain',
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    ];
    private const MAX_FILE_SIZE = 4 * 1024 * 1024; // 4MB
    private const TEMP_DIR = 'temp/file-extraction';

    public function validateAndExtractText(UploadedFile $file): string
    {
        $this->validateFile($file);
        $tempPath = $this->createSandboxedPath();

        try {
            $extension = strtolower($file->getClientOriginalExtension());
            $realPath = $file->getRealPath();

            // Validate real path is within upload directory
            $this->validateRealPath($realPath);

            $text = match ($extension) {
                'txt' => $this->extractTextFromTxt($realPath),
                'pdf' => $this->extractTextFromPDF($realPath),
                'docx' => $this->extractTextFromDocx($realPath, $tempPath),
                'doc' => $this->extractTextFromDoc($realPath),
                default => throw new \Exception('Unsupported file format.'),
            };

            if (empty(trim($text))) {
                throw new \Exception('Could not extract text from file. Please ensure it contains readable text.');
            }

            return trim($text);
        } finally {
            $this->cleanupSandbox($tempPath);
        }
    }

    private function validateFile(UploadedFile $file): void
    {
        // Check file size
        if ($file->getSize() > self::MAX_FILE_SIZE) {
            throw new \Exception('File size must not exceed 4MB.');
        }

        // Check extension
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            throw new \Exception('File type not allowed. Supported: TXT, PDF, DOC, DOCX.');
        }

        // Check MIME type
        $mimeType = $file->getMimeType();
        if (!in_array($mimeType, self::ALLOWED_MIME_TYPES, true)) {
            throw new \Exception('Invalid file MIME type. Please upload a valid document.');
        }
    }

    private function validateRealPath(string $realPath): void
    {
        $realPath = realpath($realPath);
        if ($realPath === false) {
            throw new \Exception('Invalid file path.');
        }

        // Ensure path is within upload directory
        $uploadDir = realpath(storage_path('app/uploads'));
        if ($uploadDir === false || strpos($realPath, $uploadDir) !== 0) {
            throw new \Exception('File path validation failed.');
        }
    }

    private function createSandboxedPath(): string
    {
        $tempDir = storage_path(self::TEMP_DIR . '/' . Str::random(16));
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        return $tempDir;
    }

    private function cleanupSandbox(string $tempPath): void
    {
        if (is_dir($tempPath)) {
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($tempPath, \RecursiveDirectoryIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($files as $file) {
                if ($file->isDir()) {
                    rmdir($file->getRealPath());
                } else {
                    unlink($file->getRealPath());
                }
            }
            rmdir($tempPath);
        }
    }

    private function extractTextFromTxt(string $filePath): string
    {
        $content = file_get_contents($filePath);
        if ($content === false) {
            throw new \Exception('Failed to read text file.');
        }
        return preg_replace('/\s+/', ' ', trim($content));
    }

    private function extractTextFromPDF(string $filePath): string
    {
        try {
            $parser = new \Smalot\PdfParser\Parser();
            $pdf = $parser->parseFile($filePath);
            $text = $pdf->getText();
            return preg_replace('/\s+/', ' ', trim($text));
        } catch (\Exception $e) {
            throw new \Exception('Failed to parse PDF: ' . $e->getMessage());
        }
    }

    private function extractTextFromDocx(string $filePath, string $tempPath): string
    {
        try {
            $zip = new \ZipArchive();
            if ($zip->open($filePath) !== true) {
                throw new \Exception('Could not open DOCX file.');
            }

            $xml = $zip->getFromName('word/document.xml');
            $zip->close();

            if ($xml === false) {
                throw new \Exception('Could not extract document.xml from DOCX.');
            }

            $dom = new \DOMDocument();
            if (!$dom->loadXML($xml)) {
                throw new \Exception('Invalid XML in DOCX file.');
            }

            $text = $dom->textContent;
            return preg_replace('/\s+/', ' ', trim($text));
        } catch (\Exception $e) {
            throw new \Exception('Failed to parse DOCX: ' . $e->getMessage());
        }
    }

    private function extractTextFromDoc(string $filePath): string
    {
        $content = file_get_contents($filePath);
        if ($content === false) {
            throw new \Exception('Failed to read DOC file.');
        }

        // Remove binary data and extract readable text
        $text = preg_replace('/[\x00-\x08\x0B-\x0C\x0E-\x1F\x7F-\xFF]/', '', $content);
        $text = preg_replace('/\s+/', ' ', trim($text));

        if (strlen($text) < 50) {
            throw new \Exception('Could not extract sufficient text from DOC file. Please convert to DOCX or TXT.');
        }

        return $text;
    }
}

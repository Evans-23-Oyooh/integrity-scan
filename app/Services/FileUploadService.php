<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileUploadService
{
    /**
     * Supported file types and their configurations
     */
    private const SUPPORTED_TYPES = [
        'text' => ['txt', 'text/plain'],
        'pdf' => ['pdf', 'application/pdf'],
        'word' => ['doc', 'docx', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
        'image' => ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'image/jpeg', 'image/png', 'image/gif', 'image/bmp'],
        'audio' => ['mp3', 'wav', 'ogg', 'm4a', 'audio/mpeg', 'audio/wav', 'audio/ogg', 'audio/mp4']
    ];

    /**
     * Maximum file sizes (in KB)
     */
    private const MAX_SIZES = [
        'text' => 5120,      // 5MB
        'pdf' => 10240,      // 10MB
        'word' => 10240,     // 10MB
        'image' => 5120,     // 5MB
        'audio' => 51200,    // 50MB
        'default' => 10240   // 10MB
    ];

    /**
     * Extract text from uploaded file
     */
    public function extractText(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $mimeType = $file->getMimeType();

        // Validate file
        $this->validateFile($file);

        try {
            switch ($extension) {
                case 'txt':
                    return $this->extractFromText($file);
                
                case 'pdf':
                    return $this->extractFromPDF($file);
                
                case 'doc':
                case 'docx':
                    return $this->extractFromWord($file);
                
                default:
                    throw new \Exception("Unsupported file type: {$extension}");
            }
        } catch (\Exception $e) {
            throw new \Exception("Error extracting text from file: " . $e->getMessage());
        }
    }

    /**
     * Validate uploaded file
     */
    public function validateFile(UploadedFile $file): bool
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $size = $file->getSize() / 1024; // Convert to KB

        // Check if file type is supported
        $isSupported = false;
        $fileType = 'default';

        foreach (self::SUPPORTED_TYPES as $type => $extensions) {
            if (in_array($extension, $extensions)) {
                $isSupported = true;
                $fileType = $type;
                break;
            }
        }

        if (!$isSupported) {
            throw new \Exception("File type '{$extension}' is not supported.");
        }

        // Check file size
        $maxSize = self::MAX_SIZES[$fileType] ?? self::MAX_SIZES['default'];
        if ($size > $maxSize) {
            $maxSizeMB = round($maxSize / 1024, 2);
            throw new \Exception("File size exceeds maximum allowed size of {$maxSizeMB}MB.");
        }

        // Check if file is readable
        if (!$file->isValid()) {
            throw new \Exception("File upload failed or file is corrupted.");
        }

        return true;
    }

    /**
     * Extract text from TXT file
     */
    private function extractFromText(UploadedFile $file): string
    {
        $content = file_get_contents($file->getRealPath());
        
        if ($content === false) {
            throw new \Exception("Failed to read text file.");
        }

        // Clean up encoding issues
        $content = mb_convert_encoding($content, 'UTF-8', 'UTF-8');
        
        return trim($content);
    }

    /**
     * Extract text from PDF file
     */
    private function extractFromPDF(UploadedFile $file): string
    {
        try {
            $parser = new \Smalot\PdfParser\Parser();
            $pdf = $parser->parseFile($file->getRealPath());
            $text = $pdf->getText();
            
            // Clean up the text
            $text = preg_replace('/\s+/', ' ', $text);
            $text = trim($text);
            
            if (empty($text)) {
                throw new \Exception("PDF appears to be empty or contains only images.");
            }
            
            return $text;
        } catch (\Exception $e) {
            throw new \Exception("Failed to parse PDF: " . $e->getMessage());
        }
    }

    /**
     * Extract text from Word document
     */
    private function extractFromWord(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if ($extension === 'docx') {
            $zip = new \ZipArchive();
            if ($zip->open($file->getRealPath()) === true) {
                $xml = $zip->getFromName('word/document.xml');
                $zip->close();
                if ($xml) {
                    $dom = new \DOMDocument();
                    @$dom->loadXML($xml);
                    $text = preg_replace('/\s+/', ' ', trim($dom->textContent));
                    if (strlen($text) < 10) {
                        throw new \Exception('Could not extract text from DOCX file.');
                    }
                    return $text;
                }
            }
            throw new \Exception('Could not open DOCX file.');
        }

        // .doc — basic binary extraction
        $content = file_get_contents($file->getRealPath());
        $text    = preg_replace('/[\x00-\x08\x0B-\x0C\x0E-\x1F\x7F-\xFF]/', '', $content);
        $text    = preg_replace('/\s+/', ' ', trim($text));

        if (strlen($text) < 50) {
            throw new \Exception('Could not extract sufficient text from DOC file. Please convert to DOCX or TXT.');
        }

        return $text;
    }

    /**
     * Save uploaded file to storage
     */
    public function saveFile(UploadedFile $file, string $directory = 'uploads'): array
    {
        $this->validateFile($file);

        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $filename = time() . '_' . uniqid() . '.' . $extension;
        
        // Store file
        $path = $file->storeAs("public/{$directory}", $filename);
        
        return [
            'path' => $path,
            'filename' => $filename,
            'original_name' => $originalName,
            'size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'url' => Storage::url($path)
        ];
    }

    /**
     * Delete file from storage
     */
    public function deleteFile(string $path): bool
    {
        if (Storage::exists($path)) {
            return Storage::delete($path);
        }
        return false;
    }

    /**
     * Get file information
     */
    public function getFileInfo(UploadedFile $file): array
    {
        return [
            'name' => $file->getClientOriginalName(),
            'extension' => $file->getClientOriginalExtension(),
            'size' => $file->getSize(),
            'size_kb' => round($file->getSize() / 1024, 2),
            'size_mb' => round($file->getSize() / (1024 * 1024), 2),
            'mime_type' => $file->getMimeType(),
            'is_valid' => $file->isValid()
        ];
    }

    /**
     * Get supported file types
     */
    public static function getSupportedTypes(): array
    {
        return self::SUPPORTED_TYPES;
    }

    /**
     * Get max file sizes
     */
    public static function getMaxSizes(): array
    {
        return self::MAX_SIZES;
    }

    /**
     * Format file size for display
     */
    public static function formatFileSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));
        
        return round($bytes, 2) . ' ' . $units[$pow];
    }

    /**
     * Check if file type is supported
     */
    public static function isSupported(string $extension): bool
    {
        foreach (self::SUPPORTED_TYPES as $extensions) {
            if (in_array(strtolower($extension), $extensions)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Get file type category
     */
    public static function getFileTypeCategory(string $extension): ?string
    {
        foreach (self::SUPPORTED_TYPES as $type => $extensions) {
            if (in_array(strtolower($extension), $extensions)) {
                return $type;
            }
        }
        return null;
    }
}

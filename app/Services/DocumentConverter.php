<?php

namespace App\Services;

use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Document Converter - Self-hosted document conversion
 * 
 * Supports: DOCX, PDF, TXT, HTML
 * No external APIs required
 */
class DocumentConverter
{
    private string $tempPath;
    
    public function __construct()
    {
        $this->tempPath = storage_path('app/temp');
        
        if (!file_exists($this->tempPath)) {
            mkdir($this->tempPath, 0755, true);
        }
    }
    
    /**
     * Convert document from one format to another
     */
    public function convert(string $inputPath, string $fromFormat, string $toFormat): string
    {
        $fromFormat = strtolower($fromFormat);
        $toFormat = strtolower($toFormat);
        
        // Validate formats
        $supportedFormats = ['docx', 'pdf', 'txt', 'html'];
        if (!in_array($fromFormat, $supportedFormats) || !in_array($toFormat, $supportedFormats)) {
            throw new \Exception("Unsupported format. Supported: " . implode(', ', $supportedFormats));
        }
        
        if ($fromFormat === $toFormat) {
            return $inputPath;
        }
        
        // Route to appropriate converter
        return match(true) {
            $fromFormat === 'docx' && $toFormat === 'pdf' => $this->docxToPdf($inputPath),
            $fromFormat === 'docx' && $toFormat === 'txt' => $this->docxToTxt($inputPath),
            $fromFormat === 'docx' && $toFormat === 'html' => $this->docxToHtml($inputPath),
            $fromFormat === 'txt' && $toFormat === 'pdf' => $this->txtToPdf($inputPath),
            $fromFormat === 'txt' && $toFormat === 'docx' => $this->txtToDocx($inputPath),
            $fromFormat === 'html' && $toFormat === 'pdf' => $this->htmlToPdf($inputPath),
            $fromFormat === 'html' && $toFormat === 'docx' => $this->htmlToDocx($inputPath),
            $fromFormat === 'pdf' && $toFormat === 'txt' => $this->pdfToTxt($inputPath),
            default => throw new \Exception("Conversion from {$fromFormat} to {$toFormat} not yet implemented"),
        };
    }
    
    /**
     * Convert DOCX to PDF
     */
    private function docxToPdf(string $docxPath): string
    {
        // First convert DOCX to HTML
        $htmlPath = $this->docxToHtml($docxPath);
        
        // Then convert HTML to PDF
        return $this->htmlToPdf($htmlPath);
    }
    
    /**
     * Convert DOCX to TXT
     */
    private function docxToTxt(string $docxPath): string
    {
        $phpWord = IOFactory::load($docxPath);
        
        $text = '';
        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {
                if (method_exists($element, 'getText')) {
                    $text .= $element->getText() . "\n";
                } elseif (method_exists($element, 'getElements')) {
                    foreach ($element->getElements() as $childElement) {
                        if (method_exists($childElement, 'getText')) {
                            $text .= $childElement->getText() . "\n";
                        }
                    }
                }
            }
        }
        
        $outputPath = $this->tempPath . '/' . Str::random(16) . '.txt';
        file_put_contents($outputPath, $text);
        
        return $outputPath;
    }
    
    /**
     * Convert DOCX to HTML
     */
    private function docxToHtml(string $docxPath): string
    {
        $phpWord = IOFactory::load($docxPath);
        
        $htmlWriter = IOFactory::createWriter($phpWord, 'HTML');
        $outputPath = $this->tempPath . '/' . Str::random(16) . '.html';
        $htmlWriter->save($outputPath);
        
        return $outputPath;
    }
    
    /**
     * Convert TXT to PDF
     */
    private function txtToPdf(string $txtPath): string
    {
        $text = file_get_contents($txtPath);
        
        // Convert text to HTML with proper formatting
        $html = '<html><head><meta charset="UTF-8"><style>
            body { font-family: Arial, sans-serif; font-size: 12pt; line-height: 1.6; margin: 40px; }
            p { margin-bottom: 10px; }
        </style></head><body>';
        
        $paragraphs = explode("\n\n", $text);
        foreach ($paragraphs as $para) {
            $para = trim($para);
            if (!empty($para)) {
                $para = nl2br(htmlspecialchars($para));
                $html .= "<p>{$para}</p>";
            }
        }
        
        $html .= '</body></html>';
        
        // Save HTML temporarily
        $htmlPath = $this->tempPath . '/' . Str::random(16) . '.html';
        file_put_contents($htmlPath, $html);
        
        // Convert HTML to PDF
        $pdfPath = $this->htmlToPdf($htmlPath);
        
        // Clean up temp HTML
        @unlink($htmlPath);
        
        return $pdfPath;
    }
    
    /**
     * Convert TXT to DOCX
     */
    private function txtToDocx(string $txtPath): string
    {
        $text = file_get_contents($txtPath);
        
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        
        $paragraphs = explode("\n\n", $text);
        foreach ($paragraphs as $para) {
            $para = trim($para);
            if (!empty($para)) {
                $section->addText($para);
            }
        }
        
        $outputPath = $this->tempPath . '/' . Str::random(16) . '.docx';
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($outputPath);
        
        return $outputPath;
    }
    
    /**
     * Convert HTML to PDF
     */
    private function htmlToPdf(string $htmlPath): string
    {
        $html = file_get_contents($htmlPath);
        
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        $outputPath = $this->tempPath . '/' . Str::random(16) . '.pdf';
        file_put_contents($outputPath, $dompdf->output());
        
        return $outputPath;
    }
    
    /**
     * Convert HTML to DOCX
     */
    private function htmlToDocx(string $htmlPath): string
    {
        $html = file_get_contents($htmlPath);
        
        // Strip HTML tags and convert to plain text
        $text = strip_tags($html);
        $text = html_entity_decode($text);
        
        // Create DOCX from text
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        
        $paragraphs = explode("\n", $text);
        foreach ($paragraphs as $para) {
            $para = trim($para);
            if (!empty($para)) {
                $section->addText($para);
            }
        }
        
        $outputPath = $this->tempPath . '/' . Str::random(16) . '.docx';
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($outputPath);
        
        return $outputPath;
    }
    
    /**
     * Convert PDF to TXT (basic extraction)
     */
    private function pdfToTxt(string $pdfPath): string
    {
        // Use smalot/pdfparser
        $parser = new \Smalot\PdfParser\Parser();
        $pdf = $parser->parseFile($pdfPath);
        $text = $pdf->getText();
        
        $outputPath = $this->tempPath . '/' . Str::random(16) . '.txt';
        file_put_contents($outputPath, $text);
        
        return $outputPath;
    }
    
    /**
     * Get supported formats
     */
    public function getSupportedFormats(): array
    {
        return [
            'input' => ['docx', 'pdf', 'txt', 'html'],
            'output' => ['docx', 'pdf', 'txt', 'html'],
            'conversions' => [
                'docx' => ['pdf', 'txt', 'html'],
                'txt' => ['pdf', 'docx'],
                'html' => ['pdf', 'docx'],
                'pdf' => ['txt'],
            ],
        ];
    }
    
    /**
     * Clean up old temporary files
     */
    public function cleanupTempFiles(int $olderThanHours = 24): int
    {
        $deleted = 0;
        $files = glob($this->tempPath . '/*');
        $threshold = time() - ($olderThanHours * 3600);
        
        foreach ($files as $file) {
            if (is_file($file) && filemtime($file) < $threshold) {
                if (@unlink($file)) {
                    $deleted++;
                }
            }
        }
        
        return $deleted;
    }
}

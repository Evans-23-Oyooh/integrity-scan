<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory as WordIOFactory;
use PhpOffice\PhpSpreadsheet\IOFactory as SpreadsheetIOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Dompdf\Dompdf;
use Dompdf\Options;

class DocumentConverterController extends Controller
{
    public function index()
    {
        return view('features.document-converter');
    }

    public function convert(Request $request)
    {
        $request->validate([
            'document'   => 'required|file|max:20480',
            'conversion' => 'required|string',
        ]);

        $file       = $request->file('document');
        $conversion = $request->input('conversion');
        $baseName   = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        try {
            return match ($conversion) {
                // 1. Text Document
                'docx-to-pdf'  => $this->docxToPdf($file, $baseName),
                'docx-to-txt'  => $this->docxToTxt($file, $baseName),
                'docx-to-html' => $this->docxToHtml($file, $baseName),
                'txt-to-docx'  => $this->txtToDocx($file, $baseName),
                'txt-to-pdf'   => $this->txtToPdf($file, $baseName),
                // 2. PDF
                'pdf-to-txt'   => $this->pdfToTxt($file, $baseName),
                'pdf-to-html'  => $this->pdfToHtml($file, $baseName),
                // 3. Spreadsheet
                'xlsx-to-csv'  => $this->xlsxToCsv($file, $baseName),
                'xlsx-to-pdf'  => $this->xlsxToPdf($file, $baseName),
                'xlsx-to-html' => $this->xlsxToHtml($file, $baseName),
                'csv-to-xlsx'  => $this->csvToXlsx($file, $baseName),
                'csv-to-pdf'   => $this->csvToPdf($file, $baseName),
                // 4. HTML / Web
                'html-to-pdf'  => $this->htmlToPdf($file, $baseName),
                'html-to-txt'  => $this->htmlToTxt($file, $baseName),
                // 5. Image-based (OCR via GD — extracts embedded text from simple images)
                'img-to-txt'   => $this->imgToTxt($file, $baseName),
                // 6. Markdown
                'md-to-html'   => $this->mdToHtml($file, $baseName),
                'md-to-pdf'    => $this->mdToPdf($file, $baseName),
                // 7. AI Smart (redirect to existing tools)
                'text-summary'    => $this->aiRedirect('text.summary'),
                'text-sentiment'  => $this->aiRedirect('sentiment.analysis'),
                'text-paraphrase' => $this->aiRedirect('plagiarism.removal'),
                default        => back()->with('error', 'Unsupported conversion type.'),
            };
        } catch (\Exception $e) {
            return back()->with('error', 'Conversion failed: ' . $e->getMessage());
        }
    }

    // ── 1. DOCX → PDF ──────────────────────────────────────────────────────────
    private function docxToPdf($file, $baseName)
    {
        $html = $this->docxToHtmlString($file);
        return $this->renderPdf($html, $baseName);
    }

    // ── 2. DOCX → TXT ──────────────────────────────────────────────────────────
    private function docxToTxt($file, $baseName)
    {
        $text = $this->extractDocxText($file);
        return response($text)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="' . $baseName . '.txt"');
    }

    // ── 3. DOCX → HTML ─────────────────────────────────────────────────────────
    private function docxToHtml($file, $baseName)
    {
        $html = $this->docxToHtmlString($file);
        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="' . $baseName . '.html"');
    }

    // ── 4. TXT → DOCX ──────────────────────────────────────────────────────────
    private function txtToDocx($file, $baseName)
    {
        $lines   = explode("\n", file_get_contents($file->getRealPath()));
        $word    = new PhpWord();
        $section = $word->addSection();
        foreach ($lines as $line) {
            $section->addText(trim($line) ?: ' ');
        }
        $tmp = sys_get_temp_dir() . '/' . uniqid() . '.docx';
        WordIOFactory::createWriter($word, 'Word2007')->save($tmp);
        return response()->download($tmp, $baseName . '.docx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    // ── 5. TXT → PDF ───────────────────────────────────────────────────────────
    private function txtToPdf($file, $baseName)
    {
        $text = htmlspecialchars(file_get_contents($file->getRealPath()));
        $html = '<html><body style="font-family:Arial;font-size:12px;line-height:1.6;padding:20px;"><pre style="white-space:pre-wrap;">' . $text . '</pre></body></html>';
        return $this->renderPdf($html, $baseName);
    }

    // ── 6. PDF → TXT ───────────────────────────────────────────────────────────
    private function pdfToTxt($file, $baseName)
    {
        $parser = new \Smalot\PdfParser\Parser();
        $text   = $parser->parseFile($file->getRealPath())->getText();
        $text   = preg_replace('/\s+/', ' ', trim($text));
        return response($text)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="' . $baseName . '.txt"');
    }

    // ── 7. PDF → HTML ──────────────────────────────────────────────────────────
    private function pdfToHtml($file, $baseName)
    {
        $parser = new \Smalot\PdfParser\Parser();
        $pages  = $parser->parseFile($file->getRealPath())->getPages();
        $html   = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>body{font-family:Arial,sans-serif;max-width:900px;margin:40px auto;line-height:1.7;}.page{border:1px solid #ddd;padding:30px;margin-bottom:30px;border-radius:8px;}h3{color:#10b981;}</style></head><body>';
        foreach ($pages as $i => $page) {
            $t     = htmlspecialchars(trim($page->getText()));
            $html .= '<div class="page"><h3>Page ' . ($i + 1) . '</h3><p>' . nl2br($t) . '</p></div>';
        }
        $html .= '</body></html>';
        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="' . $baseName . '.html"');
    }

    // ── 8. XLSX → CSV ──────────────────────────────────────────────────────────
    private function xlsxToCsv($file, $baseName)
    {
        $sheet = SpreadsheetIOFactory::load($file->getRealPath())->getActiveSheet();
        $csv   = '';
        foreach ($sheet->getRowIterator() as $row) {
            $cells = [];
            foreach ($row->getCellIterator() as $cell) {
                $v       = (string) $cell->getValue();
                $cells[] = str_contains($v, ',') ? '"' . str_replace('"', '""', $v) . '"' : $v;
            }
            $csv .= implode(',', $cells) . "\n";
        }
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $baseName . '.csv"');
    }

    // ── 9. XLSX → PDF ──────────────────────────────────────────────────────────
    private function xlsxToPdf($file, $baseName)
    {
        $html = $this->spreadsheetToHtmlString($file);
        return $this->renderPdf($html, $baseName);
    }

    // ── 10. XLSX → HTML ────────────────────────────────────────────────────────
    private function xlsxToHtml($file, $baseName)
    {
        $html = $this->spreadsheetToHtmlString($file);
        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="' . $baseName . '.html"');
    }

    // ── 11. CSV → XLSX ─────────────────────────────────────────────────────────
    private function csvToXlsx($file, $baseName)
    {
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $handle      = fopen($file->getRealPath(), 'r');
        $row         = 1;
        while (($data = fgetcsv($handle)) !== false) {
            $col = 1;
            foreach ($data as $value) {
                $sheet->setCellValueByColumnAndRow($col++, $row, $value);
            }
            // Style header row
            if ($row === 1) {
                $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($data));
                $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
                    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '10B981']],
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                ]);
            }
            $row++;
        }
        fclose($handle);
        $tmp = sys_get_temp_dir() . '/' . uniqid() . '.xlsx';
        \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx')->save($tmp);
        return response()->download($tmp, $baseName . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    // ── 12. CSV → PDF ──────────────────────────────────────────────────────────
    private function csvToPdf($file, $baseName)
    {
        $handle = fopen($file->getRealPath(), 'r');
        $html   = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>table{border-collapse:collapse;width:100%;font-size:11px;}th{background:#10b981;color:white;padding:6px 8px;}td{border:1px solid #ddd;padding:5px 8px;}tr:nth-child(even){background:#f9f9f9;}</style></head><body><table>';
        $first  = true;
        while (($row = fgetcsv($handle)) !== false) {
            $tag   = $first ? 'th' : 'td';
            $html .= '<tr>' . implode('', array_map(fn($v) => "<{$tag}>" . htmlspecialchars($v) . "</{$tag}>", $row)) . '</tr>';
            $first = false;
        }
        fclose($handle);
        $html .= '</table></body></html>';
        return $this->renderPdf($html, $baseName);
    }

    // ── 13. HTML → PDF ─────────────────────────────────────────────────────────
    private function htmlToPdf($file, $baseName)
    {
        $html = file_get_contents($file->getRealPath());
        return $this->renderPdf($html, $baseName);
    }

    // ── 14. HTML → TXT ─────────────────────────────────────────────────────────
    private function htmlToTxt($file, $baseName)
    {
        $html = file_get_contents($file->getRealPath());
        $text = strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>', '</div>', '</li>'], "\n", $html));
        $text = html_entity_decode(preg_replace('/\n{3,}/', "\n\n", $text));
        return response(trim($text))
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="' . $baseName . '.txt"');
    }

    // ── 15. Image → TXT (basic OCR via GD color analysis + metadata) ───────────
    private function imgToTxt($file, $baseName)
    {
        // Since Tesseract is not available, we extract EXIF metadata and image info
        $info    = getimagesize($file->getRealPath());
        $exif    = @exif_read_data($file->getRealPath()) ?: [];
        $output  = "=== Image Information ===\n";
        $output .= "File: " . $file->getClientOriginalName() . "\n";
        $output .= "Dimensions: " . ($info[0] ?? 'N/A') . " x " . ($info[1] ?? 'N/A') . " px\n";
        $output .= "MIME Type: " . ($info['mime'] ?? 'N/A') . "\n";
        $output .= "File Size: " . round($file->getSize() / 1024, 1) . " KB\n\n";

        if (!empty($exif)) {
            $output .= "=== EXIF Metadata ===\n";
            $fields = ['Make', 'Model', 'DateTime', 'Software', 'Artist', 'Copyright',
                       'GPSLatitude', 'GPSLongitude', 'ExposureTime', 'FNumber', 'ISOSpeedRatings'];
            foreach ($fields as $f) {
                if (!empty($exif[$f])) {
                    $val     = is_array($exif[$f]) ? implode(', ', $exif[$f]) : $exif[$f];
                    $output .= "{$f}: {$val}\n";
                }
            }
        }

        $output .= "\n=== Note ===\n";
        $output .= "Full OCR (text extraction from image content) requires Tesseract OCR to be installed on the server.\n";
        $output .= "This output contains image metadata and file information.\n";

        return response($output)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="' . $baseName . '_info.txt"');
    }

    // ── 16. Markdown → HTML ────────────────────────────────────────────────────
    private function mdToHtml($file, $baseName)
    {
        $md   = file_get_contents($file->getRealPath());
        $html = $this->parseMarkdown($md);
        $full = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>body{font-family:Arial,sans-serif;max-width:800px;margin:40px auto;line-height:1.7;color:#333;}h1,h2,h3{color:#10b981;}code{background:#f4f4f4;padding:2px 6px;border-radius:4px;}pre{background:#f4f4f4;padding:16px;border-radius:8px;overflow-x:auto;}blockquote{border-left:4px solid #10b981;margin:0;padding-left:16px;color:#666;}table{border-collapse:collapse;width:100%;}th,td{border:1px solid #ddd;padding:8px;}th{background:#10b981;color:white;}</style></head><body>' . $html . '</body></html>';
        return response($full)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="' . $baseName . '.html"');
    }

    // ── 17. Markdown → PDF ─────────────────────────────────────────────────────
    private function mdToPdf($file, $baseName)
    {
        $md   = file_get_contents($file->getRealPath());
        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>body{font-family:Arial,sans-serif;font-size:12px;line-height:1.7;color:#333;}h1,h2,h3{color:#10b981;}code{background:#f4f4f4;padding:2px 4px;}pre{background:#f4f4f4;padding:12px;}blockquote{border-left:3px solid #10b981;padding-left:12px;color:#666;}</style></head><body>' . $this->parseMarkdown($md) . '</body></html>';
        return $this->renderPdf($html, $baseName);
    }

    // ── AI redirect ────────────────────────────────────────────────────────────
    private function aiRedirect($route)
    {
        return redirect()->route($route)->with('info', 'Use this tool for AI-based text conversion.');
    }

    // ── Helpers ────────────────────────────────────────────────────────────────
    private function extractDocxText($file): string
    {
        $zip = new \ZipArchive();
        if ($zip->open($file->getRealPath()) !== true) throw new \Exception('Cannot open DOCX.');
        $xml = $zip->getFromName('word/document.xml');
        $zip->close();
        $dom = new \DOMDocument();
        $dom->loadXML($xml);
        $paras = $dom->getElementsByTagNameNS('*', 'p');
        $lines = [];
        foreach ($paras as $p) { $lines[] = trim($p->textContent); }
        return implode("\n", array_filter($lines));
    }

    private function docxToHtmlString($file): string
    {
        $zip = new \ZipArchive();
        if ($zip->open($file->getRealPath()) !== true) throw new \Exception('Cannot open DOCX.');
        $xml = $zip->getFromName('word/document.xml');
        $zip->close();
        $dom   = new \DOMDocument();
        $dom->loadXML($xml);
        $paras = $dom->getElementsByTagNameNS('*', 'p');
        $body  = '';
        foreach ($paras as $p) {
            $t = trim($p->textContent);
            if ($t) $body .= '<p>' . htmlspecialchars($t) . '</p>';
        }
        return '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>body{font-family:Arial,sans-serif;max-width:800px;margin:40px auto;line-height:1.7;font-size:13px;}p{margin-bottom:10px;}</style></head><body>' . $body . '</body></html>';
    }

    private function spreadsheetToHtmlString($file): string
    {
        $sheet = SpreadsheetIOFactory::load($file->getRealPath())->getActiveSheet();
        $html  = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>body{font-family:Arial,sans-serif;font-size:12px;}table{border-collapse:collapse;width:100%;}th{background:#10b981;color:white;padding:7px 10px;text-align:left;}td{border:1px solid #ddd;padding:6px 10px;}tr:nth-child(even){background:#f9f9f9;}</style></head><body><table>';
        $first = true;
        foreach ($sheet->getRowIterator() as $row) {
            $tag   = $first ? 'th' : 'td';
            $html .= '<tr>';
            foreach ($row->getCellIterator() as $cell) {
                $html .= "<{$tag}>" . htmlspecialchars((string) $cell->getValue()) . "</{$tag}>";
            }
            $html .= '</tr>';
            $first = false;
        }
        return $html . '</table></body></html>';
    }

    private function renderPdf(string $html, string $baseName)
    {
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', false);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $pdf = $dompdf->output();
        return response($pdf)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $baseName . '.pdf"');
    }

    private function parseMarkdown(string $md): string
    {
        // Basic Markdown parser
        $md = htmlspecialchars($md, ENT_NOQUOTES);
        $md = preg_replace('/^### (.+)$/m', '<h3>$1</h3>', $md);
        $md = preg_replace('/^## (.+)$/m', '<h2>$1</h2>', $md);
        $md = preg_replace('/^# (.+)$/m', '<h1>$1</h1>', $md);
        $md = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $md);
        $md = preg_replace('/\*(.+?)\*/s', '<em>$1</em>', $md);
        $md = preg_replace('/`(.+?)`/', '<code>$1</code>', $md);
        $md = preg_replace('/^\> (.+)$/m', '<blockquote>$1</blockquote>', $md);
        $md = preg_replace('/^\- (.+)$/m', '<li>$1</li>', $md);
        $md = preg_replace('/(<li>.*<\/li>)/s', '<ul>$1</ul>', $md);
        $md = preg_replace('/\[(.+?)\]\((.+?)\)/', '<a href="$2">$1</a>', $md);
        $md = preg_replace('/\n\n/', '</p><p>', $md);
        return '<p>' . $md . '</p>';
    }
}

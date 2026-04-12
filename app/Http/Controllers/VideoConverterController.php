<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VideoConverterController extends Controller
{
    private int    $maxFileSize    = 5368709120; // 5 GB
    private string $pythonService  = 'http://localhost:8008';
    private int    $pythonTimeout  = 3600;

    public function index()
    {
        return view('features.video-converter');
    }

    public function convert(Request $request)
    {
        set_time_limit(3600);
        ini_set('memory_limit', '512M');

        $request->validate([
            'video'   => 'required|file|mimes:mp4,avi,mov,mkv,webm,flv,wmv,3gp,mpeg,mpg',
            'format'  => 'required|in:mp3,wav,aac,ogg,flac,m4a',
            'quality' => 'nullable|in:low,medium,high',
        ]);

        $file     = $request->file('video');
        $format   = $request->input('format', 'mp3');
        $quality  = $request->input('quality', 'medium');
        $baseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        if ($file->getSize() > $this->maxFileSize) {
            return back()->with('error', 'File exceeds 5 GB limit.');
        }

        // ── Try Python service first (bundled FFmpeg, no system install needed) ──
        if ($this->isPythonServiceAvailable()) {
            return $this->convertViaPython($file, $format, $quality, $baseName);
        }

        // ── Fall back to system FFmpeg ────────────────────────────────────────
        return $this->convertViaSystemFFmpeg($file, $format, $quality, $baseName);
    }

    // ── Python service conversion ─────────────────────────────────────────────

    private function isPythonServiceAvailable(): bool
    {
        try {
            $response = Http::timeout(3)->get("{$this->pythonService}/health");
            return $response->successful();
        } catch (\Exception) {
            return false;
        }
    }

    private function convertViaPython($file, string $format, string $quality, string $baseName)
    {
        try {
            Log::info('Video conversion via Python service', [
                'file'    => $file->getClientOriginalName(),
                'format'  => $format,
                'quality' => $quality,
            ]);

            $response = Http::timeout($this->pythonTimeout)
                ->attach('video', fopen($file->getRealPath(), 'r'), $file->getClientOriginalName())
                ->post("{$this->pythonService}/convert", [
                    'format'  => $format,
                    'quality' => $quality,
                ]);

            if (!$response->successful()) {
                $detail = $response->json('detail') ?? $response->body();
                Log::error('Python video service error', ['detail' => $detail]);
                return back()->with('error', 'Conversion failed: ' . $detail);
            }

            $mimeTypes = [
                'mp3'  => 'audio/mpeg',
                'wav'  => 'audio/wav',
                'aac'  => 'audio/aac',
                'ogg'  => 'audio/ogg',
                'flac' => 'audio/flac',
                'm4a'  => 'audio/mp4',
            ];

            return response($response->body(), 200, [
                'Content-Type'        => $mimeTypes[$format] ?? 'audio/mpeg',
                'Content-Disposition' => 'attachment; filename="' . $baseName . '.' . $format . '"',
                'Content-Length'      => strlen($response->body()),
            ]);

        } catch (\Exception $e) {
            Log::error('Python video service exception', ['error' => $e->getMessage()]);
            // Fall through to system FFmpeg
            return $this->convertViaSystemFFmpeg($file, $format, $quality, $baseName);
        }
    }

    // ── System FFmpeg fallback ────────────────────────────────────────────────

    private function convertViaSystemFFmpeg($file, string $format, string $quality, string $baseName)
    {
        $ffmpeg = env('FFMPEG_PATH', 'ffmpeg');

        // Check if system FFmpeg is available
        exec(escapeshellcmd($ffmpeg) . ' -version 2>&1', $out, $code);
        if ($code !== 0) {
            return back()->with('error',
                'Video conversion requires FFmpeg. ' .
                'Start the Python service (python python/video_converter.py) ' .
                'or install FFmpeg on your system.'
            );
        }

        $ext    = strtolower($file->getClientOriginalExtension());
        $tmpDir = storage_path('app/conversions/temp');

        if (!is_dir($tmpDir)) {
            mkdir($tmpDir, 0755, true);
        }

        $tmpVideo = $tmpDir . '/' . bin2hex(random_bytes(8)) . '.' . $ext;
        $tmpAudio = $tmpDir . '/' . bin2hex(random_bytes(8)) . '.' . $format;

        try {
            $file->move(dirname($tmpVideo), basename($tmpVideo));

            $qualityFlags = $this->getQualityFlags($format, $quality);

            $cmd = sprintf(
                '"%s" -y -i %s -vn %s %s 2>&1',
                $ffmpeg,
                escapeshellarg($tmpVideo),
                $qualityFlags,
                escapeshellarg($tmpAudio)
            );

            Log::info("System FFmpeg conversion: {$cmd}");
            exec($cmd, $output, $exitCode);

            @unlink($tmpVideo);

            if ($exitCode !== 0 || !file_exists($tmpAudio)) {
                $errorMsg = implode(' ', array_slice($output, -5));
                Log::error("FFmpeg failed: {$errorMsg}");
                return back()->with('error', 'Conversion failed: ' . $errorMsg);
            }

            $mimeTypes = [
                'mp3'  => 'audio/mpeg',
                'wav'  => 'audio/wav',
                'aac'  => 'audio/aac',
                'ogg'  => 'audio/ogg',
                'flac' => 'audio/flac',
                'm4a'  => 'audio/mp4',
            ];

            return response()->download($tmpAudio, $baseName . '.' . $format, [
                'Content-Type' => $mimeTypes[$format] ?? 'audio/mpeg',
            ])->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            @unlink($tmpVideo ?? '');
            @unlink($tmpAudio ?? '');
            Log::error("System FFmpeg exception: " . $e->getMessage());
            return back()->with('error', 'Conversion failed: ' . $e->getMessage());
        }
    }

    private function getQualityFlags(string $format, string $quality): string
    {
        return match ($format) {
            'mp3'  => match ($quality) { 'low' => '-q:a 9', 'high' => '-q:a 0', default => '-q:a 4' },
            'wav'  => '',
            'aac'  => match ($quality) { 'low' => '-b:a 96k', 'high' => '-b:a 256k', default => '-b:a 128k' },
            'ogg'  => match ($quality) { 'low' => '-q:a 1', 'high' => '-q:a 8', default => '-q:a 4' },
            'flac' => '-compression_level 5',
            'm4a'  => match ($quality) { 'low' => '-b:a 96k', 'high' => '-b:a 256k', default => '-b:a 128k' },
            default => '-q:a 4',
        };
    }
}

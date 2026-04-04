<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class VideoConverterController extends Controller
{
    private string $ffmpeg;
    private int $maxFileSize = 5368709120; // 5GB

    public function __construct()
    {
        $this->ffmpeg = env('FFMPEG_PATH', 'ffmpeg');
    }

    public function index()
    {
        return view('features.video-converter');
    }

    public function convert(Request $request)
    {
        set_time_limit(3600); // 1 hour timeout
        ini_set('memory_limit', '512M');

        $request->validate([
            'video'   => 'required|file|mimes:mp4,avi,mov,mkv,webm,flv,wmv,3gp,mpeg,mpg',
            'format'  => 'required|in:mp3,wav,aac,ogg,flac,m4a',
            'quality' => 'nullable|in:low,medium,high',
        ]);

        $file = $request->file('video');
        
        if ($file->getSize() > $this->maxFileSize) {
            return back()->with('error', 'File size exceeds 5GB limit');
        }

        $format = $request->input('format', 'mp3');
        $quality = $request->input('quality', 'medium');
        $baseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        // Store uploaded file temporarily
        $tmpDir = storage_path('app/conversions/temp');
        @mkdir($tmpDir, 0755, true);
        
        $tmpVideo = $tmpDir . '/' . uniqid('vid_') . '.' . $file->getClientOriginalExtension();
        $tmpAudio = $tmpDir . '/' . uniqid('aud_') . '.' . $format;

        try {
            // Move uploaded file
            $file->move(dirname($tmpVideo), basename($tmpVideo));

            // Build FFmpeg quality flags
            $qualityFlags = $this->getQualityFlags($format, $quality);

            // Build and execute FFmpeg command
            $cmd = sprintf(
                '"%s" -i "%s" -vn %s "%s" 2>&1',
                $this->ffmpeg,
                $tmpVideo,
                $qualityFlags,
                $tmpAudio
            );

            Log::info("Executing FFmpeg: {$cmd}");
            exec($cmd, $output, $exitCode);

            // Check for errors
            if ($exitCode !== 0 || !file_exists($tmpAudio)) {
                $errorMsg = implode(' ', array_slice($output, -5));
                Log::error("FFmpeg failed: {$errorMsg}");
                @unlink($tmpVideo);
                return back()->with('error', 'Conversion failed: ' . $errorMsg);
            }

            // Prepare download
            $mimeTypes = [
                'mp3'  => 'audio/mpeg',
                'wav'  => 'audio/wav',
                'aac'  => 'audio/aac',
                'ogg'  => 'audio/ogg',
                'flac' => 'audio/flac',
                'm4a'  => 'audio/mp4',
            ];

            $downloadName = $baseName . '.' . $format;

            // Return file download
            return response()->download($tmpAudio, $downloadName, [
                'Content-Type' => $mimeTypes[$format] ?? 'audio/mpeg',
            ])->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            Log::error("Conversion error: " . $e->getMessage());
            @unlink($tmpVideo);
            @unlink($tmpAudio);
            return back()->with('error', 'Conversion failed: ' . $e->getMessage());
        }
    }

    private function getQualityFlags(string $format, string $quality): string
    {
        return match ($format) {
            'mp3'  => match ($quality) {
                'low'    => '-q:a 9',
                'high'   => '-q:a 0',
                default  => '-q:a 4',
            },
            'wav'  => '',
            'aac'  => match ($quality) {
                'low'    => '-b:a 96k',
                'high'   => '-b:a 256k',
                default  => '-b:a 128k',
            },
            'ogg'  => match ($quality) {
                'low'    => '-q:a 1',
                'high'   => '-q:a 8',
                default  => '-q:a 4',
            },
            'flac' => '-compression_level 5',
            'm4a'  => match ($quality) {
                'low'    => '-b:a 96k',
                'high'   => '-b:a 256k',
                default  => '-b:a 128k',
            },
            default => '-q:a 4',
        };
    }
}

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

        // Store uploaded file
        $storagePath = 'conversions/uploads/' . uniqid('vid_') . '.' . $file->getClientOriginalExtension();
        $file->storeAs('conversions/uploads', basename($storagePath), 'local');

        // Create conversion job
        $jobId = uniqid('job_');
        $outputPath = 'conversions/outputs/' . $jobId . '.' . $format;

        // Process conversion synchronously for now (can be moved to queue later)
        try {
            $this->performConversion($storagePath, $outputPath, $format, $quality, $jobId);
            
            return response()->json([
                'success' => true,
                'job_id' => $jobId,
                'download_url' => route('conversion.download', ['job_id' => $jobId]),
                'message' => 'Conversion completed successfully',
            ]);
        } catch (\Exception $e) {
            Log::error("Conversion failed: " . $e->getMessage());
            Storage::put('conversions/errors/' . $jobId . '.txt', $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    public function status(Request $request)
    {
        $jobId = $request->input('job_id');
        $format = $request->input('format', 'mp3');
        
        $outputPath = 'conversions/outputs/' . $jobId . '.' . $format;
        
        if (Storage::exists($outputPath)) {
            return response()->json([
                'status' => 'complete',
                'download_url' => route('conversion.download', ['job_id' => $jobId]),
            ]);
        }

        $errorPath = 'conversions/errors/' . $jobId . '.txt';
        if (Storage::exists($errorPath)) {
            return response()->json([
                'status' => 'failed',
                'error' => Storage::get($errorPath),
            ]);
        }

        return response()->json([
            'status' => 'processing',
            'message' => 'Conversion in progress...',
        ]);
    }

    public function download(Request $request)
    {
        $jobId = $request->input('job_id');
        $format = $request->input('format', 'mp3');
        $outputPath = 'conversions/outputs/' . $jobId . '.' . $format;

        if (!Storage::exists($outputPath)) {
            return back()->with('error', 'File not found or conversion failed');
        }

        return Storage::download($outputPath);
    }

    private function performConversion(string $inputPath, string $outputPath, string $format, string $quality, string $jobId): void
    {
        $inputFile = Storage::path($inputPath);
        $outputFile = Storage::path($outputPath);

        @mkdir(dirname($outputFile), 0755, true);

        $qualityFlags = $this->getQualityFlags($format, $quality);

        $cmd = sprintf(
            '"%s" -i "%s" -vn %s "%s" 2>&1',
            $this->ffmpeg,
            $inputFile,
            $qualityFlags,
            $outputFile
        );

        exec($cmd, $output, $exitCode);

        if ($exitCode !== 0 || !file_exists($outputFile)) {
            throw new \Exception('FFmpeg conversion failed: ' . implode(' ', array_slice($output, -5)));
        }

        Storage::delete($inputPath);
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

<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ConvertVideoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private string $inputPath;
    private string $outputPath;
    private string $format;
    private string $quality;
    private string $baseName;
    private string $jobId;
    private string $ffmpeg;

    public $timeout = 7200; // 2 hours
    public $tries = 2;
    public $backoff = [300, 900]; // 5min, 15min

    public function __construct(
        string $inputPath,
        string $outputPath,
        string $format,
        string $quality,
        string $baseName,
        string $jobId,
        string $ffmpeg
    ) {
        $this->inputPath = $inputPath;
        $this->outputPath = $outputPath;
        $this->format = $format;
        $this->quality = $quality;
        $this->baseName = $baseName;
        $this->jobId = $jobId;
        $this->ffmpeg = $ffmpeg;
    }

    public function handle()
    {
        try {
            Log::info("Starting video conversion: {$this->jobId}");

            // Mark as processing
            Storage::put('conversions/processing/' . $this->jobId . '.txt', now()->toDateTimeString());

            $inputFile = Storage::path($this->inputPath);
            $outputFile = Storage::path($this->outputPath);

            @mkdir(dirname($outputFile), 0755, true);

            $qualityFlags = $this->getQualityFlags();

            $cmd = sprintf(
                '"%s" -i "%s" -vn %s "%s" 2>&1',
                $this->ffmpeg,
                $inputFile,
                $qualityFlags,
                $outputFile
            );

            Log::info("Executing: {$cmd}");
            exec($cmd, $output, $exitCode);

            if ($exitCode !== 0 || !file_exists($outputFile)) {
                throw new \Exception('FFmpeg failed: ' . implode(' ', array_slice($output, -5)));
            }

            Log::info("Conversion completed: {$this->jobId}");
            Storage::delete($this->inputPath);
            Storage::delete('conversions/processing/' . $this->jobId . '.txt');

        } catch (\Exception $e) {
            Log::error("Conversion error {$this->jobId}: " . $e->getMessage());
            Storage::put('conversions/errors/' . $this->jobId . '.txt', $e->getMessage());
            Storage::delete('conversions/processing/' . $this->jobId . '.txt');
            throw $e;
        }
    }

    public function failed(\Throwable $exception)
    {
        Log::error("Job failed {$this->jobId}: " . $exception->getMessage());
        Storage::put('conversions/errors/' . $this->jobId . '.txt', 'Conversion failed: ' . $exception->getMessage());
        Storage::delete($this->inputPath);
        Storage::delete('conversions/processing/' . $this->jobId . '.txt');
    }

    private function getQualityFlags(): string
    {
        return match ($this->format) {
            'mp3'  => match ($this->quality) {
                'low'    => '-q:a 9',
                'high'   => '-q:a 0',
                default  => '-q:a 4',
            },
            'wav'  => '',
            'aac'  => match ($this->quality) {
                'low'    => '-b:a 96k',
                'high'   => '-b:a 256k',
                default  => '-b:a 128k',
            },
            'ogg'  => match ($this->quality) {
                'low'    => '-q:a 1',
                'high'   => '-q:a 8',
                default  => '-q:a 4',
            },
            'flac' => '-compression_level 5',
            'm4a'  => match ($this->quality) {
                'low'    => '-b:a 96k',
                'high'   => '-b:a 256k',
                default  => '-b:a 128k',
            },
            default => '-q:a 4',
        };
    }
}

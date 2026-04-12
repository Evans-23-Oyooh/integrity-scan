<?php

namespace App\Services;

use FFMpeg\FFMpeg;
use FFMpeg\Format\Audio\Mp3;
use FFMpeg\Format\Audio\Wav;
use FFMpeg\Format\Audio\Aac;
use FFMpeg\Format\Audio\Ogg;
use FFMpeg\Format\Audio\Flac;
use FFMpeg\Format\Audio\M4a;
use Illuminate\Support\Facades\Log;
use Exception;

class VideoConversionService
{
    private FFMpeg $ffmpeg;
    private string $tempDir;

    public function __construct()
    {
        $ffmpegPath = config('ffmpeg.ffmpeg_path');
        $ffprobePath = config('ffmpeg.ffprobe_path');

        $this->ffmpeg = FFMpeg::create([
            'ffmpeg.binaries' => $ffmpegPath,
            'ffprobe.binaries' => $ffprobePath,
        ]);

        $this->tempDir = config('ffmpeg.temp_dir');
        $this->ensureTempDir();
    }

    private function ensureTempDir(): void
    {
        if (!is_dir($this->tempDir)) {
            if (!mkdir($this->tempDir, 0755, true)) {
                throw new Exception('Failed to create temp directory');
            }
        }
    }

    public function convert(string $inputPath, string $outputPath, string $format, string $quality = 'medium'): bool
    {
        try {
            if (!file_exists($inputPath)) {
                throw new Exception("Input file not found: {$inputPath}");
            }

            Log::info("Starting conversion: {$inputPath} -> {$outputPath} (format: {$format}, quality: {$quality})");

            $video = $this->ffmpeg->open($inputPath);
            $audioFormat = $this->getAudioFormat($format, $quality);

            $video->save($audioFormat, $outputPath);

            if (!file_exists($outputPath)) {
                throw new Exception("Output file was not created");
            }

            Log::info("Conversion completed successfully: {$outputPath}");
            return true;

        } catch (Exception $e) {
            Log::error("Conversion failed: " . $e->getMessage());
            throw $e;
        }
    }

    private function getAudioFormat(string $format, string $quality)
    {
        return match ($format) {
            'mp3' => $this->getMp3Format($quality),
            'wav' => new Wav(),
            'aac' => $this->getAacFormat($quality),
            'ogg' => $this->getOggFormat($quality),
            'flac' => new Flac(),
            'm4a' => $this->getM4aFormat($quality),
            default => $this->getMp3Format($quality),
        };
    }

    private function getMp3Format(string $quality): Mp3
    {
        $mp3 = new Mp3();
        $mp3->setAudioChannels(2);
        $mp3->setAudioKiloBitrate($this->getAudioBitrate('mp3', $quality));
        return $mp3;
    }

    private function getAacFormat(string $quality): Aac
    {
        $aac = new Aac();
        $aac->setAudioChannels(2);
        $aac->setAudioKiloBitrate($this->getAudioBitrate('aac', $quality));
        return $aac;
    }

    private function getOggFormat(string $quality): Ogg
    {
        $ogg = new Ogg();
        $ogg->setAudioChannels(2);
        $ogg->setAudioKiloBitrate($this->getAudioBitrate('ogg', $quality));
        return $ogg;
    }

    private function getM4aFormat(string $quality): M4a
    {
        $m4a = new M4a();
        $m4a->setAudioChannels(2);
        $m4a->setAudioKiloBitrate($this->getAudioBitrate('m4a', $quality));
        return $m4a;
    }

    private function getAudioBitrate(string $format, string $quality): int
    {
        return match ($format) {
            'mp3' => match ($quality) {
                'low' => 128,
                'high' => 320,
                default => 192,
            },
            'aac' => match ($quality) {
                'low' => 96,
                'high' => 256,
                default => 128,
            },
            'ogg' => match ($quality) {
                'low' => 96,
                'high' => 256,
                default => 128,
            },
            'm4a' => match ($quality) {
                'low' => 96,
                'high' => 256,
                default => 128,
            },
            default => 128,
        };
    }

    public function getTempDir(): string
    {
        return $this->tempDir;
    }

    public function generateTempFilePath(string $extension): string
    {
        return $this->tempDir . '/' . bin2hex(random_bytes(8)) . '.' . $extension;
    }
}

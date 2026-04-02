<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VideoConverterController extends Controller
{
    private string $ffmpeg;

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
            'video'   => 'required|file|mimes:mp4,avi,mov,mkv,webm,flv,wmv,3gp,mpeg,mpg|max:204800', // 200MB
            'format'  => 'required|in:mp3,wav,aac,ogg,flac,m4a',
            'quality' => 'nullable|in:low,medium,high',
        ]);

        $file     = $request->file('video');
        $format   = $request->input('format', 'mp3');
        $quality  = $request->input('quality', 'medium');
        $baseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        // Save uploaded video to temp
        $tmpVideo = sys_get_temp_dir() . '/' . uniqid('vid_') . '.' . $file->getClientOriginalExtension();
        $tmpAudio = sys_get_temp_dir() . '/' . uniqid('aud_') . '.' . $format;

        $file->move(dirname($tmpVideo), basename($tmpVideo));

        // Build FFmpeg quality flags
        $qualityFlags = match ($format) {
            'mp3'  => match ($quality) {
                'low'    => '-q:a 9',
                'high'   => '-q:a 0',
                default  => '-q:a 4',
            },
            'wav'  => '',  // WAV is lossless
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

        $cmd = sprintf(
            '"%s" -i "%s" -vn %s "%s" 2>&1',
            $this->ffmpeg,
            $tmpVideo,
            $qualityFlags,
            $tmpAudio
        );

        exec($cmd, $output, $exitCode);

        // Clean up video temp file
        @unlink($tmpVideo);

        if ($exitCode !== 0 || !file_exists($tmpAudio)) {
            return back()->with('error', 'Conversion failed. Please ensure the video file is valid. Details: ' . implode(' ', array_slice($output, -3)));
        }

        $mimeTypes = [
            'mp3'  => 'audio/mpeg',
            'wav'  => 'audio/wav',
            'aac'  => 'audio/aac',
            'ogg'  => 'audio/ogg',
            'flac' => 'audio/flac',
            'm4a'  => 'audio/mp4',
        ];

        $downloadName = $baseName . '.' . $format;

        return response()->download($tmpAudio, $downloadName, [
            'Content-Type' => $mimeTypes[$format] ?? 'audio/mpeg',
        ])->deleteFileAfterSend(true);
    }
}

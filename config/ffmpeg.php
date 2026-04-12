<?php

return [
    'ffmpeg_path' => env('FFMPEG_PATH', 'ffmpeg'),
    'ffprobe_path' => env('FFPROBE_PATH', 'ffprobe'),
    'timeout' => env('FFMPEG_TIMEOUT', 3600),
    'temp_dir' => storage_path('app/conversions/temp'),
];

<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Clean expired sessions every hour
Schedule::call(function () {
    try {
        DB::table('sessions')
            ->where('last_activity', '<', now()->subMinutes(config('session.lifetime', 120))->timestamp)
            ->delete();
    } catch (\Throwable $e) {
        Log::error('Failed to clean expired sessions', ['error' => $e->getMessage()]);
    }
})->hourly()->name('clean-expired-sessions');

// Clean expired cache entries every 6 hours
Schedule::call(function () {
    try {
        DB::table('cache')
            ->where('expiration', '<', now()->timestamp)
            ->delete();
        DB::table('cache_locks')
            ->where('expiration', '<', now()->timestamp)
            ->delete();
    } catch (\Throwable $e) {
        Log::error('Failed to clean expired cache', ['error' => $e->getMessage()]);
    }
})->everySixHours()->name('clean-expired-cache');

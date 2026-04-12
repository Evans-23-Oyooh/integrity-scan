<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "Checking migrations table...\n";

// Get existing migrations from database
$existingMigrations = DB::table('migrations')->pluck('migration')->toArray();

echo "Found " . count($existingMigrations) . " migrations already recorded in database.\n";

// Migrations that should be marked as run based on existing tables
$migrationsToCheck = [
    '2014_10_12_000000_create_sessions_table' => 'sessions',
    '2024_01_01_000000_create_jobs_table' => 'jobs',
    '2024_01_15_create_billing_audit_logs_table' => 'billing_audit_logs',
    '2024_01_15_create_feature_usage_table' => 'feature_usage',
    '2024_01_20_create_speech_transcriptions_table' => 'speech_transcriptions',
    '2024_01_21_enhance_text_summaries_table' => 'text_summaries',
    '2024_01_22_enhance_sentiment_analyses_table' => 'sentiment_analyses',
    '2024_01_23_create_text_statistics_table' => 'text_statistics',
    '2026_04_12_000001_create_tts_generations_table' => 'tts_generations',
];

// Migrations that modify existing tables (check for columns)
$columnMigrations = [
    '2026_03_22_add_user_id_to_sentiment_analyses' => ['table' => 'sentiment_analyses', 'column' => 'user_id'],
    '2026_04_12_000002_add_user_corrected_label_to_ai_detections' => ['table' => 'ai_detections', 'column' => 'user_corrected_label'],
];

$batch = DB::table('migrations')->max('batch') ?? 0;
$nextBatch = $batch + 1;

echo "Current max batch: $batch\n";
echo "Will use batch: $nextBatch for new entries\n\n";

$added = 0;

// Check table-based migrations
foreach ($migrationsToCheck as $migration => $table) {
    if (in_array($migration, $existingMigrations)) {
        echo "✓ $migration - already recorded\n";
        continue;
    }
    
    if (Schema::hasTable($table)) {
        echo "→ Adding $migration (table '$table' exists)\n";
        DB::table('migrations')->insert([
            'migration' => $migration,
            'batch' => $nextBatch
        ]);
        $added++;
    } else {
        echo "✗ Skipping $migration (table '$table' does not exist)\n";
    }
}

// Check column-based migrations
foreach ($columnMigrations as $migration => $check) {
    if (in_array($migration, $existingMigrations)) {
        echo "✓ $migration - already recorded\n";
        continue;
    }
    
    if (Schema::hasTable($check['table']) && Schema::hasColumn($check['table'], $check['column'])) {
        echo "→ Adding $migration (column '{$check['table']}.{$check['column']}' exists)\n";
        DB::table('migrations')->insert([
            'migration' => $migration,
            'batch' => $nextBatch
        ]);
        $added++;
    } else {
        echo "✗ Skipping $migration (column '{$check['table']}.{$check['column']}' does not exist)\n";
    }
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "Summary: Added $added migration(s) to the migrations table.\n";
echo str_repeat("=", 50) . "\n\n";

if ($added > 0) {
    echo "✓ Success! Now run: php artisan migrate --force\n";
} else {
    echo "No migrations needed to be added. You can run: php artisan migrate --force\n";
}

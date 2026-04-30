<?php
// Temporary cache clearing script
// DELETE THIS FILE after running it once!

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "Clearing caches...\n\n";

// Clear config cache
$kernel->call('config:clear');
echo "✓ Config cache cleared\n";

// Clear application cache
$kernel->call('cache:clear');
echo "✓ Application cache cleared\n";

// Clear route cache
$kernel->call('route:clear');
echo "✓ Route cache cleared\n";

// Clear view cache
$kernel->call('view:clear');
echo "✓ View cache cleared\n";

echo "\n✅ All caches cleared successfully!\n";
echo "\n⚠️  IMPORTANT: Delete this file (clear-cache.php) now for security!\n";

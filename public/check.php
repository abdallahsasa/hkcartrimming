<?php

define('LARAVEL_START', microtime(true));

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel
/** @var \Illuminate\Foundation\Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

// Bootstrap the application's configuration
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

header('Content-Type: text/plain');

echo "Laravel Config Check\n";
echo "===================\n";
echo "APP_URL: " . config('app.url') . "\n";
echo "FILESYSTEM_DISK: " . config('filesystems.default') . "\n";
echo "Media Library Disk: " . config('media-library.disk_name') . "\n";
echo "URL Generator: " . config('media-library.url_generator') . "\n";


echo "\nDisks config:\n";
echo "public root: " . config('filesystems.disks.public.root') . "\n";
echo "public url: " . config('filesystems.disks.public.url') . "\n";
echo "local root: " . config('filesystems.disks.local.root') . "\n";

echo "\nChecking if uploads dir exists and is writeable:\n";
$uploadsPath = public_path('uploads');
echo "Uploads path: " . $uploadsPath . "\n";
echo "Exists: " . (file_exists($uploadsPath) ? 'Yes' : 'No') . "\n";
if (file_exists($uploadsPath)) {
    echo "Is directory: " . (is_dir($uploadsPath) ? 'Yes' : 'No') . "\n";
    echo "Writeable: " . (is_writable($uploadsPath) ? 'Yes' : 'No') . "\n";
    echo "Permissions: " . substr(sprintf('%o', fileperms($uploadsPath)), -4) . "\n";
}

echo "\nChecking active Spatie Media URLs:\n";
try {
    $media = \Spatie\MediaLibrary\MediaCollections\Models\Media::first();
    if ($media) {
        echo "Found a media item ID: " . $media->id . "\n";
        echo "Disk: " . $media->disk . "\n";
        echo "Media URL: " . $media->getUrl() . "\n";
        echo "Media Full Path: " . $media->getPath() . "\n";
    } else {
        echo "No media items found in the database.\n";
    }
} catch (\Exception $e) {
    echo "Error checking media: " . $e->getMessage() . "\n";
}

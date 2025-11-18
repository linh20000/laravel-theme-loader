<?php

use Illuminate\Support\Facades\Route;
use Ommania\ThemeLoader\Http\Controllers\AssetController;


Route::get('/theme/{theme}/asset/{path}', [AssetController::class, 'asset'])->where('path', '.*');


// README.md (short usage)
/*
# Ommania Theme Loader (Laravel)

Install via composer and publish config.

Usage example in your Laravel app:

1. Publish config:
php artisan vendor:publish --provider="Ommania\\ThemeLoader\\ThemeLoaderServiceProvider" --tag=config

2. Configure disk and bucket in config/theme-loader.php and .env.

3. Stream an asset in blade:
<link rel="stylesheet" href="{{ url('/theme/my-theme/asset/css/app.css') }}">

4. Load view from zip on the fly (helper example):


$content = app(\Ommania\\ThemeLoader\\ThemeZipService::class)->getFile('my-theme', 'resources/views/home.blade.php');
// write to storage cache and use view() to render if needed


5. Invalidate cache when you update theme in MinIO:
php artisan theme:invalidate my-theme
*/


// EXAMPLE helper used inside your app to render blade from zip cache
/*
function render_theme_view(string $theme, string $viewPath, array $data = []) {
$loader = app(\Ommania\\ThemeLoader\\ThemeZipService::class);
$content = $loader->getFile($theme, 'resources/views/'.$viewPath);
if ($content === null) throw new \Exception('View not found in theme');


// Cache compiled blade to storage/framework/views/themes/{theme}/{view}.blade.php
$storePath = storage_path('framework/views/themes/'.$theme.'/'.str_replace('/', '_', $viewPath));
if (! file_exists(dirname($storePath))) mkdir(dirname($storePath), 0755, true);
file_put_contents($storePath, $content);


// Render
return view()->file($storePath, $data);
}
*/


// NOTES
/*
- This package uses an in-process static cache. For best single-process global cache use Laravel Octane (Swoole/RoadRunner).
- If you need multi-process shared caching you must use an external cache & mechanism to store extracted views or use a shared RAM filesystem.
- For security: do NOT eval arbitrary PHP from ZIPs from untrusted uploaders. Instead validate and sign theme zips.
*/


// End of package files

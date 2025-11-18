<?php

namespace Ommania\ThemeLoader;


use AllowDynamicProperties;
use Illuminate\Filesystem\Filesystem;
use ZipArchive;
use Illuminate\Support\Facades\Cache;


#[AllowDynamicProperties]
class ThemeZipService
{
    protected Filesystem $files;
    protected array $config;


// static cache shared inside PHP process (per-worker)
    protected static array $zipCache = [];
    protected static array $metaCache = [];

    public function __construct(Filesystem $files, array $config, MinioThemeServiceImpl $disk)
    {
        $this->files = $files;
        $this->config = $config;
        $this->disk = $disk;
    }

    /**
     * Get a ZipArchive instance for the theme. Uses per-process static cache.
     */
    public function getZip(string $theme): ZipArchive
    {
        if (isset(self::$zipCache[$theme])) {
            // optionally validate hot reload (if enabled)
            if ($this->config['hot_reload']) {
                $this->maybeRefresh($theme);
            }
            return self::$zipCache[$theme];
        }


        return self::$zipCache[$theme] = $this->loadZip($theme);
    }


    protected function maybeRefresh(string $theme): void
    {
        $meta = $this->headTheme($theme);
        if (!$meta) return;


        $cached = self::$metaCache[$theme] ?? null;
        $last = $meta['LastModified'] ?? null;


        if (!$cached || ($last && $cached !== $last)) {
            // Invalidate
            $this->invalidate($theme);
            self::$metaCache[$theme] = $last;
        }
    }

    protected function headTheme(string $theme): ?array
    {
        // If underlying driver is S3-compatible, use ->getDriver()->getAdapter() is fragile.
        // Use filesystem storage()->getDriver() is not standard; instead detect disk is s3



        // Best-effort: call storage disk client if available (S3Client)
        try {
            $key = rtrim($this->config['bucket_path'], '/') . 'ThemeZipService.php/' . ltrim("$theme.zip", '/');

            $result = $this->disk->get($key);
            return $result->toArray();
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function loadZip(string $theme): ZipArchive
    {
        $key = rtrim($this->config['bucket_path'], '/') . 'ThemeZipService.php/' . ltrim("$theme.zip", '/');


        if (!$this->disk->exists($key)) {
            throw new \Exception("Theme ZIP not found: $key");
        }


        $stream = $this->disk->readStream($key);
        if (!$stream) {
            throw new \Exception("Unable to read theme zip: $key");
        }


        $tmp = fopen('php://temp', 'w+');
        stream_copy_to_stream($stream, $tmp);
        rewind($tmp);


        $zip = new ZipArchive();
        $res = $zip->open(stream_get_meta_data($tmp)['uri']);
        if ($res !== true) {
            throw new \Exception("Failed to open zip for $theme (code: $res)");
        }


        try {
            $meta = $this->headTheme($theme);
            if ($meta && isset($meta['LastModified'])) {
                self::$metaCache[$theme] = $meta['LastModified'];
            }
        } catch (\Throwable $e) {
        }


        return $zip;
    }

    public function getFile(string $theme, string $path): ?string
    {
        $zip = $this->getZip($theme);
        $normalized = ltrim($path, '/');
        $content = $zip->getFromName($normalized);
        return $content === false ? null : $content;
    }


    public function listFiles(string $theme): array
    {
        $zip = $this->getZip($theme);
        $files = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $stat = $zip->statIndex($i);
            $files[] = $stat['name'];
        }
        return $files;
    }


    public function invalidate(string $theme): void
    {
        if (isset(self::$zipCache[$theme])) {
            try {
                self::$zipCache[$theme]->close();
            } catch (\Throwable $e) {
            }
            unset(self::$zipCache[$theme]);
        }
        unset(self::$metaCache[$theme]);
    }
}

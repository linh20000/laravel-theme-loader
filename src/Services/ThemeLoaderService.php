<?php

namespace Ommania\ThemeLoader\Services;
use ZipArchive;
class ThemeLoaderService
{
    public function __construct(
        protected MinioInterface $minio
    )
    {}

    public function loadTheme(string $themeName): void
    {
        $storagePath = storage_path("themes");
        if (!is_dir($storagePath)) {
            $this->downloadAndExtractTheme($themeName, $storagePath);
        }

        $this->createSymlinks($themeName, $storagePath);
    }
    private function downloadAndExtractTheme(string $themeName, string $storagePath): void
    {
        $zipFile = storage_path("themes/zip/{$themeName}.zip");
        @mkdir(dirname($zipFile), 0777, true);

        $content = $this->minio->getZipFileRaw("{$themeName}.zip");

        file_put_contents($zipFile, $content);
        @mkdir($storagePath, 0777, true);

        $zip = new ZipArchive;
        if ($zip->open($zipFile) !== TRUE) {
            unlink($zipFile);
            throw new \Exception("Cannot open ZIP file for theme: {$themeName}");
        }

        $zip->extractTo($storagePath);
        $zip->close();

        unlink($zipFile);
        $this->deleteDirectory(storage_path("themes/__MACOSX"));
    }
    private function deleteDirectory($dirPath) {
        if (!is_dir($dirPath)) {
            return false;
        }

        $files = scandir($dirPath); // Get all files and directories within the path

        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..') { // Exclude current and parent directory entries
                $filePath = $dirPath . DIRECTORY_SEPARATOR . $file; // Construct full path

                if (is_dir($filePath)) {
                    $this->deleteDirectory($filePath); // Recursively call for subdirectories
                } else {
                    unlink($filePath); // Delete files
                }
            }
        }

        return rmdir($dirPath); // Delete the now empty directory
    }
    private function createSymlinks(string $themeName, string $storagePath): void
    {
        $pathViews = "{$storagePath}/{$themeName}/resources";
        $pathControllers = "{$storagePath}/{$themeName}/controller";
        $pathAssets = "{$storagePath}/{$themeName}/asset";
        $ucw = ucwords($themeName);

        $destViews = module_path("seller", "Resources/views/themes/{$themeName}");
        $destAssets = public_path("themes/{$themeName}");
        $destControllers = module_path("seller","Http/Controllers/Store/{$ucw}");


        $this->forceSymlink($pathViews, $destViews);
        $this->forceSymlink($pathControllers, $destControllers);
        $this->forceSymlink($pathAssets, $destAssets);
    }
    private function forceSymlink(string $from, string $to): void
    {
        if (file_exists($to) || is_link($to)) {

            if (is_link($to)) {
                unlink($to);
            }

            elseif (is_dir($to)) {
                $this->deleteDirectory($to);
            }

            else {
                unlink($to);
            }
        }
        @mkdir(dirname($to), 0777, true);
        symlink($from, $to);
    }
}

<?php

namespace Ommania\ThemeLoader;

interface MinioThemeService
{
    public function createBucketIfNotExists(string $bucketName);
    public function upload(string $path,mixed $content,?string $mime = null);
    public function get(string $path);
    public function delete(string $path);
    public function url(string $path);

    public function exist(string $path);

    // Đọc nội dung file trong ZIP (remote - không lưu local)
    public function getZipFileContent(string $zipPath, string $fileInsideZip);

    // Render Blade thành HTML (dựa trên nội dung Blade trong ZIP)
    public function renderBlade(mixed $zipContent);

    // Load PHP controller trong ZIP → map namespace động
    public function renderController(mixed $zipContent);

    // Load assets (CSS/JS/images) qua URL public từ MinIO
    public function renderAssets(mixed $zipContent);

    // Đăng ký route (save vào database: url_routes)
    public function registerRoutes(mixed $zipContent);

    // Đăng ký options (save vào database)
    public function registerOptions(mixed $zipContent);

    // Load file định nghĩa options (options tree array)
    public function loadFileDefineOptions(mixed $zipContent);

}

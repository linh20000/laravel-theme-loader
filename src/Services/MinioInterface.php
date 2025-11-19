<?php

namespace Ommania\ThemeLoader\Services;

interface MinioInterface
{
    public function getZipFileContent(string $zipPath, string $fileInsideZip);
    public function getZipFileRaw(string $zipPath);
}

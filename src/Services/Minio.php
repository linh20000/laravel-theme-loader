<?php

namespace Ommania\ThemeLoader\Services;
use Aws\S3\S3Client;
use Ommania\ThemeLoader\Services\MinioInterface;
class Minio implements MinioInterface
{
    protected string $bucket;
    public function __construct(
        protected S3Client $client
    )
    {
        $this->bucket = config("theme-loader.bucket_path");
    }

    public function getZipFileContent(string $zipPath, string $fileInsideZip)
    {
        $response = $this->client->getObject([
            'Bucket' => $this->bucket,
            'Key'    => $zipPath,
        ]);

        $zipData = $response['Body']->getContents();

        $tmpPath = tempnam(sys_get_temp_dir(), 'zip_');
        file_put_contents($tmpPath, $zipData);

        $zip = new ZipArchive();
        if ($zip->open($tmpPath) !== TRUE) {
            unlink($tmpPath);
            throw new \RuntimeException("Cannot open zip file: {$zipPath}");
        }

        $content = $zip->getFromName($fileInsideZip);

        $zip->close();
        unlink($tmpPath);

        return $content;
    }

    public function getZipFileRaw(string $zipPath)
    {
        $response = $this->client->getObject([
            'Bucket' => $this->bucket,
            'Key'    => $zipPath,
        ]);

        return $response['Body']->getContents();
    }


}

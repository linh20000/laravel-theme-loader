<?php

namespace Ommania\ThemeLoader;

use Aws\S3\S3Client;

class MinioThemeServiceImpl implements MinioThemeService
{
    protected $client;
    protected $bucket;

    public function __construct(S3Client $client)
    {
        $this->client = $client;
        $this->bucket = env('MINIO_BUCKET','themes');
    }
    public function createBucketIfNotExists(string $bucketName): void
    {
        try {
            // Kiểm tra bucket
            $this->client->headBucket([
                'Bucket' => $bucketName,
            ]);
            return;
        } catch (\Aws\S3\Exception\S3Exception $e) {

            if (in_array($e->getAwsErrorCode(), ['NoSuchBucket', 'NotFound']) ||
                $e->getStatusCode() === 404) {

                $this->client->createBucket([
                    'Bucket' => $bucketName,
                ]);

                $this->client->waitUntil('BucketExists', [
                    'Bucket' => $bucketName,
                ]);

                return;
            }

            throw $e;
        }
    }


    public function upload(string $path,mixed $content,?string $mime = null)
    {
        return $this->client->putObject([
            'Bucket' => $this->bucket,
            'Key' => $path,
            'Body' => $content,
            'ContentType' => $mime,
        ]);
    }

    public function get(string $path)
    {
        return $this->client->getObject([
            'Bucket' => $this->bucket,
            'Key' => $path
        ]);
    }
    public function exist(string $path)
    {
        try {
            $this->client->headObject([
                'Bucket' => $this->bucket,
                'Key'    => ltrim($path, '/'),
            ]);
            return true;
        } catch (\Aws\S3\Exception\S3Exception $e) {
            if ($e->getStatusCode() === 404) {
                return false;
            }

            // Re-throw unexpected errors
            throw $e;
        }
    }
    public function delete(string $path)
    {
        return $this->client->deleteObject([
            'Bucket' => $this->bucket,
            'Key' => $path
        ]);
    }

    public function url(string $path)
    {
        return $this->client->getObjectUrl($this->bucket, $path);
    }

    public function getZipFileContent(string $zipPath, string $fileInsideZip)
    {
    }

    public function renderBlade(mixed $zipContent)
    {
        // TODO: Implement renderBlade() method.
    }

    public function renderController(mixed $zipContent)
    {
        // TODO: Implement renderController() method.
    }

    public function renderAssets(mixed $zipContent)
    {
        // TODO: Implement renderAssets() method.
    }

    public function registerRoutes(mixed $zipContent)
    {
        // TODO: Implement registerRoutes() method.
    }

    public function registerOptions(mixed $zipContent)
    {
        // TODO: Implement registerOptions() method.
    }

    public function loadFileDefineOptions(mixed $zipContent)
    {
        // TODO: Implement loadFileDefineOptions() method.
    }


}

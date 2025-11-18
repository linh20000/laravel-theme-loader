<?php
return [
    'disk' => env('THEME_LOADER_DISK', 'minio'),

    'bucket_path' => env('THEME_LOADER_BUCKET_PATH', 'themes'),


    'meta_ttl' => env('THEME_LOADER_META_TTL', 3600),

    'hot_reload' => env('THEME_LOADER_HOT_RELOAD', false),

    'connection' => [
        'minio' => [
            'version' => 'latest',
            'region' => 'us-east-1',
            'endpoint' => env('MINIO_ENDPOINT', 'http://127.0.0.1:9000'),
            'use_path_style_endpoint' => true,
            'credentials' => [
                'key' => env('MINIO_ACCESS_KEY', ''),
                'secret' => env('MINIO_SECRET_KEY',''),
            ],
        ]
    ],
    'precache' => [
        'resources/views',
        'resources/routes',
        'app/Controllers',
    ],
];

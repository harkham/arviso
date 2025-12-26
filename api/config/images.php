<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Image Compression Settings
    |--------------------------------------------------------------------------
    |
    | These values control how uploaded images are compressed and optimized.
    | Adjust quality (1-100) to balance file size vs visual quality.
    |
    */

    // Default quality for JPEG/WebP compression (1-100)
    'quality' => env('IMAGE_QUALITY', 80),

    // Convert all images to WebP format for better compression
    // Note: Requires GD with WebP support (configured in Dockerfile)
    'convert_to_webp' => env('IMAGE_CONVERT_WEBP', true),

    // Settings per image type
    'types' => [
        'model_image' => [
            'max_width' => 2000,
            'max_height' => 2000,
            'quality' => 80,
        ],
        'thumbnail' => [
            'max_width' => 400,
            'max_height' => 400,
            'quality' => 75,
        ],
        'logo' => [
            'max_width' => 500,
            'max_height' => 500,
            'quality' => 85,
        ],
        'banner' => [
            'max_width' => 1920,
            'max_height' => 600,
            'quality' => 80,
        ],
    ],
];

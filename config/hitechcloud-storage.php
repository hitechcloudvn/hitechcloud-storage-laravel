<?php

// HiTechCloud Storage: configuration of hitechcloud/storage-laravel.
// Publish with: php artisan vendor:publish --tag=hitechcloud-storage-config

return [
    // API base URL; empty uses the SDK default (https://api.hitechcloud.vn/api).
    'base_url' => env('HITECHCLOUD_API_URL'),

    // API key (sent as a bearer token).
    'key' => env('HITECHCLOUD_TOKEN'),

    // Request timeout (seconds) and retry policy.
    'timeout' => (float) env('HITECHCLOUD_TIMEOUT', 30),
    'max_retries' => (int) env('HITECHCLOUD_MAX_RETRIES', 3),
    'max_retry_delay' => (float) env('HITECHCLOUD_MAX_RETRY_DELAY', 30),

    // Extra headers sent with every request.
    'headers' => [],
];

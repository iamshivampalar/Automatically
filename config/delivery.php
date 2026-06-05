<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Delivery Endpoint Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for the API endpoint where approved notifications
    | are delivered to the ExamDuniya frontend.
    |
    */

    'endpoint_url' => env('DELIVERY_ENDPOINT_URL', 'https://examduniya.in/api/notifications'),

    /*
    |--------------------------------------------------------------------------
    | Authentication
    |--------------------------------------------------------------------------
    */

    'auth_method' => env('DELIVERY_AUTH_METHOD', 'bearer'),
    'auth_token' => env('DELIVERY_AUTH_TOKEN', ''),

    /*
    |--------------------------------------------------------------------------
    | Request Settings
    |--------------------------------------------------------------------------
    */

    'timeout' => env('DELIVERY_TIMEOUT', 30),
    'max_retries' => env('DELIVERY_MAX_RETRIES', 5),
    'retry_backoff' => [60, 300, 900, 3600, 7200],

    /*
    |--------------------------------------------------------------------------
    | Webhook & Health Check
    |--------------------------------------------------------------------------
    */

    'webhook_secret' => env('DELIVERY_WEBHOOK_SECRET', ''),
    'health_check_url' => env('DELIVERY_HEALTH_CHECK_URL', ''),

    /*
    |--------------------------------------------------------------------------
    | Batch Processing
    |--------------------------------------------------------------------------
    */

    'batch_size' => env('DELIVERY_BATCH_SIZE', 20),

];

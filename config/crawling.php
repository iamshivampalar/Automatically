<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Crawl Engine Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for the web crawling engine that fetches content
    | from configured sources.
    |
    */

    'user_agent' => env('CRAWL_USER_AGENT', 'ExamDuniya Automation Bot/1.0'),
    'request_timeout' => env('CRAWL_TIMEOUT', 30),
    'concurrent_limit' => env('CRAWL_CONCURRENT_LIMIT', 5),
    'retry_attempts' => env('CRAWL_RETRY_ATTEMPTS', 3),
    'retry_delay' => env('CRAWL_RETRY_DELAY', 60),
    'default_frequency' => env('CRAWL_DEFAULT_FREQUENCY', 60),
    'max_urls_per_crawl' => env('CRAWL_MAX_URLS', 100),
    'respect_robots_txt' => env('CRAWL_RESPECT_ROBOTS', true),

    /*
    |--------------------------------------------------------------------------
    | Storage
    |--------------------------------------------------------------------------
    */

    'pdf_storage_path' => 'pdfs',

    /*
    |--------------------------------------------------------------------------
    | Allowed Content Types
    |--------------------------------------------------------------------------
    */

    'allowed_content_types' => [
        'text/html',
        'application/pdf',
        'text/xml',
        'application/xml',
        'application/rss+xml',
    ],

];

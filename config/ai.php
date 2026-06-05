<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default AI Provider
    |--------------------------------------------------------------------------
    |
    | The default AI provider to use for processing notifications.
    | Supported: "openai", "gemini", "claude", "openrouter"
    |
    */

    'default_provider' => env('AI_DEFAULT_PROVIDER', 'openai'),

    /*
    |--------------------------------------------------------------------------
    | Request Settings
    |--------------------------------------------------------------------------
    */

    'request_timeout' => env('AI_REQUEST_TIMEOUT', 30),
    'max_retries' => env('AI_MAX_RETRIES', 2),
    'retry_delay' => env('AI_RETRY_DELAY', 5),

    /*
    |--------------------------------------------------------------------------
    | Provider Configurations
    |--------------------------------------------------------------------------
    */

    'providers' => [
        'openai' => [
            'api_url' => 'https://api.openai.com/v1/chat/completions',
            'default_model' => env('OPENAI_MODEL', 'gpt-4'),
        ],
        'gemini' => [
            'api_url' => 'https://generativelanguage.googleapis.com/v1beta/models/',
            'default_model' => env('GEMINI_MODEL', 'gemini-pro'),
        ],
        'claude' => [
            'api_url' => 'https://api.anthropic.com/v1/messages',
            'api_version' => '2023-06-01',
            'default_model' => env('CLAUDE_MODEL', 'claude-3-sonnet-20240229'),
        ],
        'openrouter' => [
            'api_url' => 'https://openrouter.ai/api/v1/chat/completions',
            'default_model' => env('OPENROUTER_MODEL', 'openai/gpt-4'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Extraction Settings
    |--------------------------------------------------------------------------
    */

    'extraction' => [
        'temperature' => 0.3,
        'max_tokens' => 4096,
    ],

];

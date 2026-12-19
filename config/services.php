<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'analytics_id' => env('GOOGLE_ANALYTICS_ID'),
        'site_verification' => env('GOOGLE_SITE_VERIFICATION'),
    ],

    'bing' => [
        'site_verification' => env('BING_SITE_VERIFICATION'),
    ],

    'ai_sales_platform' => [
        'enabled' => filter_var(env('AI_SALES_PLATFORM_ENABLED', false), FILTER_VALIDATE_BOOL),
        'base_url' => env('AI_SALES_PLATFORM_BASE_URL'),
        'intake_endpoint' => env('AI_SALES_PLATFORM_INTAKE_ENDPOINT'),
        'auth_header' => env('AI_SALES_PLATFORM_AUTH_HEADER', 'Authorization'),
        'api_key' => env('AI_SALES_PLATFORM_API_KEY'),
        'signing_secret' => env('AI_SALES_PLATFORM_SIGNING_SECRET'),
        'source_domain' => env('AI_SALES_PLATFORM_SOURCE_DOMAIN', 'rsorangetech.com'),
        'timeout_seconds' => (int) env('AI_SALES_PLATFORM_TIMEOUT', 10),
    ],

];

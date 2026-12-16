<?php

return [

    /*
     |--------------------------------------------------------------------------
     | Third Party Services
     |--------------------------------------------------------------------------
     |
     | This file is for storing the credentials for third party services such
     | as Mailgun, Postmark, AWS and more. This file provides the de facto
     | location for this type of information, allowing packages to have
     | a conventional file to locate the various service credentials.
     |
     */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'green_api' => [
        'instance_id' => env('GREEN_API_ID_INSTANCE', env('GREEN_API_INSTANCE_ID')),
        'token' => env('GREEN_API_TOKEN_INSTANCE', env('GREEN_API_TOKEN')),
        'simulation' => env('GREEN_API_SIMULATION', false),
    ],

    'apis_peru_wa' => [
        'username'  => env('APIS_PERU_USERNAME'),
        'password'  => env('APIS_PERU_PASSWORD'),
        'device_id' => env('APIS_PERU_DEVICE_ID'),
        'base_url'  => 'https://whatsapp.apisperu.com/api/v1',
    ],

    'nas_wa' => [
        'bridge_token'   => env('NAS_WA_BRIDGE_TOKEN'),
        'webhook_secret' => env('NAS_WA_WEBHOOK_SECRET'),
        'device_id'      => env('NAS_WA_DEVICE_ID'),
        'mode'           => env('NAS_WA_MODE', 'pull'), // 'pull' (producción Hostinger) o 'direct' (local LAN)
        'direct_url'     => env('NAS_WA_DIRECT_URL'),
        'username'       => env('NAS_WA_USERNAME'),
        'password'       => env('NAS_WA_PASSWORD'),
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

    'placaapi' => [
        'username' => env('PLACAAPI_USERNAME'),
    ],

    'verifik' => [
        'key' => env('VERIFIK_API_KEY'),
    ],

    'google' => [
        'client_id'      => env('GOOGLE_CLIENT_ID'),
        'client_secret'  => env('GOOGLE_CLIENT_SECRET'),
        'redirect'       => env('GOOGLE_REDIRECT_URL', rtrim(env('APP_URL', 'https://app.repuestofijo.com'), '/') . '/auth/google/callback'),
        'places_api_key' => env('GOOGLE_PLACES_API_KEY'),
    ],

    'jsonpe' => [
        'token'    => env('JSONPE_TOKEN'),
        'base_url' => env('JSONPE_BASE_URL', 'https://api.json.pe'),
    ],

];

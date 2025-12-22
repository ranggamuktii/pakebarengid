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
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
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

    'support' => [
        'whatsapp' => env('SUPPORT_WHATSAPP', '6285117309055'),
        'email'    => env('SUPPORT_EMAIL', 'pakebareng.id@gmail.com'),
        'website'  => rtrim(env('APP_URL', 'https://pakebareng.id'), '/'),
        'promo'    => env('PROMO_CODE', 'PESANLAGI10'),
    ],


    'google' => [
        'client_id'     => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect'      => env('GOOGLE_REDIRECT_URI'),
        'scope'         => ['openid', 'profile', 'email'],
        'prompt'        => 'select_account',
    ],
    'mayar' => [
        'api_key'       => env('MAYAR_API_KEY'),
        'secret_key'    => env('MAYAR_SECRET_KEY'),
        'is_production' => env('MAYAR_IS_PRODUCTION', true),
        'base_url'      => env('MAYAR_BASE_URL', 'https://api.mayar.id'),
    ],
    'midtrans' => [
        'server_key'    => env('MIDTRANS_SERVER_KEY'),
        'client_key'    => env('MIDTRANS_CLIENT_KEY'),
        'merchant_id'   => env('MIDTRANS_MERCHANT_ID'),
        'is_production' => env('MIDTRANS_IS_PRODUCTION', true),
        'is_sanitized'  => env('MIDTRANS_IS_SANITIZED', true),
        'is_3ds'        => env('MIDTRANS_IS_3DS', true),
        'qris_acquirer' => env('MIDTRANS_QRIS_ACQUIRER', 'gopay'),
    ],

];

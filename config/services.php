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

    'vexere' => [
        'oauth_url' => env('VEXERE_OAUTH_URL', 'https://account-service.nhaxenhatduong.com/v1/oauth/token'),
        'route_url' => env('VEXERE_ROUTE_URL', 'https://vroute.nhaxenhatduong.com/v2/route'),
        'trip_url' => env('VEXERE_TRIP_URL', 'https://api.nhaxenhatduong.com/v3/trip'),
        'client_id' => env('VEXERE_CLIENT_ID'),
        'client_secret' => env('VEXERE_CLIENT_SECRET'),
        'company_id' => env('VEXERE_COMPANY_ID', 39221),
        'areas' => [
            'TP. Hồ Chí Minh' => 29,
            'Đồng Nai' => 19,
            'Biên Hòa' => 235,
            'Bình Thuận' => 11,
            'Phan Thiết' => 159,
            'Khánh Hòa' => 32,
            'Nha Trang' => 417,
            'Đà Nẵng' => 15,
            'Cam Ranh' => 413,
        ],
    ],

    'vexere_tms' => [
        'ticket_url' => env('VEXERE_TMS_TICKET_URL', 'https://vctrip.vexere.com/daterange'),
        'detail_url' => env('VEXERE_TMS_DETAIL_URL', 'https://api.vexere.com/v1/booking/bylistbookingcode'),
        'detail_company_id' => env('VEXERE_TMS_DETAIL_COMPANY_ID', 39221),
        'token' => env('VEXERE_TMS_TOKEN'),
        'oauth_url' => env('VEXERE_TMS_OAUTH_URL', 'https://account-service.vexere.com/v1/oauth/token'),
        'username' => env('VEXERE_TMS_USERNAME'),
        'password' => env('VEXERE_TMS_PASSWORD'),
        'device_id' => env('VEXERE_TMS_DEVICE_ID'),
        'refresh_token' => env('VEXERE_TMS_REFRESH_TOKEN'),
        'company_id' => env('VEXERE_TMS_COMPANY_ID', 32151),
    ],

    'sepay' => [
        'base_url' => env('SEPAY_API_URL', 'https://userapi.sepay.vn'),
        'api_token' => env('SEPAY_API_TOKEN'),
        'webhook_secret' => env('SEPAY_WEBHOOK_SECRET'),
        'bank_code' => env('SEPAY_BANK_CODE'),
        'bank_name' => env('SEPAY_BANK_NAME'),
        'account_number' => env('SEPAY_ACCOUNT_NUMBER'),
        'account_holder' => env('SEPAY_ACCOUNT_HOLDER'),
    ],

    'public_booking' => [
        'base_url' => env('PUBLIC_BOOKING_API_URL'),
        'api_key' => env('PUBLIC_BOOKING_API_KEY'),
    ],

    'currency' => [
        'vnd_per_usd' => (int) env('VND_PER_USD', 26000),
    ],

    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
    ],

    'translation_ai' => [
        'base_url' => env('TRANSLATION_AI_BASE_URL', 'https://api.vilao.ai/v1'),
        'api_key' => env('TRANSLATION_AI_API_KEY'),
        'model' => env('TRANSLATION_AI_MODEL', 'hana/minimax-m3'),
    ],

    'smtp2go' => [
        'api_key' => env('SMTP2GO_API_KEY'),
        'sender' => env('SMTP2GO_SENDER', 'no-reply@nhaxenhatduong.com'),
        'ads_recipients' => array_values(array_filter(array_map('trim', explode(',', (string) env(
            'SMTP2GO_ADS_RECIPIENTS',
            't0972199672@gmail.com'
        ))))),
        'cc' => array_values(array_filter(array_map('trim', explode(',', (string) env(
            'SMTP2GO_CC',
            't0972199672@gmail.com,binhminhbusaigon@gmail.com,binhminhbus@gmail.com,binhminhbusnhatrang@gmail.com,Buihuyentrang.lvd@gmail.com,nhatduongbmb@gmail.com'
        ))))),
    ],

];

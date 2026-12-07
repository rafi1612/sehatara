<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | Kredensial layanan pihak ketiga. Semuanya diatur lewat .env.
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

    // Pembayaran online (Midtrans Snap). Kosongkan MIDTRANS_SERVER_KEY untuk menonaktifkan.
    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'production' => filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN),
        // Metode yang ditampilkan, dipisah koma (mis. credit_card,bca_va,gopay,qris). Kosong = semua metode aktif.
        'metode' => array_values(array_filter(array_map('trim', explode(',', (string) env('MIDTRANS_METODE', ''))))),
    ],

    // Masuk dengan Google (OAuth 2.0). Kosongkan GOOGLE_CLIENT_ID untuk menonaktifkan.
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        // Opsional. Kosong = memakai /masuk/google/kembali pada host aplikasi ini.
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],

];

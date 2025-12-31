<?php
/**
 * Application Configuration
 */

return [
    'url' => getenv('APP_URL') ?: 'http://localhost/loan_web_app',
    'timezone' => getenv('APP_TIMEZONE') ?: 'Asia/Karachi',
    'lang' => getenv('APP_LANG') ?: 'en',
    'session_lifetime' => getenv('SESSION_LIFETIME') ?: 7200,
    'max_file_size' => getenv('MAX_FILE_SIZE') ?: 5242880,
    'allowed_extensions' => explode(',', getenv('ALLOWED_EXTENSIONS') ?: 'jpg,jpeg,png,pdf'),

    // CashMaal Payment Gateway Configuration
    'cashmaal' => [
        'merchant_id' => getenv('CASHMAAL_MERCHANT_ID') ?: '',
        'secret_key' => getenv('CASHMAAL_SECRET_KEY') ?: '',
        'api_key' => getenv('CASHMAAL_API_KEY') ?: '',
        'test_mode' => getenv('CASHMAAL_TEST_MODE') ?: true,
        'callback_url' => getenv('APP_URL') . '/payment/callback',
        'success_url' => getenv('APP_URL') . '/payment/success',
        'cancel_url' => getenv('APP_URL') . '/payment/cancel',
    ],
];

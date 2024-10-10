<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, SparkPost and others. This file provides a sane default
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'sparkpost' => [
        'secret' => env('SPARKPOST_SECRET'),
    ],
     'google' => [
        'client_id' => '1075701674227-qlcbn1eb5nk1kug85t5gplhsnqh8k7oi.apps.googleusercontent.com',
        'client_secret' => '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',
        'redirect' => 'https://streekey.com/google/callback',
    ],

    // 'firebase_new' => [
    //     'credentials' => [
    //         'file' => env('FIREBASE_CREDENTIALS_NEW'),
    //     ],
    // ],
    

];

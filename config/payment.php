<?php

return [
    "providers" => [
        'bp_pay' => [
            'merchant_id' => env('BP_PAY_MERCHANT_ID'),
            'service' => env('BP_PAY_SERVICE_NAME'),
            'email' => env('BP_PAY_EMAIL'),
            'password' => env('BP_PAY_PASSWORD'),
            'url' => env('BP_PAY_URL','http://122.248.120.252:60145/UAT/Payment/Payment/pay'),
        ],
        'mo_money' => [
            'url' => env('MO_MONEY_URL'),
            'consumer_key' => env('MO_MONEY_CONSUMER_KEY'),
            'consumer_secret' => env('MO_MONEY_CONSUMER_SECRET'),
            'encryption_key' => env('MO_MONEY_ENCRYPTION_KEY'),
            'phone' => env('MO_MONEY_PHONE'),
            'password' => env('MO_MONEY_PASSWORD'),
        ],
        'citizens_pay' => [
            'token_url' => env('CITIZEN_PAY_TOKEN_URL'),
            'url' => env('CITIZEN_PAY_URL'),
            'username' => env('CITIZEN_PAY_USERNAME'),
            'password' => env('CITIZEN_PAY_PASSWORD')
        ],
    ]
];

<?php

return [
    'enabled' => env('SEED_DEVELOPMENT_ACCOUNTS', false),
    'seed_orders' => env('SEED_DEVELOPMENT_ORDERS', false),
    'admin' => [
        'name' => env('DEV_ADMIN_NAME'),
        'email' => env('DEV_ADMIN_EMAIL'),
        'password' => env('DEV_ADMIN_PASSWORD'),
    ],
    'customer' => [
        'name' => env('DEV_CUSTOMER_NAME'),
        'email' => env('DEV_CUSTOMER_EMAIL'),
        'password' => env('DEV_CUSTOMER_PASSWORD'),
    ],
    'cashier' => [
        'name' => env('DEV_CASHIER_NAME'),
        'email' => env('DEV_CASHIER_EMAIL'),
        'password' => env('DEV_CASHIER_PASSWORD'),
    ],
];

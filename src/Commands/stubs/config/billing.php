<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default payment provider
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the provider connections below you wish
    | to use as your default connection for all payment processing. You
    | may use many connections at once using the Database library.
    |
    */
    'default' => _env('BILLING_PROVIDER', 'stripe'),

    /*
    |--------------------------------------------------------------------------
    | Provider Connections
    |--------------------------------------------------------------------------
    |
    | Here are each of the provider connections setup for your application.
    | We have provided examples of configuring each provider platform
    | that is supported by Leaf's billing module.
    |
    */
    'connections' => [
        'stripe' => [
            'driver' => 'stripe',
            'secrets.apiKey' => _env('STRIPE_API_KEY'),
            'secrets.publishableKey' => _env('STRIPE_PUBLISHABLE_KEY'),
            'secrets.webhook' => _env('STRIPE_WEBHOOK_SECRET'),
            'version' => _env('STRIPE_API_VERSION', '2023-10-16'),
            'currency' => [
                'name' => _env('STRIPE_CURRENCY', 'usd'),
                'symbol' => _env('STRIPE_CURRENCY_SYMBOL', '$'),
                'display' => _env('STRIPE_CURRENCY_DISPLAY', 'USD'),
                'locale' => _env('STRIPE_CURRENCY_LOCALE', 'en_US'),
            ],
        ],

        'paystack' => [
            'driver' => 'paystack',
            'secrets.apiKey' => _env('PAYSTACK_API_KEY'),
            'secrets.publishableKey' => _env('PAYSTACK_PUBLISHABLE_KEY'),
            'secrets.webhook' => _env('PAYSTACK_WEBHOOK_SECRET'),
            'version' => _env('PAYSTACK_API_VERSION', null),
            'currency' => [
                'name' => _env('PAYSTACK_CURRENCY', 'ngn'),
                'symbol' => _env('PAYSTACK_CURRENCY_SYMBOL', '₦'),
                'display' => _env('PAYSTACK_CURRENCY_DISPLAY', 'NGN'),
                'locale' => _env('PAYSTACK_CURRENCY_LOCALE', 'en_US'),
            ],
        ],

        'paddle' => [
            'driver' => 'paddle',
            'secrets.apiKey' => _env('PADDLE_API_KEY'),
            'secrets.clientToken' => _env('PADDLE_CLIENT_TOKEN'),
            'secrets.webhook' => _env('PADDLE_WEBHOOK_SECRET'),
            'version' => _env('PADDLE_API_VERSION', 1),
            'currency' => [
                'name' => _env('PADDLE_CURRENCY', 'usd'),
                'symbol' => _env('PADDLE_CURRENCY_SYMBOL', '$'),
                'display' => _env('PADDLE_CURRENCY_DISPLAY', 'USD'),
                'locale' => _env('PADDLE_CURRENCY_LOCALE', 'en_US'),
            ],
        ],

        'seev' => [
            'driver' => 'seev',
            'secrets.secretKey' => _env('SEEV_SECRET_KEY'),
            'secrets.webhook' => _env('SEEV_WEBHOOK_SECRET'),
            'organization' => _env('SEEV_ORGANIZATION_ID'),
            'currency' => [
                'name' => 'ghs',
                'symbol' => _env('SEEV_CURRENCY_SYMBOL', 'GH₵'),
                'display' => _env('SEEV_CURRENCY_DISPLAY', 'GHS'),
                'locale' => _env('SEEV_CURRENCY_LOCALE', 'en_GH'),
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Billing URLs
    |--------------------------------------------------------------------------
    |
    | Here you may specify the URLs to redirect to after a successful or
    | cancelled payment. You may use these URLs to show a success or
    | cancelled message to the user.
    |
    */

    'urls' => [
        'success' => _env('BILLING_SUCCESS_URL', '/billing/callback'),
        'cancel' => _env('BILLING_CANCEL_URL', '/billing/callback'),

        // Paddle only: the page that loads Paddle.js
        'checkout' => _env('BILLING_CHECKOUT_URL', '/billing/checkout'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Billing Tiers
    |--------------------------------------------------------------------------
    |
    | Here you may specify the billing tiers available for your application.
    | You may specify as many tiers as you want, each with its own
    | features and pricing details.
    |
    */

    'tiers' => [
        [
            'name' => 'Starter',
            'description' => 'For individuals and small teams',
            'trialDays' => 5,
            'price.monthly' => 10,
            'price.yearly' => 100,
            'discount' => 0,
            'features' => [
                [
                    'title' => 'Something 1',
                    'description' =>
                        'Expertly crafted functionality including auth, mailing, billing, blogs, e-commerce, dashboards, and more.',
                ],
                [
                    'title' => 'Another thing 1',
                    'description' =>
                        'Beautiful templates and page sections built with Blade, Alpine.js, and Tailwind CSS to skip the boilerplate and build faster.',
                ],
                [
                    'title' => 'Something else 1',
                    'description' =>
                        'Get instant access to everything we have today, plus any new functionality and Leaf Zero templates we add in the future.',
                ],
            ],
        ],

        // As many tiers as you want
    ]
];

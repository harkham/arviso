<?php

return [
    'free' => [
        'name' => 'Gratuit',
        'models' => 3,
        'collections' => 1,
        'views_per_month' => 500,
        'banner' => false,
        'analytics' => 'basic',
        'export' => false,
    ],
    'pro' => [
        'name' => 'Pro',
        'models' => 25,
        'collections' => 10,
        'views_per_month' => 10000,
        'banner' => true,
        'analytics' => 'full',
        'export' => false,
    ],
    'enterprise' => [
        'name' => 'Enterprise',
        'models' => -1, // Unlimited
        'collections' => -1,
        'views_per_month' => -1,
        'banner' => true,
        'analytics' => 'full',
        'export' => true,
    ],
];

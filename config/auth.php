<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    */
    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    */
    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        // AGENSI
        'agensi' => [
            'driver' => 'session',
            'provider' => 'spp_pengguna',
        ],

        // PMO
        'pmo' => [
            'driver' => 'session',
            'provider' => 'spp_pmo',
        ],

            // PERSONEL

'personel' => [
    'driver' => 'session',
    'provider' => 'spp_personel',
],


    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    */
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        'spp_pengguna' => [
            'driver' => 'eloquent',
            'model' => App\Models\SppPengguna::class,
        ],

        'spp_pmo' => [
            'driver' => 'eloquent',
            'model' => App\Models\SppPmo::class,
        ],


'spp_personel' => [
    'driver' => 'eloquent',
    'model' => App\Models\SppPersonel::class,
],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Reset Brokers
    |--------------------------------------------------------------------------
    */
    'passwords' => [

        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

        // AGENSI
        'spp_pengguna' => [
            'provider' => 'spp_pengguna',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

        // PMO
        'spp_pmo' => [
            'provider' => 'spp_pmo',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

        // ADD THIS BROKER
    'personel' => [
        'provider' => 'spp_personel', // This refers to the provider we added above
        'table' => 'password_reset_tokens', // Or your custom reset table if you have one
        'expire' => 60,
        'throttle' => 60,
    ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    */
    'password_timeout' => 10800,
];

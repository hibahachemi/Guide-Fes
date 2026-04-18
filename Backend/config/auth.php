<?php

use App\Models\Utilisateur;

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    /*
    |-------------------------
    | Guards
    |-------------------------
    */
    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    /*
    |-------------------------
    | Providers
    |-------------------------
    */
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => Utilisateur::class,   
        ],
    ],

    /*
    |-------------------------
    | Password reset
    |-------------------------
    */
    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |-------------------------
    | Timeout
    |-------------------------
    */
    'password_timeout' => 10800,
];
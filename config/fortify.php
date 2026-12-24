<?php

use Laravel\Fortify\Features;

/*
 * Two-factor authentication and passkeys stay off until this is set in .env.
 */
$twoFactorEnabled = (bool) env('AUTH_TWO_FACTOR_ENABLED', false);

return [

    'guard' => 'web',

    'passwords' => 'users',

    'username' => 'email',

    'email' => 'email',

    'lowercase_usernames' => true,

    'home' => '/',

    'prefix' => '',

    'domain' => null,

    'middleware' => ['web'],

    // With no "login" limiter, Fortify shows "too many attempts" on the form after five failures.
    'limiters' => [
        'login' => null,
        'two-factor' => 'two-factor',
        'passkeys' => 'passkeys',
    ],

    // The pages are our own Livewire components, so Fortify registers no GET views.
    'views' => false,

    'passkeys' => [
        'relying_party_id' => parse_url((string) env('APP_URL'), PHP_URL_HOST),
        'allowed_origins' => [env('APP_URL')],
        'timeout' => 60000,
    ],

    // Registration, password reset and password changes are handled by the app's own components.
    'features' => [
        Features::emailVerification(),
        ...($twoFactorEnabled ? [
            Features::twoFactorAuthentication(['confirm' => true, 'confirmPassword' => false]),
            Features::passkeys(['confirmPassword' => false]),
        ] : []),
    ],

];

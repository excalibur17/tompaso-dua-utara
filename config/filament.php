<?php

use Filament\Pages\Auth\Login;
use Filament\Pages\Auth\PasswordReset\RequestPasswordReset;
use Filament\Pages\Auth\PasswordReset\ResetPassword;
use Filament\Pages\Dashboard;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Panel
    |--------------------------------------------------------------------------
    */
    'default_panel' => 'admin',

    /*
    |--------------------------------------------------------------------------
    | Panels
    |--------------------------------------------------------------------------
    */
    'panels' => [
        'admin' => [
            'id' => 'admin',
            'path' => 'admin',
            'domain' => env('FILAMENT_DOMAIN'),
            'plugins' => [],
            'brandName' => env('APP_NAME'),
            'darkMode' => true,
            'maxContentWidth' => null,
            'font' => [
                'family' => null,
                'provider' => null,
            ],
            'favicon' => null,
            
            'defaultAvatarProvider' => \Filament\AvatarProviders\UiAvatarsProvider::class,
            
            'auth' => [
                'guard' => env('FILAMENT_AUTH_GUARD', 'web'), 
                'pages' => [
                    'login' => Login::class,
                    // !!! PENTING: Hapus baris 'logout' di sini. !!!
                    // Pengalihan logout diatur melalui AppServiceProvider.php
                ],
                'password_reset' => [
                    'request' => RequestPasswordReset::class,
                    'reset' => ResetPassword::class,
                ],
            ],

            'pages' => [
                Dashboard::class,
            ],
            
            'middleware' => [
                \Filament\Http\Middleware\Authenticate::class,
                \Filament\Http\Middleware\DispatchServingFilamentEvent::class,
                \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
                \Illuminate\Session\Middleware\AuthenticateSession::class,
                \Illuminate\View\Middleware\ShareErrorsFromSession::class,
                \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
                \Illuminate\Routing\Middleware\SubstituteBindings::class,
            ],
            
            'login_url' => null, 
            'home_url' => null, 
        ],
    ],
    
    // ... (Sisa konfigurasi)
    
    'broadcasting' => [
        // ...
    ],

    'default_filesystem_disk' => env('FILAMENT_FILESYSTEM_DISK', 'public'),

];

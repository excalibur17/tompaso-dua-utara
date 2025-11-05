<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// PENTING: Import kontrak dari Filament
use Filament\Http\Responses\Auth\Contracts\LogoutResponse as LogoutResponseContract; 
// PENTING: Import kelas kustom yang telah Anda buat di Langkah 1
use App\Http\Responses\LogoutResponse; 

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     * Binding class kustom ke kontrak Filament dilakukan di sini.
     */
    public function register(): void
    {
        // Baris ini akan memberitahu Laravel/Filament untuk menggunakan 
        // App\Http\Responses\LogoutResponse KUSTOM Anda
        // setiap kali LogoutResponseContract dibutuhkan.
        $this->app->bind(
            LogoutResponseContract::class,
            LogoutResponse::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
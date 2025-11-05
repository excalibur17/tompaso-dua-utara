<?php

namespace App\Http\Responses;

use Filament\Http\Responses\Auth\Contracts\LogoutResponse as LogoutResponseContract;
use Illuminate\Http\RedirectResponse;

class LogoutResponse implements LogoutResponseContract
{
    /**
     * Redirects the user to the public home page after logging out from Filament.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function toResponse($request): RedirectResponse
    {
        // PENTING: Menggunakan nama route yang Anda definisikan di routes/web.php
        // Route::get('/', [VillageController::class, 'showDashboard'])->name('desa.home');
        return redirect()->route('desa.home');
    }
}
<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser; // BARU: Interface wajib Filament
use Filament\Panel; // BARU: Class Panel
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// Implementasikan interface FilamentUser
class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // TAMBAHAN: Agar role bisa diisi saat membuat user baru
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // ==========================================================
    // METODE KONTROL AKSES FILAMENT
    // ==========================================================
    
    // 1. Helper untuk mengecek role
    public function isAdmin()
    {
        // Diasumsikan kolom 'role' di database sudah diubah menjadi 'admin'
        return $this->role === 'admin';
    }
    
    // 2. Metode wajib dari FilamentUser interface untuk mengontrol akses Panel
    public function canAccessPanel(Panel $panel): bool
    {
        // Izinkan akses HANYA jika peran pengguna adalah 'admin'
        return $this->isAdmin(); 
    }
}
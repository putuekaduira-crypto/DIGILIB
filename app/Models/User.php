<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'avatar',
        'avatar',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ==========================================
    // RELASI UNTUK FITUR FAVORIT & PINJAMAN
    // ==========================================
    
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}

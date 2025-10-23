<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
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
        'role',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            // Kalau role belum diisi, default ke 'user'
            if (empty($user->role)) {
                $user->role = 'user';
            }
        });
    }
}

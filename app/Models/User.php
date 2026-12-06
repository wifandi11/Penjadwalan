<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Format casts berbentuk property agar kompatibel dengan Laravel 10.
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function pengajar(): HasOne
    {
        return $this->hasOne(Pengajar::class, 'user_id');
    }
}

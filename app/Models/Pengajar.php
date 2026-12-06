<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengajar extends Model
{
    protected $table = 'pengajars';

    protected $fillable = [
        'user_id',
        'nama',
        'alamat',
        'no_tlp',
    ];

    /**
     * Relasi dengan tabel users.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi dengan tabel ketersediaan_haris.
     */
    public function ketersediaanHari(): HasMany
    {
        return $this->hasMany(KetersediaanHari::class);
    }

    /**
     * Relasi dengan tabel penugasans.
     */
    public function penugasans(): HasMany
    {
        return $this->hasMany(Penugasan::class);
    }
}

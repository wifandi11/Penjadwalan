<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodePembelajaran extends Model
{
    use HasFactory;

    protected $table = 'periode_pembelajaran';

    protected $fillable = [
        'kode_periode',
        'nama_periode',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    /**
     * Relasi periode pembelajaran dengan jadwal.
     * Satu periode dapat memiliki banyak jadwal.
     */
    public function jadwals(): HasMany
    {
        return $this->hasMany(
            Jadwal::class,
            'periode_pembelajaran_id'
        );
    }
}
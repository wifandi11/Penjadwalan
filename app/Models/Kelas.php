<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'jenjang',
        'kapasitas',
    ];

    protected $casts = [
        'kapasitas' => 'integer',
    ];

    public function kurikulum(): HasMany
    {
        return $this->hasMany(KurikulumKelas::class);
    }

    public function penugasans(): HasMany
    {
        return $this->hasMany(Penugasan::class);
    }
}

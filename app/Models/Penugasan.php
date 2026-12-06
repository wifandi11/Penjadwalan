<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penugasan extends Model
{
    protected $table = 'penugasans';
    protected $fillable = ['pengajar_id', 'mapel_id', 'kelas_id'];

    public function pengajar(): BelongsTo { return $this->belongsTo(Pengajar::class); }
    public function mataPelajaran(): BelongsTo { return $this->belongsTo(MataPelajaran::class, 'mapel_id'); }
    public function kelas(): BelongsTo { return $this->belongsTo(Kelas::class); }
    public function jadwals(): HasMany { return $this->hasMany(Jadwal::class); }
}

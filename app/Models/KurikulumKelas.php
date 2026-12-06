<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KurikulumKelas extends Model
{
    protected $table = 'kurikulum_kelas';
    protected $fillable = ['kelas_id', 'mapel_id', 'frekuensi_mingguan'];
    protected $casts = ['frekuensi_mingguan' => 'integer'];

    public function kelas(): BelongsTo { return $this->belongsTo(Kelas::class); }
    public function mataPelajaran(): BelongsTo { return $this->belongsTo(MataPelajaran::class, 'mapel_id'); }
}

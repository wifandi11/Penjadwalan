<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajarans';
    protected $fillable = ['nama_mapel'];

    public function kurikulum(): HasMany { return $this->hasMany(KurikulumKelas::class, 'mapel_id'); }
    public function penugasans(): HasMany { return $this->hasMany(Penugasan::class, 'mapel_id'); }
}

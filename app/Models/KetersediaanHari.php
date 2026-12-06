<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KetersediaanHari extends Model
{
    protected $table = 'ketersediaan_haris';
    protected $fillable = ['pengajar_id', 'hari'];

    public function pengajar(): BelongsTo { return $this->belongsTo(Pengajar::class); }
}

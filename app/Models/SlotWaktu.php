<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SlotWaktu extends Model
{
    protected $table = 'slot_waktus';
    protected $fillable = ['kode_slot', 'jam_mulai', 'jam_selesai'];

    public function jadwals(): HasMany { return $this->hasMany(Jadwal::class, 'slot_waktu_id'); }
}

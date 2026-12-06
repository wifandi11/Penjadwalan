<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    protected $table = 'jadwals';

    protected $fillable = [
        'penugasan_id',
        'hari',
        'slot_waktu_id',
        'status',
        'periode_pembelajaran_id',
    ];

    public function penugasan(): BelongsTo
    {
        return $this->belongsTo(Penugasan::class);
    }

    public function slotWaktu(): BelongsTo
    {
        return $this->belongsTo(
            SlotWaktu::class,
            'slot_waktu_id'
        );
    }

    public function periodePembelajaran(): BelongsTo
    {
        return $this->belongsTo(
            PeriodePembelajaran::class,
            'periode_pembelajaran_id'
        );
    }
}

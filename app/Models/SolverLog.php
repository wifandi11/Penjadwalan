<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolverLog extends Model
{
    protected $table = 'solver_logs';
    protected $fillable = [
        'status_solusi', 'solve_time', 'total_kombinasi_awal',
        'variabel_aktif', 'jumlah_cabang', 'jumlah_konflik',
    ];

    protected $casts = [
        'solve_time' => 'float',
        'total_kombinasi_awal' => 'integer',
        'variabel_aktif' => 'integer',
        'jumlah_cabang' => 'integer',
        'jumlah_konflik' => 'integer',
    ];
}

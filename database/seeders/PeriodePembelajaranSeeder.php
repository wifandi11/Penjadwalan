
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PeriodePembelajaranSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('periode_pembelajaran')->updateOrInsert(
            [
                'nama_periode' => '2026/2027 Ganjil',
            ],
            [
                'status' => 'aktif',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        $this->command?->info(
            'Periode pembelajaran 2026/2027 Ganjil berhasil disiapkan.'
        );
    }
}

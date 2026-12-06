<?php

namespace Database\Seeders;

use App\Models\Constraint as ConstraintModel;
use App\Models\Kelas;
use App\Models\KetersediaanHari;
use App\Models\KurikulumKelas;
use App\Models\MataPelajaran;
use App\Models\Penugasan;
use App\Models\Pengajar;
use App\Models\SlotWaktu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenjadwalanSeeder extends Seeder
{
    /**
     * Data awal ditranskripsikan dari Data_Prnjadwalan(5).docx.
     * Tidak membuat akun login untuk pengajar; akun dibuat pada tahap autentikasi.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $teachers = [
                    'Ust. Yoga',
                    'Ustdz. Mahmudah',
                    'Ust. Jalaluddin',
                    'Ust. Firman',
                    'Ust. Shofiyullah',
                    'Ustdz. Mayas',
                    'Ustdz. Ima',
                    'Ustdz. Irma',
                    'Ustdz. Putri',
                    'Nyai Fatimah',
                    'Nyai Jamilah',
                    'Ust. Farhan',
                    'Ust. Hafif',
                    'Ust. Fajar',
                    'Ustdz. Najla',
                    'Ustdz. Hosiyeh',
                    'Ust. Hamdih',
                    'Ustdz. Jelita',
                    'Ust. Farid',
                    'Ustdz. Nabila',
                    'Ustdz. Juhairia',
                    'Ust. Afan',
                    'Ust. Marsel',
                    'Ustdz. Aliya',
                    'Ustdz. Ningsih',
                    'Ust. Osi',
                    'Ustdz. Sanah'
            ];

            $classes = [
                    [
                        'nama_kelas' => 'Ula 1',
                        'jenjang' => 'ula'
                ],
                    [
                        'nama_kelas' => 'Ula 2',
                        'jenjang' => 'ula'
                ],
                    [
                        'nama_kelas' => 'Ula 3',
                        'jenjang' => 'ula'
                ],
                    [
                        'nama_kelas' => 'Ula 4',
                        'jenjang' => 'ula'
                ],
                    [
                        'nama_kelas' => 'Ula 5',
                        'jenjang' => 'ula'
                ],
                    [
                        'nama_kelas' => 'Ula 6A',
                        'jenjang' => 'ula'
                ],
                    [
                        'nama_kelas' => 'Ula 6B',
                        'jenjang' => 'ula'
                ],
                    [
                        'nama_kelas' => 'Wustho 1A',
                        'jenjang' => 'wustho'
                ],
                    [
                        'nama_kelas' => 'Wustho 1B',
                        'jenjang' => 'wustho'
                ],
                    [
                        'nama_kelas' => 'Wustho 2A',
                        'jenjang' => 'wustho'
                ],
                    [
                        'nama_kelas' => 'Wustho 2B',
                        'jenjang' => 'wustho'
                ],
                    [
                        'nama_kelas' => 'Wustho 3A',
                        'jenjang' => 'wustho'
                ],
                    [
                        'nama_kelas' => 'Wustho 3B',
                        'jenjang' => 'wustho'
                ]
            ];

            $subjects = [
                    'Akhlaq',
                    'Al-Miftah',
                    'Aqidah Akhlak',
                    'Bahasa Arab',
                    'Bahasa Inggris',
                    'Doa Sehari-hari',
                    'Fiqih',
                    'Hadist',
                    'Imla',
                    'Kitabatul Arab',
                    'Mahfudzot',
                    'Nahwu',
                    'P.Solat',
                    'Sorrof',
                    'T. Islam',
                    'T. Qur’an',
                    'Tajwid',
                    'Tauhid',
                    'Tilawati'
            ];

            $curriculum = [
                    'Ula 1' => [
                        'Aqidah Akhlak' => 1,
                        'Tilawati' => 2,
                        'Bahasa Arab' => 1,
                        'P.Solat' => 1,
                        'Imla' => 1,
                        'Fiqih' => 1,
                        'Kitabatul Arab' => 1,
                        'Tauhid' => 1,
                        'T. Islam' => 1,
                        'Doa Sehari-hari' => 1,
                        'T. Qur’an' => 1
                ],
                    'Ula 2' => [
                        'Aqidah Akhlak' => 1,
                        'Tilawati' => 2,
                        'Bahasa Arab' => 1,
                        'P.Solat' => 1,
                        'Imla' => 1,
                        'Fiqih' => 1,
                        'Kitabatul Arab' => 1,
                        'Tauhid' => 1,
                        'T. Islam' => 1,
                        'Doa Sehari-hari' => 1,
                        'T. Qur’an' => 1
                ],
                    'Ula 3' => [
                        'P.Solat' => 1,
                        'Tilawati' => 2,
                        'Tajwid' => 1,
                        'Fiqih' => 1,
                        'Imla' => 1,
                        'T. Islam' => 1,
                        'Bahasa Arab' => 1,
                        'Aqidah Akhlak' => 1,
                        'Doa Sehari-hari' => 1,
                        'Tauhid' => 1,
                        'T. Qur’an' => 1
                ],
                    'Ula 4' => [
                        'P.Solat' => 1,
                        'Tauhid' => 1,
                        'Doa Sehari-hari' => 1,
                        'Bahasa Arab' => 1,
                        'Tajwid' => 1,
                        'Aqidah Akhlak' => 1,
                        'Nahwu' => 1,
                        'Fiqih' => 1,
                        'Sorrof' => 1,
                        'T. Qur’an' => 1,
                        'Hadist' => 1,
                        'T. Islam' => 1
                ],
                    'Ula 5' => [
                        'P.Solat' => 1,
                        'Tauhid' => 1,
                        'Doa Sehari-hari' => 1,
                        'Bahasa Arab' => 1,
                        'Tajwid' => 1,
                        'Aqidah Akhlak' => 1,
                        'Nahwu' => 1,
                        'Fiqih' => 1,
                        'Sorrof' => 1,
                        'T. Qur’an' => 1,
                        'Hadist' => 1,
                        'T. Islam' => 1
                ],
                    'Ula 6A' => [
                        'P.Solat' => 1,
                        'Tauhid' => 1,
                        'Doa Sehari-hari' => 1,
                        'Bahasa Arab' => 1,
                        'Tajwid' => 1,
                        'Aqidah Akhlak' => 1,
                        'Nahwu' => 1,
                        'Fiqih' => 1,
                        'Sorrof' => 1,
                        'T. Qur’an' => 1,
                        'Hadist' => 1,
                        'T. Islam' => 1
                ],
                    'Ula 6B' => [
                        'P.Solat' => 1,
                        'Tauhid' => 1,
                        'Doa Sehari-hari' => 1,
                        'Bahasa Arab' => 1,
                        'Tajwid' => 1,
                        'Aqidah Akhlak' => 1,
                        'Nahwu' => 1,
                        'Fiqih' => 1,
                        'Sorrof' => 1,
                        'T. Qur’an' => 1,
                        'Hadist' => 1,
                        'T. Islam' => 1
                ],
                    'Wustho 1A' => [
                        'Tajwid' => 1,
                        'Akhlaq' => 1,
                        'P.Solat' => 1,
                        'Bahasa Arab' => 1,
                        'Bahasa Inggris' => 1,
                        'Hadist' => 1,
                        'Tauhid' => 1,
                        'Doa Sehari-hari' => 1,
                        'T. Islam' => 1,
                        'T. Qur’an' => 1,
                        'Mahfudzot' => 1,
                        'Fiqih' => 1
                ],
                    'Wustho 1B' => [
                        'Tajwid' => 1,
                        'Akhlaq' => 1,
                        'P.Solat' => 1,
                        'Bahasa Arab' => 1,
                        'Bahasa Inggris' => 1,
                        'Hadist' => 1,
                        'Tauhid' => 1,
                        'Doa Sehari-hari' => 1,
                        'T. Islam' => 1,
                        'T. Qur’an' => 1,
                        'Mahfudzot' => 1,
                        'Fiqih' => 1
                ],
                    'Wustho 2A' => [
                        'Tajwid' => 1,
                        'Akhlaq' => 1,
                        'P.Solat' => 1,
                        'Bahasa Arab' => 1,
                        'Al-Miftah' => 1,
                        'Hadist' => 1,
                        'Tauhid' => 1,
                        'Doa Sehari-hari' => 1,
                        'T. Islam' => 1,
                        'T. Qur’an' => 1,
                        'Sorrof' => 1,
                        'Fiqih' => 1
                ],
                    'Wustho 2B' => [
                        'Tajwid' => 1,
                        'Akhlaq' => 1,
                        'P.Solat' => 1,
                        'Bahasa Arab' => 1,
                        'Al-Miftah' => 1,
                        'Hadist' => 1,
                        'Tauhid' => 1,
                        'Doa Sehari-hari' => 1,
                        'T. Islam' => 1,
                        'T. Qur’an' => 1,
                        'Sorrof' => 1,
                        'Fiqih' => 1
                ],
                    'Wustho 3A' => [
                        'Tajwid' => 1,
                        'Akhlaq' => 1,
                        'P.Solat' => 1,
                        'Bahasa Arab' => 1,
                        'Al-Miftah' => 1,
                        'Hadist' => 1,
                        'Tauhid' => 1,
                        'Mahfudzot' => 1,
                        'T. Islam' => 1,
                        'T. Qur’an' => 1,
                        'Sorrof' => 1,
                        'Fiqih' => 1
                ],
                    'Wustho 3B' => [
                        'Tajwid' => 1,
                        'Akhlaq' => 1,
                        'P.Solat' => 1,
                        'Bahasa Arab' => 1,
                        'Al-Miftah' => 1,
                        'Hadist' => 1,
                        'Tauhid' => 1,
                        'Mahfudzot' => 1,
                        'T. Islam' => 1,
                        'T. Qur’an' => 1,
                        'Sorrof' => 1,
                        'Fiqih' => 1
                ]
            ];

            $assignments = [
                    [
                        'pengajar' => 'Ust. Yoga',
                        'mapel' => 'Tajwid',
                        'kelas' => 'Wustho 1A'
                ],
                    [
                        'pengajar' => 'Ust. Yoga',
                        'mapel' => 'P.Solat',
                        'kelas' => 'Wustho 1A'
                ],
                    [
                        'pengajar' => 'Ust. Yoga',
                        'mapel' => 'Doa Sehari-hari',
                        'kelas' => 'Wustho 1A'
                ],
                    [
                        'pengajar' => 'Ust. Yoga',
                        'mapel' => 'T. Islam',
                        'kelas' => 'Wustho 1A'
                ],
                    [
                        'pengajar' => 'Ust. Yoga',
                        'mapel' => 'Mahfudzot',
                        'kelas' => 'Wustho 1A'
                ],
                    [
                        'pengajar' => 'Ust. Yoga',
                        'mapel' => 'Bahasa Arab',
                        'kelas' => 'Wustho 1B'
                ],
                    [
                        'pengajar' => 'Ust. Yoga',
                        'mapel' => 'Bahasa Arab',
                        'kelas' => 'Wustho 2B'
                ],
                    [
                        'pengajar' => 'Ustdz. Mahmudah',
                        'mapel' => 'Akhlaq',
                        'kelas' => 'Wustho 1A'
                ],
                    [
                        'pengajar' => 'Ust. Jalaluddin',
                        'mapel' => 'Bahasa Arab',
                        'kelas' => 'Wustho 1A'
                ],
                    [
                        'pengajar' => 'Ust. Firman',
                        'mapel' => 'Bahasa Inggris',
                        'kelas' => 'Wustho 1A'
                ],
                    [
                        'pengajar' => 'Ust. Firman',
                        'mapel' => 'Bahasa Inggris',
                        'kelas' => 'Wustho 1B'
                ],
                    [
                        'pengajar' => 'Ust. Firman',
                        'mapel' => 'T. Islam',
                        'kelas' => 'Wustho 1B'
                ],
                    [
                        'pengajar' => 'Ust. Shofiyullah',
                        'mapel' => 'Hadist',
                        'kelas' => 'Wustho 1A'
                ],
                    [
                        'pengajar' => 'Ust. Shofiyullah',
                        'mapel' => 'Hadist',
                        'kelas' => 'Wustho 1B'
                ],
                    [
                        'pengajar' => 'Ust. Shofiyullah',
                        'mapel' => 'Fiqih',
                        'kelas' => 'Wustho 1A'
                ],
                    [
                        'pengajar' => 'Ust. Shofiyullah',
                        'mapel' => 'Bahasa Arab',
                        'kelas' => 'Wustho 3A'
                ],
                    [
                        'pengajar' => 'Ust. Shofiyullah',
                        'mapel' => 'Bahasa Arab',
                        'kelas' => 'Wustho 3B'
                ],
                    [
                        'pengajar' => 'Ust. Shofiyullah',
                        'mapel' => 'Tauhid',
                        'kelas' => 'Wustho 3A'
                ],
                    [
                        'pengajar' => 'Ustdz. Mayas',
                        'mapel' => 'Tauhid',
                        'kelas' => 'Wustho 1A'
                ],
                    [
                        'pengajar' => 'Ustdz. Mayas',
                        'mapel' => 'Tauhid',
                        'kelas' => 'Wustho 1B'
                ],
                    [
                        'pengajar' => 'Ustdz. Mayas',
                        'mapel' => 'Doa Sehari-hari',
                        'kelas' => 'Wustho 1B'
                ],
                    [
                        'pengajar' => 'Ustdz. Mayas',
                        'mapel' => 'Doa Sehari-hari',
                        'kelas' => 'Wustho 2B'
                ],
                    [
                        'pengajar' => 'Ustdz. Mayas',
                        'mapel' => 'Akhlaq',
                        'kelas' => 'Wustho 1B'
                ],
                    [
                        'pengajar' => 'Ustdz. Mayas',
                        'mapel' => 'P.Solat',
                        'kelas' => 'Wustho 1B'
                ],
                    [
                        'pengajar' => 'Ustdz. Mayas',
                        'mapel' => 'P.Solat',
                        'kelas' => 'Wustho 3A'
                ],
                    [
                        'pengajar' => 'Ustdz. Mayas',
                        'mapel' => 'P.Solat',
                        'kelas' => 'Wustho 3B'
                ],
                    [
                        'pengajar' => 'Ustdz. Mayas',
                        'mapel' => 'Tajwid',
                        'kelas' => 'Wustho 1B'
                ],
                    [
                        'pengajar' => 'Ustdz. Mayas',
                        'mapel' => 'Fiqih',
                        'kelas' => 'Wustho 1B'
                ],
                    [
                        'pengajar' => 'Ustdz. Ima',
                        'mapel' => 'T. Qur’an',
                        'kelas' => 'Wustho 1A'
                ],
                    [
                        'pengajar' => 'Ustdz. Ima',
                        'mapel' => 'T. Qur’an',
                        'kelas' => 'Wustho 1B'
                ],
                    [
                        'pengajar' => 'Ustdz. Ima',
                        'mapel' => 'T. Qur’an',
                        'kelas' => 'Wustho 2A'
                ],
                    [
                        'pengajar' => 'Ustdz. Ima',
                        'mapel' => 'T. Qur’an',
                        'kelas' => 'Wustho 2B'
                ],
                    [
                        'pengajar' => 'Ustdz. Irma',
                        'mapel' => 'Sorrof',
                        'kelas' => 'Wustho 2A'
                ],
                    [
                        'pengajar' => 'Ustdz. Irma',
                        'mapel' => 'Sorrof',
                        'kelas' => 'Wustho 2B'
                ],
                    [
                        'pengajar' => 'Ustdz. Irma',
                        'mapel' => 'Hadist',
                        'kelas' => 'Wustho 2B'
                ],
                    [
                        'pengajar' => 'Ustdz. Irma',
                        'mapel' => 'Al-Miftah',
                        'kelas' => 'Wustho 2B'
                ],
                    [
                        'pengajar' => 'Ustdz. Putri',
                        'mapel' => 'Mahfudzot',
                        'kelas' => 'Wustho 1B'
                ],
                    [
                        'pengajar' => 'Ustdz. Putri',
                        'mapel' => 'Tauhid',
                        'kelas' => 'Wustho 2A'
                ],
                    [
                        'pengajar' => 'Ustdz. Putri',
                        'mapel' => 'Tauhid',
                        'kelas' => 'Wustho 2B'
                ],
                    [
                        'pengajar' => 'Ustdz. Putri',
                        'mapel' => 'Tauhid',
                        'kelas' => 'Wustho 3B'
                ],
                    [
                        'pengajar' => 'Ustdz. Putri',
                        'mapel' => 'Sorrof',
                        'kelas' => 'Wustho 3A'
                ],
                    [
                        'pengajar' => 'Ustdz. Putri',
                        'mapel' => 'Sorrof',
                        'kelas' => 'Wustho 3B'
                ],
                    [
                        'pengajar' => 'Ustdz. Putri',
                        'mapel' => 'Al-Miftah',
                        'kelas' => 'Wustho 3B'
                ],
                    [
                        'pengajar' => 'Nyai Fatimah',
                        'mapel' => 'Fiqih',
                        'kelas' => 'Wustho 2A'
                ],
                    [
                        'pengajar' => 'Nyai Fatimah',
                        'mapel' => 'Fiqih',
                        'kelas' => 'Wustho 2B'
                ],
                    [
                        'pengajar' => 'Nyai Fatimah',
                        'mapel' => 'Fiqih',
                        'kelas' => 'Wustho 3A'
                ],
                    [
                        'pengajar' => 'Nyai Fatimah',
                        'mapel' => 'Fiqih',
                        'kelas' => 'Wustho 3B'
                ],
                    [
                        'pengajar' => 'Nyai Jamilah',
                        'mapel' => 'P.Solat',
                        'kelas' => 'Wustho 2A'
                ],
                    [
                        'pengajar' => 'Nyai Jamilah',
                        'mapel' => 'P.Solat',
                        'kelas' => 'Wustho 2B'
                ],
                    [
                        'pengajar' => 'Nyai Jamilah',
                        'mapel' => 'Akhlaq',
                        'kelas' => 'Wustho 3A'
                ],
                    [
                        'pengajar' => 'Nyai Jamilah',
                        'mapel' => 'Akhlaq',
                        'kelas' => 'Wustho 3B'
                ],
                    [
                        'pengajar' => 'Ust. Farhan',
                        'mapel' => 'T. Islam',
                        'kelas' => 'Wustho 2A'
                ],
                    [
                        'pengajar' => 'Ust. Farhan',
                        'mapel' => 'T. Islam',
                        'kelas' => 'Wustho 2B'
                ],
                    [
                        'pengajar' => 'Ust. Farhan',
                        'mapel' => 'T. Islam',
                        'kelas' => 'Wustho 3A'
                ],
                    [
                        'pengajar' => 'Ust. Farhan',
                        'mapel' => 'T. Islam',
                        'kelas' => 'Wustho 3B'
                ],
                    [
                        'pengajar' => 'Ust. Hafif',
                        'mapel' => 'Hadist',
                        'kelas' => 'Wustho 2A'
                ],
                    [
                        'pengajar' => 'Ust. Hafif',
                        'mapel' => 'Doa Sehari-hari',
                        'kelas' => 'Wustho 2A'
                ],
                    [
                        'pengajar' => 'Ust. Hafif',
                        'mapel' => 'Akhlaq',
                        'kelas' => 'Wustho 2A'
                ],
                    [
                        'pengajar' => 'Ust. Hafif',
                        'mapel' => 'Tajwid',
                        'kelas' => 'Wustho 2A'
                ],
                    [
                        'pengajar' => 'Ust. Hafif',
                        'mapel' => 'Tajwid',
                        'kelas' => 'Wustho 2B'
                ],
                    [
                        'pengajar' => 'Ust. Hafif',
                        'mapel' => 'Mahfudzot',
                        'kelas' => 'Wustho 3A'
                ],
                    [
                        'pengajar' => 'Ust. Fajar',
                        'mapel' => 'Al-Miftah',
                        'kelas' => 'Wustho 2A'
                ],
                    [
                        'pengajar' => 'Ust. Fajar',
                        'mapel' => 'Al-Miftah',
                        'kelas' => 'Wustho 3A'
                ],
                    [
                        'pengajar' => 'Ust. Fajar',
                        'mapel' => 'Hadist',
                        'kelas' => 'Wustho 3A'
                ],
                    [
                        'pengajar' => 'Ustdz. Najla',
                        'mapel' => 'Akhlaq',
                        'kelas' => 'Wustho 2B'
                ],
                    [
                        'pengajar' => 'Ustdz. Hosiyeh',
                        'mapel' => 'Tajwid',
                        'kelas' => 'Wustho 3A'
                ],
                    [
                        'pengajar' => 'Ustdz. Hosiyeh',
                        'mapel' => 'Tajwid',
                        'kelas' => 'Wustho 3B'
                ],
                    [
                        'pengajar' => 'Ust. Hamdih',
                        'mapel' => 'T. Qur’an',
                        'kelas' => 'Wustho 3A'
                ],
                    [
                        'pengajar' => 'Ust. Hamdih',
                        'mapel' => 'T. Qur’an',
                        'kelas' => 'Wustho 3B'
                ],
                    [
                        'pengajar' => 'Ustdz. Mahmudah',
                        'mapel' => 'Aqidah Akhlak',
                        'kelas' => 'Ula 1'
                ],
                    [
                        'pengajar' => 'Ustdz. Mahmudah',
                        'mapel' => 'P.Solat',
                        'kelas' => 'Ula 1'
                ],
                    [
                        'pengajar' => 'Ustdz. Mahmudah',
                        'mapel' => 'P.Solat',
                        'kelas' => 'Ula 2'
                ],
                    [
                        'pengajar' => 'Ustdz. Mahmudah',
                        'mapel' => 'Fiqih',
                        'kelas' => 'Ula 1'
                ],
                    [
                        'pengajar' => 'Ustdz. Mahmudah',
                        'mapel' => 'Kitabatul Arab',
                        'kelas' => 'Ula 1'
                ],
                    [
                        'pengajar' => 'Ustdz. Mahmudah',
                        'mapel' => 'Kitabatul Arab',
                        'kelas' => 'Ula 2'
                ],
                    [
                        'pengajar' => 'Ustdz. Jelita',
                        'mapel' => 'Tilawati',
                        'kelas' => 'Ula 1'
                ],
                    [
                        'pengajar' => 'Ustdz. Jelita',
                        'mapel' => 'Imla',
                        'kelas' => 'Ula 1'
                ],
                    [
                        'pengajar' => 'Ustdz. Jelita',
                        'mapel' => 'Tauhid',
                        'kelas' => 'Ula 1'
                ],
                    [
                        'pengajar' => 'Ustdz. Jelita',
                        'mapel' => 'T. Qur’an',
                        'kelas' => 'Ula 2'
                ],
                    [
                        'pengajar' => 'Ustdz. Irma',
                        'mapel' => 'Bahasa Arab',
                        'kelas' => 'Ula 1'
                ],
                    [
                        'pengajar' => 'Ust. Farid',
                        'mapel' => 'T. Islam',
                        'kelas' => 'Ula 1'
                ],
                    [
                        'pengajar' => 'Ust. Farid',
                        'mapel' => 'T. Islam',
                        'kelas' => 'Ula 2'
                ],
                    [
                        'pengajar' => 'Ust. Farid',
                        'mapel' => 'Imla',
                        'kelas' => 'Ula 2'
                ],
                    [
                        'pengajar' => 'Ust. Farid',
                        'mapel' => 'Sorrof',
                        'kelas' => 'Ula 4'
                ],
                    [
                        'pengajar' => 'Ust. Farid',
                        'mapel' => 'P.Solat',
                        'kelas' => 'Ula 6A'
                ],
                    [
                        'pengajar' => 'Ustdz. Nabila',
                        'mapel' => 'Doa Sehari-hari',
                        'kelas' => 'Ula 1'
                ],
                    [
                        'pengajar' => 'Ustdz. Nabila',
                        'mapel' => 'P.Solat',
                        'kelas' => 'Ula 3'
                ],
                    [
                        'pengajar' => 'Ustdz. Nabila',
                        'mapel' => 'Tajwid',
                        'kelas' => 'Ula 3'
                ],
                    [
                        'pengajar' => 'Ustdz. Nabila',
                        'mapel' => 'Fiqih',
                        'kelas' => 'Ula 3'
                ],
                    [
                        'pengajar' => 'Ustdz. Nabila',
                        'mapel' => 'T. Islam',
                        'kelas' => 'Ula 3'
                ],
                    [
                        'pengajar' => 'Ustdz. Nabila',
                        'mapel' => 'Aqidah Akhlak',
                        'kelas' => 'Ula 3'
                ],
                    [
                        'pengajar' => 'Ust. Firman',
                        'mapel' => 'T. Qur’an',
                        'kelas' => 'Ula 1'
                ],
                    [
                        'pengajar' => 'Ust. Firman',
                        'mapel' => 'P.Solat',
                        'kelas' => 'Ula 5'
                ],
                    [
                        'pengajar' => 'Ust. Firman',
                        'mapel' => 'Bahasa Arab',
                        'kelas' => 'Ula 5'
                ],
                    [
                        'pengajar' => 'Ust. Firman',
                        'mapel' => 'Aqidah Akhlak',
                        'kelas' => 'Ula 5'
                ],
                    [
                        'pengajar' => 'Ust. Firman',
                        'mapel' => 'T. Islam',
                        'kelas' => 'Ula 5'
                ],
                    [
                        'pengajar' => 'Ust. Firman',
                        'mapel' => 'Tauhid',
                        'kelas' => 'Ula 5'
                ],
                    [
                        'pengajar' => 'Ust. Hafif',
                        'mapel' => 'Bahasa Arab',
                        'kelas' => 'Ula 2'
                ],
                    [
                        'pengajar' => 'Ustdz. Juhairia',
                        'mapel' => 'Tilawati',
                        'kelas' => 'Ula 2'
                ],
                    [
                        'pengajar' => 'Ustdz. Juhairia',
                        'mapel' => 'Doa Sehari-hari',
                        'kelas' => 'Ula 2'
                ],
                    [
                        'pengajar' => 'Ustdz. Juhairia',
                        'mapel' => 'Tauhid',
                        'kelas' => 'Ula 2'
                ],
                    [
                        'pengajar' => 'Ustdz. Juhairia',
                        'mapel' => 'Fiqih',
                        'kelas' => 'Ula 2'
                ],
                    [
                        'pengajar' => 'Ust. Afan',
                        'mapel' => 'Aqidah Akhlak',
                        'kelas' => 'Ula 2'
                ],
                    [
                        'pengajar' => 'Ust. Afan',
                        'mapel' => 'Doa Sehari-hari',
                        'kelas' => 'Ula 3'
                ],
                    [
                        'pengajar' => 'Ust. Afan',
                        'mapel' => 'Imla',
                        'kelas' => 'Ula 3'
                ],
                    [
                        'pengajar' => 'Ust. Afan',
                        'mapel' => 'Hadist',
                        'kelas' => 'Ula 4'
                ],
                    [
                        'pengajar' => 'Ust. Marsel',
                        'mapel' => 'Tilawati',
                        'kelas' => 'Ula 3'
                ],
                    [
                        'pengajar' => 'Ust. Marsel',
                        'mapel' => 'Doa Sehari-hari',
                        'kelas' => 'Ula 4'
                ],
                    [
                        'pengajar' => 'Ust. Marsel',
                        'mapel' => 'Doa Sehari-hari',
                        'kelas' => 'Ula 6A'
                ],
                    [
                        'pengajar' => 'Ust. Marsel',
                        'mapel' => 'Aqidah Akhlak',
                        'kelas' => 'Ula 6A'
                ],
                    [
                        'pengajar' => 'Ustdz. Aliya',
                        'mapel' => 'Bahasa Arab',
                        'kelas' => 'Ula 3'
                ],
                    [
                        'pengajar' => 'Ustdz. Aliya',
                        'mapel' => 'Bahasa Arab',
                        'kelas' => 'Ula 4'
                ],
                    [
                        'pengajar' => 'Ust. Farhan',
                        'mapel' => 'Tauhid',
                        'kelas' => 'Ula 3'
                ],
                    [
                        'pengajar' => 'Ust. Farhan',
                        'mapel' => 'Tauhid',
                        'kelas' => 'Ula 6B'
                ],
                    [
                        'pengajar' => 'Ust. Farhan',
                        'mapel' => 'T. Islam',
                        'kelas' => 'Ula 4'
                ],
                    [
                        'pengajar' => 'Ust. Farhan',
                        'mapel' => 'P.Solat',
                        'kelas' => 'Ula 4'
                ],
                    [
                        'pengajar' => 'Ustdz. Putri',
                        'mapel' => 'T. Qur’an',
                        'kelas' => 'Ula 3'
                ],
                    [
                        'pengajar' => 'Ustdz. Putri',
                        'mapel' => 'T. Qur’an',
                        'kelas' => 'Ula 4'
                ],
                    [
                        'pengajar' => 'Ustdz. Putri',
                        'mapel' => 'T. Qur’an',
                        'kelas' => 'Ula 5'
                ],
                    [
                        'pengajar' => 'Ustdz. Ningsih',
                        'mapel' => 'Fiqih',
                        'kelas' => 'Ula 4'
                ],
                    [
                        'pengajar' => 'Ustdz. Ningsih',
                        'mapel' => 'Tajwid',
                        'kelas' => 'Ula 4'
                ],
                    [
                        'pengajar' => 'Ustdz. Ningsih',
                        'mapel' => 'Nahwu',
                        'kelas' => 'Ula 5'
                ],
                    [
                        'pengajar' => 'Ustdz. Ningsih',
                        'mapel' => 'Nahwu',
                        'kelas' => 'Ula 6A'
                ],
                    [
                        'pengajar' => 'Ustdz. Ningsih',
                        'mapel' => 'Nahwu',
                        'kelas' => 'Ula 6B'
                ],
                    [
                        'pengajar' => 'Ustdz. Ningsih',
                        'mapel' => 'Hadist',
                        'kelas' => 'Ula 5'
                ],
                    [
                        'pengajar' => 'Ustdz. Ningsih',
                        'mapel' => 'Hadist',
                        'kelas' => 'Ula 6A'
                ],
                    [
                        'pengajar' => 'Ustdz. Ningsih',
                        'mapel' => 'Sorrof',
                        'kelas' => 'Ula 5'
                ],
                    [
                        'pengajar' => 'Ustdz. Ningsih',
                        'mapel' => 'Sorrof',
                        'kelas' => 'Ula 6A'
                ],
                    [
                        'pengajar' => 'Ustdz. Ningsih',
                        'mapel' => 'Sorrof',
                        'kelas' => 'Ula 6B'
                ],
                    [
                        'pengajar' => 'Ustdz. Ima',
                        'mapel' => 'Nahwu',
                        'kelas' => 'Ula 4'
                ],
                    [
                        'pengajar' => 'Ustdz. Najla',
                        'mapel' => 'Aqidah Akhlak',
                        'kelas' => 'Ula 4'
                ],
                    [
                        'pengajar' => 'Ustdz. Najla',
                        'mapel' => 'Tauhid',
                        'kelas' => 'Ula 4'
                ],
                    [
                        'pengajar' => 'Ustdz. Najla',
                        'mapel' => 'Bahasa Arab',
                        'kelas' => 'Ula 6A'
                ],
                    [
                        'pengajar' => 'Ustdz. Najla',
                        'mapel' => 'T. Islam',
                        'kelas' => 'Ula 6A'
                ],
                    [
                        'pengajar' => 'Ustdz. Najla',
                        'mapel' => 'T. Qur’an',
                        'kelas' => 'Ula 6A'
                ],
                    [
                        'pengajar' => 'Ustdz. Najla',
                        'mapel' => 'P.Solat',
                        'kelas' => 'Ula 6B'
                ],
                    [
                        'pengajar' => 'Ustdz. Najla',
                        'mapel' => 'Doa Sehari-hari',
                        'kelas' => 'Ula 6B'
                ],
                    [
                        'pengajar' => 'Ust. Osi',
                        'mapel' => 'Tajwid',
                        'kelas' => 'Ula 5'
                ],
                    [
                        'pengajar' => 'Ust. Osi',
                        'mapel' => 'Aqidah Akhlak',
                        'kelas' => 'Ula 6B'
                ],
                    [
                        'pengajar' => 'Ustdz. Sanah',
                        'mapel' => 'Doa Sehari-hari',
                        'kelas' => 'Ula 5'
                ],
                    [
                        'pengajar' => 'Ustdz. Sanah',
                        'mapel' => 'Bahasa Arab',
                        'kelas' => 'Ula 6B'
                ],
                    [
                        'pengajar' => 'Ustdz. Sanah',
                        'mapel' => 'T. Qur’an',
                        'kelas' => 'Ula 6B'
                ],
                    [
                        'pengajar' => 'Ustdz. Hosiyeh',
                        'mapel' => 'Fiqih',
                        'kelas' => 'Ula 5'
                ],
                    [
                        'pengajar' => 'Ustdz. Hosiyeh',
                        'mapel' => 'Fiqih',
                        'kelas' => 'Ula 6A'
                ],
                    [
                        'pengajar' => 'Ustdz. Hosiyeh',
                        'mapel' => 'Fiqih',
                        'kelas' => 'Ula 6B'
                ],
                    [
                        'pengajar' => 'Ustdz. Hosiyeh',
                        'mapel' => 'Tajwid',
                        'kelas' => 'Ula 6A'
                ],
                    [
                        'pengajar' => 'Ustdz. Hosiyeh',
                        'mapel' => 'Tajwid',
                        'kelas' => 'Ula 6B'
                ],
                    [
                        'pengajar' => 'Nyai Jamilah',
                        'mapel' => 'Tauhid',
                        'kelas' => 'Ula 6A'
                ],
                    [
                        'pengajar' => 'Nyai Jamilah',
                        'mapel' => 'Tauhid',
                        'kelas' => 'Ula 6B'
                ]
            ];

            $availability = [
                    'Ust. Yoga' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ustdz. Mahmudah' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ust. Jalaluddin' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ust. Firman' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ust. Shofiyullah' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ustdz. Mayas' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ustdz. Ima' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ustdz. Irma' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ustdz. Putri' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Nyai Fatimah' => [
                        'selasa',
                        'rabu'
                ],
                    'Nyai Jamilah' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ust. Farhan' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ust. Hafif' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ust. Fajar' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ustdz. Najla' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ustdz. Hosiyeh' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ust. Hamdih' => [
                        'sabtu'
                ],
                    'Ustdz. Jelita' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ust. Farid' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ustdz. Nabila' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ustdz. Juhairia' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ust. Afan' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ust. Marsel' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ustdz. Aliya' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ustdz. Ningsih' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ust. Osi' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ],
                    'Ustdz. Sanah' => [
                        'senin',
                        'selasa',
                        'rabu',
                        'kamis',
                        'jumat',
                        'sabtu'
                ]
            ];

            $constraints = [
                    [
                        'code_constraint' => 'C1',
                        'nama_constraint' => 'Pengajar Tidak Boleh Bentrok',
                        'deskripsi' => 'Seorang pengajar tidak boleh mengajar pada dua kelas atau lebih pada hari dan slot waktu yang sama, termasuk lintas jenjang Ula dan Wustho.'
                ],
                    [
                        'code_constraint' => 'C2',
                        'nama_constraint' => 'Kesesuaian Penugasan Pengajar',
                        'deskripsi' => 'Pengajar hanya dapat ditempatkan pada mata pelajaran dan kelas yang tercantum dalam data penugasan.'
                ],
                    [
                        'code_constraint' => 'C3',
                        'nama_constraint' => 'Kesesuaian Mata Pelajaran dengan Kurikulum Kelas',
                        'deskripsi' => 'Mata pelajaran yang dijadwalkan harus terdaftar dalam kurikulum kelas yang bersangkutan.'
                ],
                    [
                        'code_constraint' => 'C4',
                        'nama_constraint' => 'Frekuensi Mata Pelajaran',
                        'deskripsi' => 'Setiap mata pelajaran reguler dijadwalkan sesuai frekuensi mingguan pada kurikulum kelas, yaitu satu kali per minggu untuk data saat ini.'
                ],
                    [
                        'code_constraint' => 'C5',
                        'nama_constraint' => 'Kelas Tidak Boleh Bentrok',
                        'deskripsi' => 'Satu kelas hanya dapat menerima satu kegiatan pembelajaran pada setiap kombinasi hari dan slot waktu.'
                ],
                    [
                        'code_constraint' => 'C6',
                        'nama_constraint' => 'Tidak Boleh Ada Jam Kosong',
                        'deskripsi' => 'Setiap slot JP1 dan JP2 pada setiap hari operasional untuk seluruh kelas harus terisi satu kegiatan pembelajaran.'
                ],
                    [
                        'code_constraint' => 'C7',
                        'nama_constraint' => 'Ketersediaan Hari Pengajar',
                        'deskripsi' => 'Pengajar hanya dapat dijadwalkan pada hari yang dinyatakan tersedia.'
                ],
                    [
                        'code_constraint' => 'C8',
                        'nama_constraint' => 'Frekuensi Khusus Mata Pelajaran Tilawati',
                        'deskripsi' => 'Mata pelajaran Tilawati pada Ula 1, Ula 2, dan Ula 3 dijadwalkan dua kali seminggu dan kedua pertemuan berada pada hari yang berbeda.'
                ],
                    [
                        'code_constraint' => 'C9',
                        'nama_constraint' => 'Pembatasan Slot Waktu Pembelajaran',
                        'deskripsi' => 'Penjadwalan hanya menggunakan dua slot waktu yang tersedia, yaitu JP1 dan JP2.'
                ]
            ];

            // 1. Data pengajar: user_id dan no_tlp dibiarkan kosong karena belum ada
            //    data akun dan nomor telepon di dokumen sumber.
            $teacherModels = [];
            foreach ($teachers as $name) {
                $teacherModels[$name] = Pengajar::firstOrCreate(
                    ['nama' => $name],
                    ['user_id' => null, 'no_tlp' => null]
                );
            }

            // 2. Data kelas Ula dan Wustho.
            $classModels = [];
            foreach ($classes as $row) {
                $classModels[$row['nama_kelas']] = Kelas::firstOrCreate(
                    ['nama_kelas' => $row['nama_kelas']],
                    ['jenjang' => $row['jenjang']]
                );
            }

            // 3. Daftar mata pelajaran unik lintas dua jenjang.
            $subjectModels = [];
            foreach ($subjects as $name) {
                $subjectModels[$name] = MataPelajaran::firstOrCreate(
                    ['nama_mapel' => $name]
                );
            }

            // 4. Slot waktu. Jam mulai dan selesai tidak diisi karena dokumen
            //    hanya menetapkan rentang umum 14.00-16.30, bukan batas tiap JP.
            foreach (['JP1', 'JP2'] as $slotCode) {
                SlotWaktu::firstOrCreate(
                    ['kode_slot' => $slotCode],
                    ['jam_mulai' => null, 'jam_selesai' => null]
                );
            }

            // 5. Kurikulum kelas beserta frekuensi per minggu.
            foreach ($curriculum as $className => $subjectsInClass) {
                foreach ($subjectsInClass as $subjectName => $frequency) {
                    KurikulumKelas::updateOrCreate(
                        [
                            'kelas_id' => $classModels[$className]->id,
                            'mapel_id' => $subjectModels[$subjectName]->id,
                        ],
                        ['frekuensi_mingguan' => $frequency]
                    );
                }
            }

            // 6. Penugasan yang tertulis di dokumen sumber.
            //    Data ini memuat kandidat pengajar yang boleh mengampu mapel-kelas.
            foreach ($assignments as $row) {
                Penugasan::firstOrCreate([
                    'pengajar_id' => $teacherModels[$row['pengajar']]->id,
                    'mapel_id' => $subjectModels[$row['mapel']]->id,
                    'kelas_id' => $classModels[$row['kelas']]->id,
                ]);
            }

            // 7. Hari tersedia. Untuk pengajar tanpa pembatasan khusus yang tertulis,
            //    seluruh hari Senin-Sabtu diinisialisasi sebagai tersedia.
            foreach ($availability as $teacherName => $days) {
                foreach ($days as $day) {
                    KetersediaanHari::firstOrCreate([
                        'pengajar_id' => $teacherModels[$teacherName]->id,
                        'hari' => $day,
                    ]);
                }
            }

            // 8. Referensi hard constraint C1-C9.
            foreach ($constraints as $row) {
                ConstraintModel::updateOrCreate(
                    ['code_constraint' => $row['code_constraint']],
                    [
                        'nama_constraint' => $row['nama_constraint'],
                        'deskripsi' => $row['deskripsi'],
                    ]
                );
            }
        });

        $this->command?->info('Seeder penjadwalan selesai dijalankan.');
        $this->command?->warn('Data penugasan masih perlu diverifikasi sebelum Generate Jadwal: terdapat 5 pasangan kelas-mapel tanpa penugasan pada dokumen sumber.');
    }
}

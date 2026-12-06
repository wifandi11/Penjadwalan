
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
         * 1. Tambahkan kolom snapshot.
         */
        Schema::table('jadwals', function (Blueprint $table) {
            $table->unsignedBigInteger('pengajar_id_snapshot')
                ->nullable()
                ->after('penugasan_id')
                ->index('jadwals_pengajar_snapshot_index');

            $table->string('nama_pengajar_snapshot')
                ->nullable();

            $table->unsignedBigInteger('kelas_id_snapshot')
                ->nullable();

            $table->string('nama_kelas_snapshot')
                ->nullable();

            $table->string('jenjang_snapshot', 20)
                ->nullable();

            $table->unsignedBigInteger('mapel_id_snapshot')
                ->nullable();

            $table->string('nama_mapel_snapshot')
                ->nullable();
        });

        /*
         * 2. Salin informasi dari tabel master
         * ke dalam setiap baris jadwal yang sudah ada.
         */
        DB::statement("
            UPDATE jadwals AS j
            INNER JOIN penugasans AS p
                ON p.id = j.penugasan_id
            INNER JOIN pengajars AS pg
                ON pg.id = p.pengajar_id
            INNER JOIN kelas AS k
                ON k.id = p.kelas_id
            INNER JOIN mata_pelajarans AS mp
                ON mp.id = p.mapel_id
            SET
                j.pengajar_id_snapshot = p.pengajar_id,
                j.nama_pengajar_snapshot = pg.nama,
                j.kelas_id_snapshot = p.kelas_id,
                j.nama_kelas_snapshot = k.nama_kelas,
                j.jenjang_snapshot = k.jenjang,
                j.mapel_id_snapshot = p.mapel_id,
                j.nama_mapel_snapshot = mp.nama_mapel
        ");

        /*
         * 3. Pastikan seluruh jadwal lama
         * berhasil mendapatkan data snapshot.
         */
        $jadwalBelumTersalin = DB::table('jadwals')
            ->where(function ($query) {
                $query->whereNull('nama_pengajar_snapshot')
                    ->orWhereNull('nama_kelas_snapshot')
                    ->orWhereNull('jenjang_snapshot')
                    ->orWhereNull('nama_mapel_snapshot');
            })
            ->exists();

        if ($jadwalBelumTersalin) {
            throw new \RuntimeException(
                'Snapshot belum berhasil disalin untuk seluruh jadwal. '
                . 'Perubahan foreign key dibatalkan.'
            );
        }

        /*
         * 4. Lepaskan foreign key lama.
         */
        Schema::table('jadwals', function (Blueprint $table) {
            $table->dropForeign(
                'jadwals_penugasan_id_foreign'
            );
        });

        /*
         * 5. Ubah penugasan_id agar boleh NULL.
         */
        DB::statement("
            ALTER TABLE jadwals
            MODIFY penugasan_id BIGINT UNSIGNED NULL
        ");

        /*
         * 6. Buat kembali foreign key dengan SET NULL.
         */
        Schema::table('jadwals', function (Blueprint $table) {
            $table->foreign(
                'penugasan_id',
                'jadwals_penugasan_id_foreign'
            )
                ->references('id')
                ->on('penugasans')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        /*
         * Rollback tidak boleh dilakukan apabila sudah ada
         * jadwal yang penugasannya dihapus (penugasan_id NULL).
         */
        if (DB::table('jadwals')
            ->whereNull('penugasan_id')
            ->exists()) {
            throw new \RuntimeException(
                'Rollback tidak dapat dilakukan karena terdapat '
                . 'jadwal yang sudah tidak memiliki penugasan.'
            );
        }

        Schema::table('jadwals', function (Blueprint $table) {
            $table->dropForeign(
                'jadwals_penugasan_id_foreign'
            );
        });

        DB::statement("
            ALTER TABLE jadwals
            MODIFY penugasan_id BIGINT UNSIGNED NOT NULL
        ");

        Schema::table('jadwals', function (Blueprint $table) {
            $table->foreign(
                'penugasan_id',
                'jadwals_penugasan_id_foreign'
            )
                ->references('id')
                ->on('penugasans')
                ->cascadeOnDelete();

            $table->dropIndex('jadwals_pengajar_snapshot_index');

            $table->dropColumn([
                'pengajar_id_snapshot',
                'nama_pengajar_snapshot',
                'kelas_id_snapshot',
                'nama_kelas_snapshot',
                'jenjang_snapshot',
                'mapel_id_snapshot',
                'nama_mapel_snapshot',
            ]);
        });
    }
};

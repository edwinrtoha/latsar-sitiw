<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1) Tambah kolom DATE baru (nullable mengikuti kolom lama)
        Schema::table('lendings', function (Blueprint $table) {
            $table->date('tanggal_peminjaman_new')->nullable()->after('durasi_peminjaman');
            $table->date('tanggal_pengembalian_new')->nullable()->after('tanggal_peminjaman_new');
        });

        // 2) Backfill dari kolom lama -> kolom baru (jaga NULL tetap NULL)
        // DATE() di MySQL & SQLite sama-sama menghasilkan 'YYYY-MM-DD'
        DB::statement("
            UPDATE lendings
            SET
                tanggal_peminjaman_new   = CASE WHEN tanggal_peminjaman   IS NULL THEN NULL ELSE DATE(tanggal_peminjaman)   END,
                tanggal_pengembalian_new = CASE WHEN tanggal_pengembalian IS NULL THEN NULL ELSE DATE(tanggal_pengembalian) END
        ");


        // 3) Ganti kolom: hapus lama, rename _new -> nama asli
        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'])) {
            // MySQL/MariaDB: lakukan dalam dua statement agar jelas
            DB::statement("ALTER TABLE lendings DROP COLUMN tanggal_peminjaman, DROP COLUMN tanggal_pengembalian");
            DB::statement("ALTER TABLE lendings CHANGE tanggal_peminjaman_new tanggal_peminjaman DATE NULL, CHANGE tanggal_pengembalian_new tanggal_pengembalian DATE NULL");
        } elseif ($driver === 'sqlite') {
            // SQLite (>= 3.25 mendukung RENAME COLUMN, >= 3.35 mendukung DROP COLUMN)
            DB::statement("ALTER TABLE lendings RENAME COLUMN tanggal_peminjaman TO _old_tanggal_peminjaman");
            DB::statement("ALTER TABLE lendings RENAME COLUMN tanggal_pengembalian TO _old_tanggal_pengembalian");

            DB::statement("ALTER TABLE lendings RENAME COLUMN tanggal_peminjaman_new TO tanggal_peminjaman");
            DB::statement("ALTER TABLE lendings RENAME COLUMN tanggal_pengembalian_new TO tanggal_pengembalian");

            DB::statement("ALTER TABLE lendings DROP COLUMN _old_tanggal_peminjaman");
            DB::statement("ALTER TABLE lendings DROP COLUMN _old_tanggal_pengembalian");
        } else {
            // Fallback aman: kalau ada driver lain, tetap coba via Schema renameColumn (butuh DBAL di sebagian DB)
            Schema::table('lendings', function (Blueprint $table) {
                $table->dropColumn(['tanggal_peminjaman', 'tanggal_pengembalian']);
            });
            Schema::table('lendings', function (Blueprint $table) {
                $table->renameColumn('tanggal_peminjaman_new', 'tanggal_peminjaman');
                $table->renameColumn('tanggal_pengembalian_new', 'tanggal_pengembalian');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Balikkan ke DATETIME (jika perlu)
        Schema::table('lendings', function (Blueprint $table) {
            $table->dateTime('tanggal_peminjaman_dt')->nullable()->after('durasi_peminjaman');
            $table->dateTime('tanggal_pengembalian_dt')->nullable()->after('tanggal_peminjaman_dt');
        });

        // Set jam ke 00:00:00 supaya deterministik saat revert
        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'])) {
            DB::statement("
                UPDATE lendings
                SET
                    tanggal_peminjaman_dt   = CASE WHEN tanggal_peminjaman   IS NULL THEN NULL ELSE CAST(CONCAT(tanggal_peminjaman, ' 00:00:00') AS DATETIME) END,
                    tanggal_pengembalian_dt = CASE WHEN tanggal_pengembalian IS NULL THEN NULL ELSE CAST(CONCAT(tanggal_pengembalian, ' 00:00:00') AS DATETIME) END
            ");
            DB::statement("ALTER TABLE lendings DROP COLUMN tanggal_peminjaman, DROP COLUMN tanggal_pengembalian");
            DB::statement("ALTER TABLE lendings CHANGE tanggal_peminjaman_dt tanggal_peminjaman DATETIME NULL, CHANGE tanggal_pengembalian_dt tanggal_pengembalian DATETIME NULL");
        } elseif ($driver === 'sqlite') {
            DB::statement("
                UPDATE lendings
                SET
                    tanggal_peminjaman_dt   = CASE WHEN tanggal_peminjaman   IS NULL THEN NULL ELSE (tanggal_peminjaman || ' 00:00:00') END,
                    tanggal_pengembalian_dt = CASE WHEN tanggal_pengembalian IS NULL THEN NULL ELSE (tanggal_pengembalian || ' 00:00:00') END
            ");
            DB::statement("ALTER TABLE lendings RENAME COLUMN tanggal_peminjaman TO _old_tanggal_peminjaman");
            DB::statement("ALTER TABLE lendings RENAME COLUMN tanggal_pengembalian TO _old_tanggal_pengembalian");

            DB::statement("ALTER TABLE lendings RENAME COLUMN tanggal_peminjaman_dt TO tanggal_peminjaman");
            DB::statement("ALTER TABLE lendings RENAME COLUMN tanggal_pengembalian_dt TO tanggal_pengembalian");

            DB::statement("ALTER TABLE lendings DROP COLUMN _old_tanggal_peminjaman");
            DB::statement("ALTER TABLE lendings DROP COLUMN _old_tanggal_pengembalian");
        } else {
            Schema::table('lendings', function (Blueprint $table) {
                $table->dropColumn(['tanggal_peminjaman', 'tanggal_pengembalian']);
            });
            Schema::table('lendings', function (Blueprint $table) {
                $table->renameColumn('tanggal_peminjaman_dt', 'tanggal_peminjaman');
                $table->renameColumn('tanggal_pengembalian_dt', 'tanggal_pengembalian');
            });
        }
    }
};

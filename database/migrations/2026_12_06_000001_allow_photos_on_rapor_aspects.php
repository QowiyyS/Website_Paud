<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            return;
        }

        DB::statement('DROP TRIGGER IF EXISTS body_raport_check_insert');
        DB::statement('DROP TRIGGER IF EXISTS body_raport_check_update');
        DB::statement("CREATE TRIGGER body_raport_check_insert BEFORE INSERT ON body_raport FOR EACH ROW WHEN NEW.jenis_bagian NOT IN ('narasi', 'dokumentasi') OR NEW.urutan IS NULL OR NEW.urutan < 1 OR (NEW.jenis_bagian = 'dokumentasi' AND (NEW.lokasi_file IS NULL OR NEW.isi_narasi IS NOT NULL)) BEGIN SELECT RAISE(ABORT, 'Struktur bagian rapor tidak valid'); END");
        DB::statement("CREATE TRIGGER body_raport_check_update BEFORE UPDATE ON body_raport FOR EACH ROW WHEN NEW.jenis_bagian NOT IN ('narasi', 'dokumentasi') OR NEW.urutan IS NULL OR NEW.urutan < 1 OR (NEW.jenis_bagian = 'dokumentasi' AND (NEW.lokasi_file IS NULL OR NEW.isi_narasi IS NOT NULL)) BEGIN SELECT RAISE(ABORT, 'Struktur bagian rapor tidak valid'); END");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            return;
        }

        DB::statement("CREATE TRIGGER body_raport_check_insert BEFORE INSERT ON body_raport FOR EACH ROW WHEN NEW.jenis_bagian NOT IN ('narasi', 'dokumentasi') OR NEW.urutan IS NULL OR NEW.urutan < 1 BEGIN SELECT RAISE(ABORT, 'Struktur bagian rapor tidak valid'); END");
        DB::statement("CREATE TRIGGER body_raport_check_update BEFORE UPDATE ON body_raport FOR EACH ROW WHEN NEW.jenis_bagian NOT IN ('narasi', 'dokumentasi') OR NEW.urutan IS NULL OR NEW.urutan < 1 BEGIN SELECT RAISE(ABORT, 'Struktur bagian rapor tidak valid'); END");
    }
};

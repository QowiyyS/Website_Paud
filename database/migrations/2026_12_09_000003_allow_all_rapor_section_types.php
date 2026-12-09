<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('DROP TRIGGER IF EXISTS body_raport_check_insert');
        DB::statement('DROP TRIGGER IF EXISTS body_raport_check_update');

        foreach (['insert', 'update'] as $action) {
            DB::statement("CREATE TRIGGER body_raport_check_{$action} BEFORE {$action} ON body_raport FOR EACH ROW WHEN NEW.jenis_bagian NOT IN ('narasi', 'dokumentasi', 'tabel') OR NEW.urutan IS NULL OR NEW.urutan < 1 BEGIN SELECT RAISE(ABORT, 'Struktur bagian rapor tidak valid'); END");
        }
    }

    public function down(): void
    {
        DB::statement('DROP TRIGGER IF EXISTS body_raport_check_insert');
        DB::statement('DROP TRIGGER IF EXISTS body_raport_check_update');

        foreach (['insert', 'update'] as $action) {
            DB::statement("CREATE TRIGGER body_raport_check_{$action} BEFORE {$action} ON body_raport FOR EACH ROW WHEN NEW.jenis_bagian NOT IN ('narasi', 'dokumentasi') OR NEW.urutan IS NULL OR NEW.urutan < 1 BEGIN SELECT RAISE(ABORT, 'Struktur bagian rapor tidak valid'); END");
        }
    }
};

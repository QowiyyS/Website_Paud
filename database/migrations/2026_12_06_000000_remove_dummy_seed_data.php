<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            $anakIds = DB::table('anak')
                ->whereIn('nis', ['PAUD-2026-001', 'PAUD-2026-002'])
                ->pluck('id_anak');

            $raporIds = DB::table('head_raport')
                ->whereIn('id_anak', $anakIds)
                ->pluck('id_rapor');

            if ($raporIds->isNotEmpty()) {
                $blokIds = DB::table('body_raport')->whereIn('id_rapor', $raporIds)->pluck('id_blok');
                DB::table('komentar_rapor')->whereIn('id_blok', $blokIds)->delete();
                DB::table('riwayat_perubahan')->whereIn('id_rapor', $raporIds)->delete();
                DB::table('body_raport')->whereIn('id_rapor', $raporIds)->delete();
                DB::table('head_raport')->whereIn('id_rapor', $raporIds)->delete();
            }

            DB::table('wali_anak')->whereIn('id_anak', $anakIds)->delete();
            DB::table('anak')->whereIn('id_anak', $anakIds)->delete();

            DB::table('pengguna')
                ->where('kode_login', 'wali')
                ->where('nama_lengkap', 'Bpk. Ahmad Fauzi (Wali Murid)')
                ->delete();
        });
    }

    public function down(): void
    {
        // Data dummy sengaja tidak dipulihkan.
    }
};

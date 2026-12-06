<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('head_raport', function (Blueprint $table) {
            $table->text('penilaian_agama')->nullable();
            $table->text('refleksi_guru')->nullable();
            $table->text('refleksi_orang_tua')->nullable();
            $table->text('kehadiran')->nullable();
            $table->text('tanggal_rapor')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('head_raport', function (Blueprint $table) {
            $table->dropColumn(['penilaian_agama', 'refleksi_guru', 'refleksi_orang_tua', 'kehadiran', 'tanggal_rapor']);
        });
    }
};

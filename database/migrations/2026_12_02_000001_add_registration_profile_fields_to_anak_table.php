<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anak', function (Blueprint $table) {
            $table->string('nama_panggilan')->nullable();
            $table->string('usia')->nullable();
            $table->string('berat_badan')->nullable();
            $table->string('tinggi_badan')->nullable();
            $table->string('lingkar_kepala')->nullable();
            $table->unsignedSmallInteger('anak_ke')->nullable();
            $table->unsignedSmallInteger('jumlah_saudara')->nullable();
            $table->string('cita_cita')->nullable();
            $table->string('hobby')->nullable();
            $table->text('riwayat_penyakit')->nullable();
            $table->text('makanan_dihindari')->nullable();
            $table->text('minuman_dihindari')->nullable();
            $table->string('nama_ayah')->nullable();
            $table->string('ttl_ayah')->nullable();
            $table->string('pekerjaan_ayah')->nullable();
            $table->string('pendidikan_ayah')->nullable();
            $table->string('pendapatan_ayah')->nullable();
            $table->string('usia_ayah')->nullable();
            $table->text('alamat_ayah')->nullable();
            $table->string('no_hp_ayah')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->string('ttl_ibu')->nullable();
            $table->string('pekerjaan_ibu')->nullable();
            $table->string('pendidikan_ibu')->nullable();
            $table->string('pendapatan_ibu')->nullable();
            $table->string('usia_ibu')->nullable();
            $table->text('alamat_ibu')->nullable();
            $table->string('no_hp_ibu')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('anak', function (Blueprint $table) {
            $table->dropColumn([
                'nama_panggilan', 'usia', 'berat_badan', 'tinggi_badan', 'lingkar_kepala', 'anak_ke', 'jumlah_saudara',
                'cita_cita', 'hobby', 'riwayat_penyakit', 'makanan_dihindari', 'minuman_dihindari',
                'nama_ayah', 'ttl_ayah', 'pekerjaan_ayah', 'pendidikan_ayah', 'pendapatan_ayah', 'usia_ayah', 'alamat_ayah', 'no_hp_ayah',
                'nama_ibu', 'ttl_ibu', 'pekerjaan_ibu', 'pendidikan_ibu', 'pendapatan_ibu', 'usia_ibu', 'alamat_ibu', 'no_hp_ibu',
            ]);
        });
    }
};

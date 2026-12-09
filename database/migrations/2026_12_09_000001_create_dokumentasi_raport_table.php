<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumentasi_raport', function (Blueprint $table) {
            $table->id('id_dokumentasi');
            $table->foreignId('id_blok')
                ->constrained('body_raport', 'id_blok')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('lokasi_file');
            $table->text('caption')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumentasi_raport');
    }
};

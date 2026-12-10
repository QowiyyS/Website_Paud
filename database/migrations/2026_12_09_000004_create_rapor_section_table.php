<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('body_raport', function (Blueprint $table) {
            $table->unique(
                ['id_rapor', 'id_blok'],
                'body_raport_rapor_blok_unique'
            );
        });

        Schema::create('rapor_section', function (Blueprint $table) {
            $table->id('id_section');

            $table->foreignId('id_rapor')
                ->constrained('head_raport', 'id_rapor')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string('section_key', 100);
            $table->string('section_type', 20);

            $table->unsignedBigInteger('id_blok')->nullable();

            $table->foreign(['id_rapor', 'id_blok'])
                ->references(['id_rapor', 'id_blok'])
                ->on('body_raport')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->unsignedInteger('urutan');

            $table->unique(
                ['id_rapor', 'section_key'],
                'rapor_section_key_unique'
            );

            $table->unique(
                ['id_rapor', 'urutan'],
                'rapor_section_urutan_unique'
            );

            $table->unique(
                ['id_rapor', 'id_blok'],
                'rapor_section_blok_unique'
            );

            $table->index(
                ['id_rapor', 'urutan'],
                'idx_rapor_section_urutan'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rapor_section');

        Schema::table('body_raport', function (Blueprint $table) {
            $table->dropUnique('body_raport_rapor_blok_unique');
        });
    }
};

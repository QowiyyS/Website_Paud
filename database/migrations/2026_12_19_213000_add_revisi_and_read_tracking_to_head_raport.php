<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('head_raport', function (Blueprint $table) {
            if (!Schema::hasColumn('head_raport', 'bagian_revisi')) {
                $table->string('bagian_revisi', 150)->nullable();
            }
            if (!Schema::hasColumn('head_raport', 'catatan_revisi')) {
                $table->text('catatan_revisi')->nullable();
            }
            if (!Schema::hasColumn('head_raport', 'revisi_pada')) {
                $table->text('revisi_pada')->nullable();
            }
            if (!Schema::hasColumn('head_raport', 'dibaca_admin_pada')) {
                $table->text('dibaca_admin_pada')->nullable();
            }
            if (!Schema::hasColumn('head_raport', 'dibaca_guru_pada')) {
                $table->text('dibaca_guru_pada')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('head_raport', function (Blueprint $table) {
            $columns = array_filter(
                ['bagian_revisi', 'catatan_revisi', 'revisi_pada', 'dibaca_admin_pada', 'dibaca_guru_pada'],
                fn ($col) => Schema::hasColumn('head_raport', $col)
            );
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};

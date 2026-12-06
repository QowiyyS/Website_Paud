<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::table('head_raport', function (Blueprint $table) { $table->text('karakter')->nullable(); $table->text('tumbuh_kembang')->nullable(); }); }
    public function down(): void { Schema::table('head_raport', function (Blueprint $table) { $table->dropColumn(['karakter', 'tumbuh_kembang']); }); }
};

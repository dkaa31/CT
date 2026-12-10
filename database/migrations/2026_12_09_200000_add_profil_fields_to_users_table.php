<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('prodi')->nullable()->after('semester');
            $table->unsignedTinyInteger('beban_sks')->default(20)->after('prodi');
            $table->date('tanggal_mulai_kuliah')->nullable()->after('beban_sks');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['prodi', 'beban_sks', 'tanggal_mulai_kuliah']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catatan_harian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('tanggal');
            $table->time('jam_tidur')->nullable();
            $table->time('jam_bangun')->nullable();
            $table->unsignedSmallInteger('durasi_tidur_menit')->nullable();
            $table->unsignedTinyInteger('fokus')->default(3);       // 1–5
            $table->unsignedTinyInteger('kelelahan')->default(1);   // 1–5
            $table->string('gangguan')->nullable();
            $table->text('catatan')->nullable();
            $table->string('status_harian')->default('SEIMBANG');   // SEIMBANG | ISTIRAHAT SEKARANG | RISIKO KELELAHAN | PERIKSA DATA
            $table->timestamps();

            // Satu catatan per user per hari
            $table->unique(['user_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_harian');
    }
};

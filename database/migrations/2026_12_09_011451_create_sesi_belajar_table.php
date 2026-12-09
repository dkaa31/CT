<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesi_belajar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama_sesi');
            $table->string('mata_kuliah')->nullable();
            $table->string('kode_mk')->nullable();
            $table->unsignedSmallInteger('durasi_menit')->default(0);
            $table->unsignedSmallInteger('target_menit')->default(120);
            $table->enum('status', ['berjalan', 'jeda', 'selesai'])->default('selesai');
            $table->enum('tipe', ['belajar', 'jeda'])->default('belajar');
            $table->text('catatan_cepat')->nullable();
            $table->time('mulai_jam')->nullable();
            $table->time('selesai_jam')->nullable();
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_belajar');
    }
};

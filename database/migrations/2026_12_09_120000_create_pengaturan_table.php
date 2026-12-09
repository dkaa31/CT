<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->boolean('notif_jeda')->default(true);      // pengingat jeda belajar
            $table->boolean('notif_catat')->default(true);     // pengingat catat harian 21:00
            $table->boolean('notif_email')->default(false);    // rangkuman mingguan via email
            $table->unsignedTinyInteger('target_belajar_jam')->default(4); // 3-6 jam
            $table->unsignedTinyInteger('target_tidur_jam')->default(7);   // 6-8 jam
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
    }
};

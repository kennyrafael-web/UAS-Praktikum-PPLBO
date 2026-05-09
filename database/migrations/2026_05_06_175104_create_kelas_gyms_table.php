<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas_gyms', function (Blueprint $table) {
            $table->id();
            $table->string('kelas_id')->unique();
            $table->string('nama_kelas');
            $table->string('jadwal');
            $table->foreignId('trainer_id')->constrained('trainers')->onDelete('cascade');
            $table->integer('kapasitas');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas_gyms');
    }
};
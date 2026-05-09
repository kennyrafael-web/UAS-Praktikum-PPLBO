<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('latihans', function (Blueprint $table) {
            $table->id();
            $table->string('latihan_id')->unique();
            $table->foreignId('member_id')->constrained('members')->onDelete('cascade');
            $table->string('nama_latihan');
            $table->string('kelompok_otot');
            $table->decimal('beban', 8, 2)->default(0);
            $table->integer('jumlah_set');
            $table->integer('jumlah_rep');
            $table->dateTime('tanggal_latihan');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('latihans');
    }
};
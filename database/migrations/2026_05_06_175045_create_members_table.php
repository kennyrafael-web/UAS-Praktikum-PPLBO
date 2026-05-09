<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('member_id')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('nama');
            $table->string('nomor_telepon');
            $table->text('alamat');
            $table->enum('jenis_membership', ['Basic', 'Premium', 'VIP'])->default('Basic');
            $table->enum('status', ['Aktif', 'Nonaktif', 'Beku'])->default('Aktif');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
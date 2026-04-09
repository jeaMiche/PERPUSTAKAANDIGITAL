<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id_user');
            $table->string('nama_lengkap');
            $table->string('username')->unique();
            $table->string('nis')->unique()->nullable();
            $table->string('kelas')->nullable();
            $table->text('alamat')->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'siswa']);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            // ID (ULID, Primary, Panjang standar 26 karakter untuk keunikan)
            $table->string('id', 100)->primary()->index(); 
            
            // Kolom lainnya sesuai permintaan dengan batasan panjang
            $table->string('name', 50);
            $table->string('email', 50)->unique();
            
            // PENTING: Password harus di-hash (panjang 255) untuk keamanan
            // Saya ubah panjangnya dari 50 ke 255
            $table->string('password', 255); 
            
            // ROLE dengan Nilai Default 'user'
            $table->string('role', 10)->default('user'); 

            // === PENAMBAHAN TIMESTAMPS ===
            $table->timestamps(); // Ini menambahkan kolom 'created_at' dan 'updated_at'
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
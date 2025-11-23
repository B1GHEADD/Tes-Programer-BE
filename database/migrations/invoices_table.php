<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            // ID INVOICE: Wajib UUID karena Model Anda pakai HasUuids
            $table->uuid('id')->primary(); 
            
            // 🔥🔥🔥 PERBAIKAN: Ubah foreignId() ke uuid() 🔥🔥🔥
            // Ini akan membuat user_id menjadi kolom UUID (string)
            $table->uuid('user_id'); 
            
            // Tambahkan foreign key constraint secara manual setelah mendefinisikan kolom
            // Asumsi tabel users.id Anda juga UUID.
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            // 🔥🔥🔥 END PERBAIKAN 🔥🔥🔥
            
            $table->decimal('total_amount', 12, 2);
            $table->string('payment_method');
            $table->string('status')->default('PENDING'); 
            
            $table->timestamps();
        });
    }
        public function down(): void
    {
        Schema::dropIfExists('invoices');
    }

};
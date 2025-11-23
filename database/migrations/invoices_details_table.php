<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            
            // Ganti menjadi UUID jika ID tiket Anda menggunakan UUID
            $table->uuid('ticket_id'); 
            $table->foreign('ticket_id')->references('id')->on('tickets')->onDelete('restrict');
            
            $table->unsignedInteger('quantity')->default(1); 
            $table->decimal('price_at_sale', 10, 2); // Harga tiket saat dibeli
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices_details');
    }
};
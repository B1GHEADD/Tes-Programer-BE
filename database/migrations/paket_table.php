<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('travels', function (Blueprint $table) {
            // PERBAIKAN: Gunakan uuid() agar sesuai dengan Model HasUuids
            $table->uuid('id')->primary(); 
            
            $table->string('destination');
            $table->date('departure_date');
            $table->time('departure_time');
            $table->integer('passenger_quota');
            $table->bigInteger('ticket_price'); // Gunakan bigInteger untuk harga besar
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('travels');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id('invoice_id');
            
            $table->foreignId('user_id')
                  ->constrained('users', 'id')
                  ->onUpdate('cascade')
                  ->onDelete('cascade'); 
            
            $table->foreignId('travel_id')
                  ->constrained('travels')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
            
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('invoices');
    }
};
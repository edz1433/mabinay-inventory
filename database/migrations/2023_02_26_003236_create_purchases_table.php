<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->increments('id');   
            $table->string('property_id');
            $table->string('categories_code'); 
            $table->string('properties_id'); 
            $table->string('office_id'); 
            $table->string('item_id');
            $table->string('item_number');
            $table->string('serial_number');
            $table->string('date_acquired');
            $table->string('item_cost');
            $table->string('property_no_generated'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};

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
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('invoice_number')->unique(); 
            $table->integer('item_slno');
              $table->integer('milestone_number');
             $table->string('product_code');
             $table->string('product_description');
             $table->string('sac_code');
            $table->integer('quantity');
            $table->string('uom');
            $table->decimal('product_price', 15, 2);
            $table->decimal('ext_value', 15, 2);
            $table->decimal('gst_rate', 5, 2);
            $table->decimal('gst_value', 15, 2);
             $table->decimal('net_value', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};

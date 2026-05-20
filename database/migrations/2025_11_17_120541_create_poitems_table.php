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
        Schema::create('po_items', function (Blueprint $table) {
            $table->id();
            $table->string('po_id');
            $table->string('product_code');
            $table->string('product_name');
            $table->string('product_description');
            $table->integer('sac_code');
            $table->integer('po_quantity');
            $table->string('unit');
            $table->integer('unit_price');
            $table->integer('ext_value');
            $table->integer('gst_rate');
            $table->integer('gst_value');
           
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('po_items');
    }
};

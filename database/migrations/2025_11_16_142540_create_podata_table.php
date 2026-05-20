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
        Schema::create('podatas', function (Blueprint $table) {
            $table->id();
            $table->string('po_id');
            $table->string('cust_order_no');
            $table->date('cust_order_dt');
            $table->date('projcompletion_dt');
            $table->unsignedBigInteger('customer_id');
            $table->string('customer_name');
            $table->string('email');
            $table->string('mobile');
            $table->string('country');
            $table->string('state');
            $table->string('city');
            $table->string('address_line1');
            $table->string('address_line2');
            $table->string('pin_code');
            $table->string('gstin');
            $table->decimal('ext_value', 15, 2);
            $table->decimal('gst_rate', 5, 2);
            $table->decimal('gst_value', 15, 2);
            $table->decimal('order_value', 15, 2);
            $table->decimal('advance_amount', 15, 2);
            $table->string('order_status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('podatas');
    }
};

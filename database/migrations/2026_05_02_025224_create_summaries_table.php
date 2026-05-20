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
        Schema::create('summaries', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
           $table->date('invoice_date');
            $table->string('customer_name');
            $table->decimal('billable_amount', 15, 2);
            $table->decimal('gst_rate', 15, 2);
            $table->decimal('gst_amount', 15, 2);
            $table->decimal('invoice_amount', 15, 2);
            $table->decimal('received_amount', 15, 2);
            $table->decimal('balance_amount', 15, 2);
            $table->decimal('expenses_amount', 15, 2);
            $table->decimal('profit_amount', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('summaries');
    }
};

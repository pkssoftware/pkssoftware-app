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
        Schema::create('invoices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('invoice_number')->unique(); 
            $table->dateTime('invoice_date');
            $table->string('reference_no');
            $table->dateTime('ref_date');
            $table->unsignedBigInteger('customer_id');
            $table->string('customer_name');
            $table->string('email');
            $table->string('phone');
            $table->string('country');
            $table->string('state');
            $table->string('city');
            $table->text('address_line1');
            $table->text('address_line2')->nullable();
            $table->string('pin_code');
            $table->string('pan')->nullable();
            $table->string('gstin')->nullable();
            $table->decimal('product_price', 15, 2);
            $table->decimal('ext_value', 15, 2);
            $table->decimal('gst_rate', 5, 2);
            $table->decimal('gst_value', 15, 2);
            $table->decimal('invoice_value', 15, 2);
             $table->decimal('roundoff', 15, 2);
            $table->decimal('total_advance', 15, 2);
            $table->decimal('net_value', 15, 2);
            $table->string('invoice_status');
             $table->string('release_status');
             $table->string('amountinwords')->nullable();
             $table->string('payment_status')->default('unpaid');
             $table->string('payment_method')->nullable();
             $table->dateTime('payment_date')->nullable();
             $table->decimal('payment_amount', 15, 2)->nullable();
             $table->string('payment_reference')->nullable();
              $table->text('notes')->nullable();
               $table->text('terms_conditions')->nullable();
                $table->string('created_by')->nullable();
                 $table->string('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};

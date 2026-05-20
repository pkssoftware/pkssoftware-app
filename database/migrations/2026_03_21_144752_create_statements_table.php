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
        Schema::create('statements', function (Blueprint $table) {
            $table->id();
            $table->string('customer_id');
            $table->integer('proposal_id')->unsigned();
            $table->date('proposal_date');
            $table->date('sow_date');
            $table->date('project_deployment_date');
            $table->date('project_completion_date');
            $table->integer('product_id')->unsigned();
            
            $table->integer('quantity');
            $table->string('unit');
            $table->decimal('project_cost', 8, 2);
            $table->decimal('gst_rate', 8, 2);
            $table->decimal('gst_value', 15, 2);
            $table->decimal('total_cost', 15, 2);
             $table->string('completion_time');     
            $table->string('payment_terms');
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statements');
    }
};

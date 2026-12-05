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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')
                ->constrained()
                ->restrictOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('phone_number');
            // Safaricom Transaction identifiers
             $table->string('merchant_request_id')->nullable();
             $table->string('checkout_request_id')->nullable() 
                ->unique();
            // Payment result
            $table->string ('mpesa_receipt_number')->nullable()->unique();
            $table->string('transaction_date')->nullable();
            $table->string('result_code')->nullable();
            $table->text('result_description')->nullable();
            // pending successful or failed
            $table->string('status')->default('pending');
            // preserve the callback from safaricom
            $table->json('callback_response')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

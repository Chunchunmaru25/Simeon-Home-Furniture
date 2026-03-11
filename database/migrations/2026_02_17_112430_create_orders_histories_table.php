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
        Schema::create('orders_histories', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->string('firstname');
            $table->string('lastname');
            $table->string('fullPhone');
            $table->string('email');
            $table->string('region');
            $table->string('city');
            $table->string('municipality');
            $table->string('barangay');
            $table->string('postal');
            $table->text('address');
            $table->text('OrderNotes')->nullable();
            $table->string('paymentMethod');
            $table->integer('subtotal');
            $table->integer('additionalCost');
            $table->integer('totalBill');
            $table->string('order_number');
            $table->string('cart_number');
            $table->enum('status', ['topay', 'toprocess', 'toship', 'toreceive', 'torate'])->default('topay');
            $table->enum('PaymentStatus', ['pending', 'authorized', 'paid', 'failed', 'voided', 'refunded', 'chargeback', 'abandoned', 'settled'])->default('pending');
            $table->string('updated_by')->nullable();
            $table->string('reason')->nullable();
            $table->string('orderStatus')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders_histories');
    }
};

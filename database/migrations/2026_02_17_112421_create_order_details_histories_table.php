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
        Schema::create('order_details_histories', function (Blueprint $table) {
            $table->id();

            $table->string('user_id')->nullable();
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');

            $table->string('product_id');
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
            $table->string('cart_number')->nullable();
            
            $table->string('order_number');
            // $table->foreign('order_number')->references('order_number')->on('orders')->onDelete('cascade');

            $table->integer('material_index')->nullable();
            $table->string('base_color')->nullable();
            $table->string('texture_path')->nullable();
            $table->decimal('metallic', 3, 2)->nullable();
            $table->decimal('roughness', 3, 2)->nullable();
            $table->integer('width')->nullable();
            $table->integer('height')->nullable();
            $table->integer('length')->nullable();
            $table->integer('quantity')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details_histories');
    }
};

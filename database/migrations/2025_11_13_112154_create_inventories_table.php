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
        Schema::create('inventories', function (Blueprint $table) {
        $table->id();
    
        $table->string('product_id');
        $table->foreign('product_id')
        ->references('product_id')
        ->on('products')
        ->onDelete('cascade');
        $table->integer('length');
        $table->integer('width');
        $table->integer('height');
        $table->integer('additionalPrice');
        $table->decimal('perInch', 10, 2)->nullable();
        $table->string('sku')->unique();
        $table->integer('quantity')->default(0);
        $table->decimal('price', 10, 2)->nullable();
        $table->enum('status', ['in-stock', 'out-of-stock', 'low-stock', 'inactive', 'archived', 'pre-order'])
          ->default('in-stock');

        $table->timestamps();
        $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};

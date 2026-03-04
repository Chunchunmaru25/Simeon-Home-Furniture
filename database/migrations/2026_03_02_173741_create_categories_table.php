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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('product_id')->nullable();
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
            $table->enum('type', [
                'H_K2',       // hero
                'S_2KP',      // shop
                'D_7XZ',      // showcase
                'W_4LK',      // weekly
                'Y_9QJ',      // why
                'I_3TR',      // interior
                'C_8MV',      // card
                'I_1NB',      // instagram
                'B_5GF',      // blog
            ])->default('')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

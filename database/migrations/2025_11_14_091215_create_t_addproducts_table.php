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
        Schema::create('t_addproducts', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->nullable();

            $table->string('color_name')->nullable();

            $table->string('color_hex')->nullable();

            $table->binary('color_image')->nullable();
            $table->string('color_image_name')->nullable();
            $table->string('color_image_path')->nullable();

            $table->string('materials')->nullable();
            
            $table->decimal('additional_price', 10, 2)->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_addproducts');
    }
};

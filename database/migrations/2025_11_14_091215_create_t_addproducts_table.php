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

            $table->unsignedBigInteger('colors_code')->nullable();
            $table->foreign('colors_code')->references('id')->on('products_colors')->onDelete('cascade');


            $table->unsignedBigInteger('materials_code')->nullable();
            $table->foreign('materials_code')->references('id')->on('products_materials')->onDelete('cascade');

            $table->unsignedBigInteger('slugs_code')->nullable();
            $table->foreign('slugs_code')->references('id')->on('products_slugs')->onDelete('cascade');

            $table->unsignedBigInteger('types_code')->nullable();
            $table->foreign('types_code')->references('id')->on('products_types')->onDelete('cascade');

            $table->unsignedBigInteger('rooms_code')->nullable();
            $table->foreign('rooms_code')->references('id')->on('products_rooms')->onDelete('cascade');
            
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

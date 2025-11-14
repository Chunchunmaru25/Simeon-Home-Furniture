<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

return new class extends Migration
{
            use SoftDeletes, HasFactory;
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pivots_rooms', function (Blueprint $table) {
            $table->id();

            // link to main product (string key)
            $table->string('product_id');
            $table->foreign('product_id')
                ->references('product_id')
                ->on('products')
                ->onDelete('cascade');

            // link to category table
            $table->unsignedBigInteger('rooms_code');
            $table->foreign('rooms_code')
                ->references('id')
                ->on('products_rooms')
                ->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('pivots_types', function (Blueprint $table) {
            $table->id();

            $table->string('product_id');
            $table->foreign('product_id')
                ->references('product_id')
                ->on('products')
                ->onDelete('cascade');

            $table->unsignedBigInteger('types_code');
            $table->foreign('types_code')
                ->references('id')
                ->on('products_types')
                ->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();
        });

        
        Schema::create('pivots_materials', function (Blueprint $table) {
            $table->id();

            $table->string('product_id');
            $table->foreign('product_id')
                ->references('product_id')
                ->on('products')
                ->onDelete('cascade');

            $table->unsignedBigInteger('materials_code');
            $table->foreign('materials_code')
                ->references('id')
                ->on('products_materials')
                ->onDelete('cascade');

            $table->decimal('additional_price', 10, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('pivots_colors', function (Blueprint $table) {
            $table->id();

            $table->string('product_id');
            $table->foreign('product_id')
                ->references('product_id')
                ->on('products')
                ->onDelete('cascade');

            $table->unsignedBigInteger('colors_code')->nullable();
            $table->foreign('colors_code')
                ->references('id')
                ->on('products_colors')
                ->onDelete('cascade');

            $table->decimal('additional_price', 10, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('pivots_slugs', function (Blueprint $table) {
            $table->id();

            $table->string('product_id');
            $table->foreign('product_id')
                ->references('product_id')
                ->on('products')
                ->onDelete('cascade');

            $table->unsignedBigInteger('slugs_code');
            $table->foreign('slugs_code')
                ->references('id')
                ->on('products_slugs')
                ->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pivots_rooms');
        Schema::dropIfExists('pivots_materials');
        Schema::dropIfExists('pivots_types');
        Schema::dropIfExists('pivots_colors');
        Schema::dropIfExists('pivots_slugs');
    }
};

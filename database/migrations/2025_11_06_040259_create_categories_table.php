<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

return new class extends Migration
{
        use SoftDeletes, HasFactory;
    public function up(): void
    {
        Schema::create('products_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('products_materials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('products_colors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('hex_code')->nullable();
            $table->binary('image')->nullable();
            $table->string('image_name')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('products_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('products_slugs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products_rooms');
        Schema::dropIfExists('products_materials');
        Schema::dropIfExists('products_colors');
        Schema::dropIfExists('products_types');
        Schema::dropIfExists('products_slugs');
    }
};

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
    $table->string('name'); // e.g. Living Room, Chairs
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->string('image')->nullable();
    $table->enum('status', ['active', 'inactive'])->default('active');
    $table->timestamps();
});

Schema::create('materials', function (Blueprint $table) {
    $table->id();
    $table->string('name'); // e.g. Oak, Metal, Fabric
    $table->timestamps();
});

Schema::create('colors', function (Blueprint $table) {
    $table->id();
    $table->string('name'); // e.g. Blue, Red, Green
    $table->string('hex_code')->nullable(); // optional color code like #0000FF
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

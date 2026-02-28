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
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->string('user_id')->nullable();
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');

            $table->string('product_id')->nullable();
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');

            $table->unsignedTinyInteger('rating')->nullable();

            $table->text('comment')->nullable();

            $table->string('updated_by')->nullable();
            $table->foreign('updated_by')->references('user_id')->on('users')->onDelete('cascade')->nullable();
            $table->boolean('is_edited')->default(false)->nullable();

            $table->text('admin_reply')->nullable();

            $table->integer('like')->nullable();
            $table->integer('dislike')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
};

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
        Schema::create('user_events', function (Blueprint $table) {
            $table->id();
            $table->string('user_id')->nullable();
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->string('guest_user_id')->nullable();
            $table->string('visit_id')->nullable();

            $table->string('product_id');
            $table->foreign('product_id')
                ->references('product_id')
                ->on('products')
                ->onDelete('cascade');

            $table->enum('action', [
                'ar_try_on',
                'filter',
                'add-to-favorite',
                'add-to-wishlist',
                'add-to-cart',
                'starred',
                'like',
                'dislike',
                'search',
                'recently-viewed-items',
                'theme-choice',
                'clicked',
                'click',
                'view',
                'share',
                'review',
                'purchase',
                'time-spent-on-page',
                'scroll-depth',
                'abandoned-cart',
                'session-duration',
                'number-of-sessions',
            ]);
            $table->string('category');

            $table->decimal('weight', 10, 2)->default(0);

            $table->boolean('migrated_from_guest')->default(false);

            $table->dateTime('expires_at')->nullable()->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_events');
    }
};

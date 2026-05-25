<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('country');
            $table->text('description');
            $table->string('category');                          // Beach, Mountain, City, etc.
            $table->unsignedInteger('budget_min')->default(0);
            $table->unsignedInteger('budget_max')->default(0);
            $table->char('budget_currency', 3)->default('$');
            $table->decimal('rating', 2, 1)->default(0);         // 0.0 - 5.0
            $table->string('best_season')->nullable();           // Spring, Summer, etc.
            $table->json('images')->nullable();                  // Array of image URLs
            $table->json('location')->nullable();                // {lat, lng, address}
            $table->timestamps();

            $table->index('category');
            $table->index('rating');
            $table->index('best_season');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};

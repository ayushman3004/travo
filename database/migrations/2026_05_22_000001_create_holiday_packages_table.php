<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('holiday_packages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('destination');
            $table->string('country');
            $table->string('duration');           // e.g. "5 Days / 4 Nights"
            $table->decimal('price', 10, 2);
            $table->string('category');            // Honeymoon, Adventure, Family, etc.
            $table->text('description');
            $table->json('inclusions')->nullable();  // ["Flights", "Hotels", "Meals"]
            $table->json('exclusions')->nullable();  // ["Visa", "Insurance"]
            $table->string('image')->nullable();
            $table->decimal('rating', 3, 1)->default(0);
            $table->boolean('featured')->default(false);
            $table->timestamps();

            $table->index('category');
            $table->index('featured');
            $table->index('price');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('holiday_packages');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug');
            $table->string('subtitle')->nullable();
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->string('image')->default('src/img/horse.png');
            $table->string('people_count')->nullable();
            $table->string('duration')->nullable();
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_promo')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('slug', 180)->unique();
            $table->string('name_fr', 180);
            $table->string('name_ar', 180);
            $table->text('description_fr')->nullable();
            $table->text('description_ar')->nullable();
            $table->decimal('price', 10, 2)->unsigned();
            $table->string('image')->nullable();
            $table->boolean('is_published')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_demo')->default(false);
            $table->timestamps();

            $table->index(['is_published', 'category_id']);
            $table->index(['is_published', 'is_featured']);
            $table->index('name_fr');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

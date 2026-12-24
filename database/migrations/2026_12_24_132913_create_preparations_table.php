<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Preparations made by the pharmacy (mycosis, eczema, ...), each with its own page.
     */
    public function up(): void
    {
        Schema::create('preparations', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 160)->unique();
            $table->string('title_fr', 160);
            $table->string('title_ar', 160);
            $table->string('summary_fr', 300);
            $table->string('summary_ar', 300);
            $table->text('body_fr');
            $table->text('body_ar');
            $table->string('icon', 40)->default('leaf');
            $table->string('image')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preparations');
    }
};

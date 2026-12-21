<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * A single-row table: the application always reads and writes the row with id = 1.
     */
    public function up(): void
    {
        Schema::create('pharmacy_settings', function (Blueprint $table) {
            $table->id();
            $table->string('pharmacy_name', 120)->default('Pharmacie Afra');
            $table->string('announcement_fr', 255)->nullable();
            $table->string('announcement_ar', 255)->nullable();
            $table->string('address_fr', 255)->nullable();
            $table->string('address_ar', 255)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('whatsapp_number', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->text('opening_hours_fr')->nullable();
            $table->text('opening_hours_ar')->nullable();
            $table->text('garde_information_fr')->nullable();
            $table->text('garde_information_ar')->nullable();
            $table->string('google_maps_url', 500)->nullable();
            $table->string('logo')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('facebook_url', 255)->nullable();
            $table->string('instagram_url', 255)->nullable();
            $table->string('tiktok_url', 255)->nullable();
            $table->string('youtube_url', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pharmacy_settings');
    }
};

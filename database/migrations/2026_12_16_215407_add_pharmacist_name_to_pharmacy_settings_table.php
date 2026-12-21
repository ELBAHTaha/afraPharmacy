<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Name of the titular pharmacist, shown in the "À propos" section (the Arabic spelling falls back to French).
     */
    public function up(): void
    {
        Schema::table('pharmacy_settings', function (Blueprint $table) {
            $table->string('pharmacist_name_fr', 120)->nullable()->after('pharmacy_name');
            $table->string('pharmacist_name_ar', 120)->nullable()->after('pharmacist_name_fr');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pharmacy_settings', function (Blueprint $table) {
            $table->dropColumn(['pharmacist_name_fr', 'pharmacist_name_ar']);
        });
    }
};

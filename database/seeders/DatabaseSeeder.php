<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Base data required by the website, and the pharmacy's first catalogue.
     * Safe to run in production and to re-run: existing rows are never overwritten.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            PharmacySettingSeeder::class,
            FaqSeeder::class,
            HealthTipSeeder::class,
            PreparationSeeder::class,
            ProductSeeder::class,
        ]);
    }
}

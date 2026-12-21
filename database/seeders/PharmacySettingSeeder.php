<?php

namespace Database\Seeders;

use App\Models\PharmacySetting;
use Illuminate\Database\Seeder;

/**
 * Creates the (single) settings row with the details confirmed by the pharmacy (its business card,
 * its poster and its Google Maps location). Hours and garde information are left empty until the
 * pharmacy enters them in /admin → Paramètres. An existing row is never overwritten.
 */
class PharmacySettingSeeder extends Seeder
{
    public function run(): void
    {
        PharmacySetting::query()->firstOrCreate(['id' => 1], [
            'pharmacy_name' => 'Pharmacie Afra',
            'pharmacist_name_fr' => 'Nasrin Arigui',
            'phone' => '05 36 35 08 08',
            'whatsapp_number' => '06 05 09 34 74',
            'address_fr' => 'Rue Moulay Rachid, Jaadar, Afra, Zeghanghane – Nador',
            'address_ar' => 'شارع مولاي رشيد، جعدر، افرا، زغنغن – الناضور',
            'google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=35.1520248,-2.98004',
        ]);
    }
}

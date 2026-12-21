<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

/**
 * The four catalogue categories requested by the pharmacy.
 * Safe to run several times: existing categories (matched by slug) are not overwritten.
 */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'slug' => 'soins-de-la-peau',
                'name_fr' => 'Soins de la peau / Dermocosmétique',
                'name_ar' => 'العناية بالبشرة / مستحضرات التجميل الجلدية',
                'description_fr' => 'Hydratation, nettoyage, protection solaire et soins dermocosmétiques pour le visage et le corps.',
                'description_ar' => 'الترطيب والتنظيف والحماية من الشمس ومستحضرات العناية الجلدية للوجه والجسم.',
                'icon' => 'sparkles',
            ],
            [
                'slug' => 'bebe-enfants',
                'name_fr' => 'Bébé / Enfants',
                'name_ar' => 'الرضع / الأطفال',
                'description_fr' => 'Toilette, soins du change, alimentation et accessoires pour bébé et enfant.',
                'description_ar' => 'منتجات النظافة والعناية والتغذية ومستلزمات الرضع والأطفال.',
                'icon' => 'baby',
            ],
            [
                'slug' => 'complements-alimentaires',
                'name_fr' => 'Compléments alimentaires',
                'name_ar' => 'المكملات الغذائية',
                'description_fr' => 'Vitamines, minéraux et compléments pour accompagner votre bien-être, sur conseil de votre pharmacien.',
                'description_ar' => 'فيتامينات ومعادن ومكملات لدعم عافيتكم، بنصيحة من صيدليكم.',
                'icon' => 'pill',
            ],
            [
                'slug' => 'dispositifs-medicaux',
                'name_fr' => 'Petits dispositifs médicaux',
                'name_ar' => 'الأجهزة الطبية الصغيرة',
                'description_fr' => 'Thermomètres, tensiomètres, pansements et petit matériel de soin pour la maison.',
                'description_ar' => 'موازين الحرارة وأجهزة قياس الضغط والضمادات ومستلزمات العلاج المنزلية.',
                'icon' => 'stethoscope',
            ],
        ];

        foreach ($categories as $position => $category) {
            Category::query()->firstOrCreate(
                ['slug' => $category['slug']],
                [...$category, 'is_active' => true, 'sort_order' => $position + 1],
            );
        }
    }
}

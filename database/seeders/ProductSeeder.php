<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * The pharmacy's first catalogue: products photographed on its own shelves (WhatsApp photos sent
 * by the pharmacy, December 2026). Photos are cropped from those pictures and stored in
 * database/seeders/images/products.
 *
 * No price is set: the website shows « Prix sur demande » until the pharmacist enters prices in
 * /admin → Produits. Prescription medicines and infant formula are deliberately left out.
 *
 * Safe to re-run: a product that already exists (same French name) is left untouched, so prices,
 * photos and visibility changed in the admin are never overwritten.
 */
class ProductSeeder extends Seeder
{
    protected const string IMAGE_SOURCE_DIRECTORY = __DIR__.'/images/products';

    public function run(): void
    {
        $this->call(CategorySeeder::class);

        $categories = Category::query()->pluck('id', 'slug');

        foreach ($this->products() as $product) {
            if (Product::query()->where('name_fr', $product['name_fr'])->exists()) {
                continue;
            }

            Product::query()->create([
                'category_id' => $categories[$product['category']],
                'name_fr' => $product['name_fr'],
                'name_ar' => $product['name_ar'],
                'description_fr' => $product['description_fr'],
                'description_ar' => $product['description_ar'],
                'price' => null,
                'image' => $this->storeImage($product['image']),
                'is_published' => true,
                'is_featured' => $product['featured'] ?? false,
            ]);
        }
    }

    /**
     * Copy a bundled photo to the public disk, where photos uploaded in the admin also live.
     */
    protected function storeImage(string $fileName): string
    {
        $path = "products/{$fileName}";

        if (! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put(
                $path,
                (string) file_get_contents(self::IMAGE_SOURCE_DIRECTORY."/{$fileName}"),
                ['visibility' => 'public'],
            );
        }

        return $path;
    }

    /**
     * @return list<array{category: string, name_fr: string, name_ar: string, description_fr: string, description_ar: string, image: string, featured?: bool}>
     */
    protected function products(): array
    {
        return [
            // Soins de la peau / Dermocosmétique
            [
                'category' => 'soins-de-la-peau',
                'name_fr' => 'CeraVe Crème Lavante Hydratante 473 ml',
                'name_ar' => 'سيرافي كريم غسول مرطب 473 مل',
                'description_fr' => 'Nettoyant hydratant pour le visage et le corps, pour peaux normales à sèches. Flacon pompe de 473 ml.',
                'description_ar' => 'غسول مرطب للوجه والجسم، للبشرة العادية إلى الجافة. عبوة بمضخة سعة 473 مل.',
                'image' => 'cerave-creme-lavante-hydratante.webp',
                'featured' => true,
            ],
            [
                'category' => 'soins-de-la-peau',
                'name_fr' => 'CeraVe Lait Hydratant 473 ml',
                'name_ar' => 'سيرافي حليب مرطب 473 مل',
                'description_fr' => 'Lait hydratant pour le visage et le corps, pour peaux sèches à très sèches. Flacon pompe de 473 ml.',
                'description_ar' => 'حليب مرطب للوجه والجسم، للبشرة الجافة إلى الجافة جدًا. عبوة بمضخة سعة 473 مل.',
                'image' => 'cerave-lait-hydratant.webp',
            ],
            [
                'category' => 'soins-de-la-peau',
                'name_fr' => 'La Roche-Posay Effaclar Gel Moussant Purifiant 400 ml',
                'name_ar' => 'لاروش بوزاي إيفاكلار جل رغوي منقٍّ 400 مل',
                'description_fr' => 'Gel nettoyant purifiant pour peaux grasses et sensibles. Flacon pompe de 400 ml.',
                'description_ar' => 'جل منظف ومنقٍّ للبشرة الدهنية والحساسة. عبوة بمضخة سعة 400 مل.',
                'image' => 'effaclar-gel-moussant.webp',
            ],
            [
                'category' => 'soins-de-la-peau',
                'name_fr' => 'La Roche-Posay Lipikar Lait 400 ml',
                'name_ar' => 'لاروش بوزاي ليبيكار حليب للجسم 400 مل',
                'description_fr' => 'Lait relipidant pour le corps, anti-dessèchement. Pour les nourrissons, les enfants et les adultes. Flacon pompe de 400 ml.',
                'description_ar' => 'حليب للجسم يعيد الدهون الطبيعية للبشرة ويحميها من الجفاف. للرضع والأطفال والبالغين. عبوة بمضخة سعة 400 مل.',
                'image' => 'lipikar-lait.webp',
            ],
            [
                'category' => 'soins-de-la-peau',
                'name_fr' => 'Cetaphil Nettoyant Doux 200 ml',
                'name_ar' => 'سيتافيل غسول لطيف 200 مل',
                'description_fr' => 'Nettoyant non irritant pour peaux sensibles, normales à sèches. Flacon de 200 ml.',
                'description_ar' => 'غسول لطيف غير مهيِّج للبشرة الحساسة، العادية إلى الجافة. عبوة سعة 200 مل.',
                'image' => 'cetaphil-nettoyant.webp',
            ],
            [
                'category' => 'soins-de-la-peau',
                'name_fr' => 'La Roche-Posay Anthelios UVMune 400 Crème Hydratante SPF 50+',
                'name_ar' => 'لاروش بوزاي أنثيليوس UVMune 400 كريم مرطب SPF 50+',
                'description_fr' => 'Protection solaire très haute protection SPF 50+ pour le visage, en crème hydratante.',
                'description_ar' => 'واقي شمسي بحماية عالية جدًا SPF 50+ للوجه، على شكل كريم مرطب.',
                'image' => 'anthelios-uvmune-400.webp',
            ],
            [
                'category' => 'soins-de-la-peau',
                'name_fr' => 'Vichy Capital Soleil SPF 50+ (coffret)',
                'name_ar' => 'فيشي كابيتال سولاي SPF 50+ (علبة هدية)',
                'description_fr' => 'Protection solaire SPF 50+ de Vichy, en coffret avec un après-soleil de 100 ml offert, dans la limite des stocks.',
                'description_ar' => 'واقي شمسي SPF 50+ من فيشي، في علبة مع مستحضر ما بعد الشمس 100 مل مجانًا، في حدود المخزون المتوفر.',
                'image' => 'vichy-capital-soleil.webp',
            ],
            [
                'category' => 'soins-de-la-peau',
                'name_fr' => 'Marina Crème Solaire Sensitive SPF 60+ 230 ml',
                'name_ar' => 'مارينا كريم واقٍ من الشمس للبشرة الحساسة SPF 60+ 230 مل',
                'description_fr' => 'Crème solaire très haute protection SPF 60+, pour peaux sensibles. Flacon de 230 ml.',
                'description_ar' => 'كريم واقٍ من الشمس بحماية عالية جدًا SPF 60+، للبشرة الحساسة. عبوة سعة 230 مل.',
                'image' => 'marina-spf60.webp',
            ],
            [
                'category' => 'soins-de-la-peau',
                'name_fr' => 'Avène Cicalfate+ Crème Réparatrice Protectrice',
                'name_ar' => 'أفين سيكالفات+ كريم مرمم وواقٍ',
                'description_fr' => 'Crème réparatrice protectrice pour les peaux irritées. Demandez conseil à votre pharmacien.',
                'description_ar' => 'كريم مرمم وواقٍ للبشرة المتهيجة. استشيروا صيدليكم.',
                'image' => 'cicalfate-creme.webp',
            ],

            // Bébé / Enfants
            [
                'category' => 'bebe-enfants',
                'name_fr' => 'Philips Avent Biberon Anti-colic',
                'name_ar' => 'فيليبس أفينت رضّاعة مضادة للمغص',
                'description_fr' => 'Biberon anti-colique Philips Avent, conçu pour limiter l’air avalé par bébé pendant la tétée.',
                'description_ar' => 'رضّاعة فيليبس أفينت المضادة للمغص، مصممة للحد من الهواء الذي يبتلعه الرضيع أثناء الرضاعة.',
                'image' => 'avent-anti-colic.webp',
                'featured' => true,
            ],
            [
                'category' => 'bebe-enfants',
                'name_fr' => 'Notre Bébé Biberon',
                'name_ar' => 'رضّاعة نوتر بيبي',
                'description_fr' => 'Biberon avec système d’aération (« Air system »). Plusieurs modèles et coloris disponibles en pharmacie.',
                'description_ar' => 'رضّاعة بنظام تهوية (« Air system »). عدة موديلات وألوان متوفرة في الصيدلية.',
                'image' => 'notre-bebe-biberon.webp',
            ],
            [
                'category' => 'bebe-enfants',
                'name_fr' => 'Mamivac Easy Tire-lait Manuel',
                'name_ar' => 'ماميفاك إيزي شفاط حليب يدوي',
                'description_fr' => 'Tire-lait manuel Mamivac Easy, fabriqué en Allemagne.',
                'description_ar' => 'شفاط حليب الأم اليدوي ماميفاك إيزي، صُنع في ألمانيا.',
                'image' => 'mamivac-easy.webp',
            ],
            [
                'category' => 'bebe-enfants',
                'name_fr' => 'Piox Lotion Répulsive Anti-poux',
                'name_ar' => 'بيوكس لوسيون طاردة للقمل',
                'description_fr' => 'Lotion répulsive en spray, à appliquer sur les cheveux pour aider à prévenir les poux, notamment chez l’enfant.',
                'description_ar' => 'لوسيون طاردة على شكل بخاخ، توضع على الشعر للمساعدة على الوقاية من القمل، خاصة عند الأطفال.',
                'image' => 'piox-lotion.webp',
            ],
            [
                'category' => 'bebe-enfants',
                'name_fr' => 'Piox Shampooing Répulsif Anti-poux',
                'name_ar' => 'بيوكس شامبو طارد للقمل',
                'description_fr' => 'Shampooing répulsif pour aider à prévenir les poux, notamment chez l’enfant.',
                'description_ar' => 'شامبو طارد للمساعدة على الوقاية من القمل، خاصة عند الأطفال.',
                'image' => 'piox-shampooing.webp',
            ],
            [
                'category' => 'bebe-enfants',
                'name_fr' => 'Santé Bio Talc Doux',
                'name_ar' => 'سانتي بيو بودرة التلك الناعمة',
                'description_fr' => 'Talc doux pour bébé et enfant.',
                'description_ar' => 'بودرة تلك ناعمة للرضع والأطفال.',
                'image' => 'talc-doux.webp',
            ],

            // Compléments alimentaires
            [
                'category' => 'complements-alimentaires',
                'name_fr' => 'Fixafer Fer, Vitamine C & Spiruline',
                'name_ar' => 'فيكسافير حديد وفيتامين C وسبيرولينا',
                'description_fr' => 'Complément alimentaire enrichi en fer, vitamine C et spiruline, à base d’actifs végétaux et d’oligoéléments. Boîte de 30 gélules, 1 par jour. Demandez conseil à votre pharmacien.',
                'description_ar' => 'مكمل غذائي غني بالحديد وفيتامين C والسبيرولينا، بمكونات نباتية وعناصر معدنية. علبة من 30 كبسولة، كبسولة واحدة يوميًا. استشيروا صيدليكم.',
                'image' => 'fixafer.webp',
                'featured' => true,
            ],
            [
                'category' => 'complements-alimentaires',
                'name_fr' => 'Indoka Pack Beauté Collagène Marin + Max Biotine',
                'name_ar' => 'إندوكا باك الجمال كولاجين بحري + ماكس بيوتين',
                'description_fr' => 'Coffret de deux compléments alimentaires : Skinfort collagène marin avec vitamine C, et Max Biotine (cheveux, peau, ongles). Demandez conseil à votre pharmacien.',
                'description_ar' => 'علبة تضم مكملين غذائيين: سكين فورت كولاجين بحري مع فيتامين C، وماكس بيوتين (الشعر والبشرة والأظافر). استشيروا صيدليكم.',
                'image' => 'indoka-pack-beaute.webp',
            ],
            [
                'category' => 'complements-alimentaires',
                'name_fr' => 'Midal E Vitamine E Pure',
                'name_ar' => 'ميدال E فيتامين E خالص',
                'description_fr' => 'Vitamine E pure (acétate de DL-alpha-tocophérol). Boîte de 30 capsules, voie orale. Demandez conseil à votre pharmacien.',
                'description_ar' => 'فيتامين E خالص (أسيتات DL-ألفا توكوفيرول). علبة من 30 كبسولة، عن طريق الفم. استشيروا صيدليكم.',
                'image' => 'midal-e.webp',
            ],
            [
                'category' => 'complements-alimentaires',
                'name_fr' => 'Magnésium Glycinate + Vitamine B6',
                'name_ar' => 'مغنيسيوم غليسينات + فيتامين B6',
                'description_fr' => 'Complément alimentaire de magnésium sous forme glycinate, associé à la vitamine B6. Demandez conseil à votre pharmacien.',
                'description_ar' => 'مكمل غذائي من المغنيسيوم على شكل غليسينات، مع فيتامين B6. استشيروا صيدليكم.',
                'image' => 'magnesium-glycinate-b6.webp',
            ],
            [
                'category' => 'complements-alimentaires',
                'name_fr' => 'Biomega 3 Oméga 3',
                'name_ar' => 'بيوميغا 3 أوميغا 3',
                'description_fr' => 'Complément alimentaire riche en acides gras oméga 3. Demandez conseil à votre pharmacien.',
                'description_ar' => 'مكمل غذائي غني بالأحماض الدهنية أوميغا 3. استشيروا صيدليكم.',
                'image' => 'biomega-3.webp',
            ],
            [
                'category' => 'complements-alimentaires',
                'name_fr' => 'NutriMax Spiruline Bio 240 comprimés',
                'name_ar' => 'نوتريماكس سبيرولينا عضوية 240 قرصًا',
                'description_fr' => 'Spiruline issue de l’agriculture biologique. Flacon de 240 comprimés. Demandez conseil à votre pharmacien.',
                'description_ar' => 'سبيرولينا من الزراعة العضوية. عبوة من 240 قرصًا. استشيروا صيدليكم.',
                'image' => 'nutrimax-spiruline.webp',
            ],
            [
                'category' => 'complements-alimentaires',
                'name_fr' => 'Extralevure 375 comprimés',
                'name_ar' => 'إكسترا ليفور 375 قرصًا',
                'description_fr' => 'Levure en comprimés, 100 % pure sans excipient. Flacon de 375 comprimés. Demandez conseil à votre pharmacien.',
                'description_ar' => 'خميرة على شكل أقراص، نقية 100٪ بدون سواغ. عبوة من 375 قرصًا. استشيروا صيدليكم.',
                'image' => 'extralevure.webp',
            ],

            // Petits dispositifs médicaux
            [
                'category' => 'dispositifs-medicaux',
                'name_fr' => 'Beurer BM 26 Tensiomètre Bras',
                'name_ar' => 'بويرر BM 26 جهاز قياس ضغط الدم من الذراع',
                'description_fr' => 'Tensiomètre automatique au bras, avec indicateur de risque et détection du rythme cardiaque irrégulier.',
                'description_ar' => 'جهاز أوتوماتيكي لقياس ضغط الدم من الذراع، مع مؤشر للمخاطر وكشف عدم انتظام ضربات القلب.',
                'image' => 'beurer-bm-26.webp',
                'featured' => true,
            ],
            [
                'category' => 'dispositifs-medicaux',
                'name_fr' => 'On Call Extra Lecteur de Glycémie',
                'name_ar' => 'أون كول إكسترا جهاز قياس السكر في الدم',
                'description_fr' => 'Système de surveillance de la glycémie, sans codage. Bandelettes On Call Extra disponibles en pharmacie.',
                'description_ar' => 'جهاز لمراقبة نسبة السكر في الدم، بدون ترميز. أشرطة أون كول إكسترا متوفرة في الصيدلية.',
                'image' => 'on-call-extra.webp',
            ],
            [
                'category' => 'dispositifs-medicaux',
                'name_fr' => 'Contour Plus Lecteur de Glycémie',
                'name_ar' => 'كونتور بلس جهاز قياس السكر في الدم',
                'description_fr' => 'Lecteur de glycémie Contour Plus (Ascensia Diabetes Care). Bandelettes Contour Plus disponibles en pharmacie.',
                'description_ar' => 'جهاز قياس السكر في الدم كونتور بلس (Ascensia Diabetes Care). أشرطة كونتور بلس متوفرة في الصيدلية.',
                'image' => 'contour-plus.webp',
            ],
            [
                'category' => 'dispositifs-medicaux',
                'name_fr' => 'Medisign MM1100 Lecteur de Glycémie',
                'name_ar' => 'ميديساين MM1100 جهاز قياس السكر في الدم',
                'description_fr' => 'Système de surveillance de la glycémie : petit échantillon de 0,5 µl, résultat en 5 secondes, aucun codage nécessaire, éjecteur de bandelette.',
                'description_ar' => 'جهاز لمراقبة السكر في الدم: عينة صغيرة 0,5 ميكرولتر، النتيجة خلال 5 ثوانٍ، بدون ترميز، مع زر لإخراج الشريط.',
                'image' => 'medisign-mm1100.webp',
            ],
            [
                'category' => 'dispositifs-medicaux',
                'name_fr' => 'Sinocare Safe AQ Voice Lecteur de Glycémie',
                'name_ar' => 'سينوكير سيف AQ فويس جهاز قياس السكر في الدم',
                'description_fr' => 'Lecteur de glycémie à annonce vocale, sans codage, avec 25 bandelettes incluses.',
                'description_ar' => 'جهاز قياس السكر في الدم مع إعلان صوتي للنتيجة، بدون ترميز، مع 25 شريطًا.',
                'image' => 'sinocare-safe-aq-voice.webp',
            ],
            [
                'category' => 'dispositifs-medicaux',
                'name_fr' => 'Rightest GM300 Lecteur de Glycémie',
                'name_ar' => 'رايتست GM300 جهاز قياس السكر في الدم',
                'description_fr' => 'Système de lecture de la glycémie Bionime Rightest GM300, édition limitée avec 25 bandelettes GS300.',
                'description_ar' => 'جهاز قياس السكر في الدم بيونايم رايتست GM300، إصدار محدود مع 25 شريطًا GS300.',
                'image' => 'rightest-gm300.webp',
            ],
        ];
    }
}

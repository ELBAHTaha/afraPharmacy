<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * The pharmacy's catalogue, from the product photos it sent on 23 December 2026. The photos are
 * trimmed and stored in database/seeders/images/products.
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
                'name_fr' => 'La Roche-Posay Effaclar Gel Moussant Purifiant 200 ml',
                'name_ar' => 'لاروش بوزاي إيفاكلار جل رغوي منقٍّ 200 مل',
                'description_fr' => 'Gel nettoyant purifiant pour peaux grasses à tendance acnéique. Tube de 200 ml.',
                'description_ar' => 'جل منظف ومنقٍّ للبشرة الدهنية المعرضة لحب الشباب. أنبوب سعة 200 مل.',
                'image' => 'effaclar-gel-moussant-200.webp',
            ],
            [
                'category' => 'soins-de-la-peau',
                'name_fr' => 'Vichy Capital Soleil Crème Onctueuse SPF 50+ 50 ml',
                'name_ar' => 'فيشي كابيتال سولاي كريم غني SPF 50+ 50 مل',
                'description_fr' => 'Crème solaire protectrice très haute protection SPF 50+ pour le visage, pour peaux normales à sèches. Tube de 50 ml.',
                'description_ar' => 'كريم واقٍ من الشمس بحماية عالية جدًا SPF 50+ للوجه، للبشرة العادية إلى الجافة. أنبوب سعة 50 مل.',
                'image' => 'vichy-capital-soleil-creme-onctueuse.webp',
            ],
            [
                'category' => 'soins-de-la-peau',
                'name_fr' => 'Vichy Dercos Energy+ Shampooing Stimulant 200 ml',
                'name_ar' => 'فيشي ديركوس إنرجي+ شامبو منشّط 200 مل',
                'description_fr' => 'Shampooing stimulant à l’Aminexil et au niacinamide, en complément des traitements anti-chute. Cuir chevelu sensible. Flacon de 200 ml.',
                'description_ar' => 'شامبو منشّط بالأمينكسيل والنياسيناميد، مكمّل لعلاجات تساقط الشعر. لفروة الرأس الحساسة. عبوة سعة 200 مل.',
                'image' => 'dercos-energy-shampooing.webp',
            ],
            [
                'category' => 'soins-de-la-peau',
                'name_fr' => 'Vichy Dercos Shampooing Anti-pelliculaire DS 200 ml',
                'name_ar' => 'فيشي ديركوس شامبو مضاد للقشرة DS 200 مل',
                'description_fr' => 'Shampooing traitant contre les pellicules et les démangeaisons, pour cheveux normaux à gras. Flacon de 200 ml.',
                'description_ar' => 'شامبو ضد القشرة والحكة، للشعر العادي إلى الدهني. عبوة سعة 200 مل.',
                'image' => 'dercos-anti-pelliculaire-ds.webp',
            ],
            [
                'category' => 'soins-de-la-peau',
                'name_fr' => 'Bio-Oil Huile de Soin Naturelle 200 ml',
                'name_ar' => 'بيو أويل زيت العناية بالبشرة الطبيعي 200 مل',
                'description_fr' => 'Huile de soin spécialisée pour l’apparence des cicatrices et des vergetures. Flacon de 200 ml.',
                'description_ar' => 'زيت للعناية بالبشرة مخصص لتحسين مظهر الندبات وعلامات التمدد. عبوة سعة 200 مل.',
                'image' => 'bio-oil-huile-naturelle.webp',
                'featured' => true,
            ],
            [
                'category' => 'soins-de-la-peau',
                'name_fr' => 'Racine-Vita Crème Éclat Vitamine C 50 ml',
                'name_ar' => 'راسين فيتا كريم الإشراقة بفيتامين C 50 مل',
                'description_fr' => 'Crème éclat à la vitamine C, à l’acide hyaluronique, à la poudre de perle et à la vitamine E. Pour tous types de peaux. Tube de 50 ml.',
                'description_ar' => 'كريم لإشراقة البشرة بفيتامين C وحمض الهيالورونيك ومسحوق اللؤلؤ وفيتامين E. لجميع أنواع البشرة. أنبوب سعة 50 مل.',
                'image' => 'racine-vita-creme-eclat.webp',
            ],
            [
                'category' => 'soins-de-la-peau',
                'name_fr' => 'Racine-Vita Pack Éclat',
                'name_ar' => 'راسين فيتا باك الإشراقة',
                'description_fr' => 'Coffret comprenant une crème éclat à la vitamine C, un sérum éclat C 20 % et une lotion tonique à la vitamine B5 et au niacinamide.',
                'description_ar' => 'علبة تضم كريم الإشراقة بفيتامين C وسيروم C بتركيز 20٪ ولوسيون تونيك بفيتامين B5 والنياسيناميد.',
                'image' => 'racine-vita-pack-eclat.webp',
            ],
            [
                'category' => 'soins-de-la-peau',
                'name_fr' => 'Racine-Vita Pack Crème Intensive',
                'name_ar' => 'راسين فيتا باك الكريم المكثف',
                'description_fr' => 'Coffret crème intensive à l’acide hyaluronique, riche en argan et jojoba, avec une crème hydratante mains à la glycérine.',
                'description_ar' => 'علبة تضم كريمًا مكثفًا بحمض الهيالورونيك، غنيًا بالأرغان والجوجوبا، مع كريم مرطب لليدين بالغليسيرين.',
                'image' => 'racine-vita-pack-creme-intensive.webp',
            ],
            [
                'category' => 'soins-de-la-peau',
                'name_fr' => 'Vitis Gingival Coffret Gencives Délicates',
                'name_ar' => 'فيتيس جينجيفال علبة العناية باللثة الحساسة',
                'description_fr' => 'Coffret de soin bucco-dentaire pour gencives délicates : bain de bouche, dentifrice et brosse à dents.',
                'description_ar' => 'علبة للعناية بالفم واللثة الحساسة: غسول للفم ومعجون وفرشاة أسنان.',
                'image' => 'vitis-gingival-coffret.webp',
            ],

            // Bébé / Enfants
            [
                'category' => 'bebe-enfants',
                'name_fr' => 'Mustela Lait de Toilette Sans Rinçage 500 ml',
                'name_ar' => 'موستيلا حليب التنظيف بدون شطف 500 مل',
                'description_fr' => 'Lait nettoyant sans rinçage à l’avocat issu de culture bio, pour la peau normale de bébé, dès la naissance. Flacon pompe de 500 ml.',
                'description_ar' => 'حليب منظف بدون شطف بالأفوكادو من الزراعة العضوية، لبشرة الرضيع العادية منذ الولادة. عبوة بمضخة سعة 500 مل.',
                'image' => 'mustela-lait-de-toilette-500.webp',
                'featured' => true,
            ],
            [
                'category' => 'bebe-enfants',
                'name_fr' => 'Mustela Lait de Toilette Sans Rinçage 200 ml',
                'name_ar' => 'موستيلا حليب التنظيف بدون شطف 200 مل',
                'description_fr' => 'Lait nettoyant sans rinçage à l’avocat issu de culture bio, pour la peau normale de bébé, dès la naissance. Flacon de 200 ml.',
                'description_ar' => 'حليب منظف بدون شطف بالأفوكادو من الزراعة العضوية، لبشرة الرضيع العادية منذ الولادة. عبوة سعة 200 مل.',
                'image' => 'mustela-lait-de-toilette-200.webp',
            ],
            [
                'category' => 'bebe-enfants',
                'name_fr' => 'Philips Avent Biberon Natural Response 260 ml',
                'name_ar' => 'فيليبس أفينت رضّاعة ناتشورال ريسبونس 260 مل',
                'description_fr' => 'Biberon à tétine Natural Response, qui suit le rythme de succion de bébé. À partir de 1 mois. Contenance 260 ml.',
                'description_ar' => 'رضّاعة بحلمة ناتشورال ريسبونس تتبع إيقاع رضاعة الطفل. ابتداءً من شهر واحد. سعة 260 مل.',
                'image' => 'avent-natural-response-260.webp',
            ],
            [
                'category' => 'bebe-enfants',
                'name_fr' => 'Racine-Vita Traitement et Shampooing Anti-poux',
                'name_ar' => 'راسين فيتا علاج وشامبو مضاد للقمل',
                'description_fr' => 'Traitement intensif et shampooing anti-poux aux 8 huiles essentielles et vinaigre de quassia, avec peigne. Demandez conseil à votre pharmacien.',
                'description_ar' => 'علاج مكثف وشامبو مضاد للقمل بـ8 زيوت أساسية وخل الكواسيا، مع مشط. استشيروا صيدليكم.',
                'image' => 'racine-vita-anti-poux.webp',
            ],

            // Compléments alimentaires
            [
                'category' => 'complements-alimentaires',
                'name_fr' => 'Doppelherz Aktiv-Oméga-3 Marin 60 capsules',
                'name_ar' => 'دوبل هيرتز أكتيف أوميغا 3 البحري 60 كبسولة',
                'description_fr' => 'Complément alimentaire : 180 mg d’EPA, 120 mg de DHA et 12 mg de vitamine E par capsule. Boîte de 60 capsules. Demandez conseil à votre pharmacien.',
                'description_ar' => 'مكمل غذائي: 180 ملغ من EPA و120 ملغ من DHA و12 ملغ من فيتامين E في الكبسولة. علبة من 60 كبسولة. استشيروا صيدليكم.',
                'image' => 'doppelherz-omega-3-marin.webp',
                'featured' => true,
            ],
            [
                'category' => 'complements-alimentaires',
                'name_fr' => 'Doppelherz Zinc + Histidine + Vitamine C 30 comprimés',
                'name_ar' => 'دوبل هيرتز زنك + هيستيدين + فيتامين C 30 قرصًا',
                'description_fr' => 'Complément alimentaire à libération prolongée : 15 mg de zinc, 100 mg d’histidine et 100 mg de vitamine C. Sans gluten ni lactose. Boîte de 30 comprimés. Demandez conseil à votre pharmacien.',
                'description_ar' => 'مكمل غذائي ممتد المفعول: 15 ملغ من الزنك و100 ملغ من الهيستيدين و100 ملغ من فيتامين C. بدون غلوتين ولا لاكتوز. علبة من 30 قرصًا. استشيروا صيدليكم.',
                'image' => 'doppelherz-zinc-histidine.webp',
            ],
            [
                'category' => 'complements-alimentaires',
                'name_fr' => 'Doppelherz Capilvit 30 capsules',
                'name_ar' => 'دوبل هيرتز كابيلفيت 30 كبسولة',
                'description_fr' => 'Complément alimentaire pour les cheveux : huile de germe de blé, extrait de sorgho, zinc, cuivre et vitamines B. Boîte de 30 capsules. Demandez conseil à votre pharmacien.',
                'description_ar' => 'مكمل غذائي للشعر: زيت جنين القمح ومستخلص الذرة الرفيعة والزنك والنحاس وفيتامينات B. علبة من 30 كبسولة. استشيروا صيدليكم.',
                'image' => 'doppelherz-capilvit.webp',
            ],
            [
                'category' => 'complements-alimentaires',
                'name_fr' => 'MGD Propolis 120 gélules',
                'name_ar' => 'MGD بروبوليس 120 كبسولة',
                'description_fr' => 'Complément alimentaire à la propolis, fabriqué en France. Flacon de 120 gélules. Demandez conseil à votre pharmacien.',
                'description_ar' => 'مكمل غذائي بالبروبوليس (العكبر)، صُنع في فرنسا. عبوة من 120 كبسولة. استشيروا صيدليكم.',
                'image' => 'mgd-propolis.webp',
            ],
            [
                'category' => 'complements-alimentaires',
                'name_fr' => 'Ernst Richter’s Tisane Transit',
                'name_ar' => 'إرنست ريخترز شاي أعشاب لتنظيم العبور المعوي',
                'description_fr' => 'Infusion 100 % à base de plantes, qui contribue à la régulation du transit intestinal. Demandez conseil à votre pharmacien.',
                'description_ar' => 'شاي أعشاب 100٪ من النباتات، يساهم في تنظيم العبور المعوي. استشيروا صيدليكم.',
                'image' => 'richters-tisane-transit.webp',
            ],
            [
                'category' => 'complements-alimentaires',
                'name_fr' => 'Gleamy Super Collagène',
                'name_ar' => 'غليمي سوبر كولاجين',
                'description_fr' => 'Complément alimentaire au collagène, à la vitamine C, au zinc et à la biotine. Demandez conseil à votre pharmacien.',
                'description_ar' => 'مكمل غذائي بالكولاجين وفيتامين C والزنك والبيوتين. استشيروا صيدليكم.',
                'image' => 'gleamy-super-collagene.webp',
            ],
            [
                'category' => 'complements-alimentaires',
                'name_fr' => 'SDM Boost Glu White Glutathione 60 gélules',
                'name_ar' => 'SDM بوست غلو وايت غلوتاثيون 60 كبسولة',
                'description_fr' => 'Complément alimentaire au glutathion, au collagène marin et à la vitamine C. Boîte de 60 gélules. Demandez conseil à votre pharmacien.',
                'description_ar' => 'مكمل غذائي بالغلوتاثيون والكولاجين البحري وفيتامين C. علبة من 60 كبسولة. استشيروا صيدليكم.',
                'image' => 'sdm-glu-white.webp',
            ],
            [
                'category' => 'complements-alimentaires',
                'name_fr' => 'Phor Max Pigment Clair 60 gélules',
                'name_ar' => 'فور ماكس بيغمان كلير 60 كبسولة',
                'description_fr' => 'Gélules au glutathion, au collagène marin, à l’acide hyaluronique et à la vitamine E, pour l’éclat de la peau. Boîte de 60 gélules. Demandez conseil à votre pharmacien.',
                'description_ar' => 'كبسولات بالغلوتاثيون والكولاجين البحري وحمض الهيالورونيك وفيتامين E، لإشراقة البشرة. علبة من 60 كبسولة. استشيروا صيدليكم.',
                'image' => 'phor-max-pigment-clair.webp',
            ],
            [
                'category' => 'complements-alimentaires',
                'name_fr' => 'Veera Glutalia 250 mg 60 capsules',
                'name_ar' => 'فيرا غلوتاليا 250 ملغ 60 كبسولة',
                'description_fr' => 'Capsules Glutalia 250 mg pour le teint. Boîte de 60 capsules. Demandez conseil à votre pharmacien.',
                'description_ar' => 'كبسولات غلوتاليا 250 ملغ للعناية بلون البشرة. علبة من 60 كبسولة. استشيروا صيدليكم.',
                'image' => 'veera-glutalia.webp',
            ],

            // Petits dispositifs médicaux
            [
                'category' => 'dispositifs-medicaux',
                'name_fr' => 'Beurer BM 26 Tensiomètre Bras',
                'name_ar' => 'بويرر BM 26 جهاز قياس ضغط الدم من الذراع',
                'description_fr' => 'Tensiomètre automatique au bras, avec indicateur de risque et détection du rythme cardiaque irrégulier.',
                'description_ar' => 'جهاز أوتوماتيكي لقياس ضغط الدم من الذراع، مع مؤشر للمخاطر وكشف عدم انتظام ضربات القلب.',
                'image' => 'beurer-bm-26-tensiometre.webp',
                'featured' => true,
            ],
            [
                'category' => 'dispositifs-medicaux',
                'name_fr' => 'Beurer PO 30 Oxymètre de Pouls',
                'name_ar' => 'بويرر PO 30 جهاز قياس الأكسجين والنبض',
                'description_fr' => 'Oxymètre de doigt petit et léger : mesure la saturation en oxygène (SpO₂) et le pouls, à domicile ou en déplacement.',
                'description_ar' => 'جهاز صغير وخفيف يوضع على الإصبع لقياس تشبع الأكسجين (SpO₂) والنبض، في المنزل أو أثناء التنقل.',
                'image' => 'beurer-po-30-oxymetre.webp',
            ],
            [
                'category' => 'dispositifs-medicaux',
                'name_fr' => 'Beurer FT 13 Thermomètre Médical',
                'name_ar' => 'بويرر FT 13 ميزان حرارة طبي',
                'description_fr' => 'Thermomètre médical digital, pouvant être désinfecté.',
                'description_ar' => 'ميزان حرارة طبي رقمي قابل للتعقيم.',
                'image' => 'beurer-ft-13-thermometre.webp',
            ],
            [
                'category' => 'dispositifs-medicaux',
                'name_fr' => 'Contour Plus Lecteur de Glycémie',
                'name_ar' => 'كونتور بلس جهاز قياس السكر في الدم',
                'description_fr' => 'Lecteur de glycémie Contour Plus, sans codage. Bandelettes Contour Plus disponibles en pharmacie.',
                'description_ar' => 'جهاز قياس السكر في الدم كونتور بلس، بدون ترميز. أشرطة كونتور بلس متوفرة في الصيدلية.',
                'image' => 'contour-plus-kit.webp',
            ],
            [
                'category' => 'dispositifs-medicaux',
                'name_fr' => 'On Call Extra Lecteur de Glycémie',
                'name_ar' => 'أون كول إكسترا جهاز قياس السكر في الدم',
                'description_fr' => 'Système de surveillance de la glycémie, sans codage. Bandelettes On Call Extra disponibles en pharmacie.',
                'description_ar' => 'جهاز لمراقبة نسبة السكر في الدم، بدون ترميز. أشرطة أون كول إكسترا متوفرة في الصيدلية.',
                'image' => 'on-call-extra-kit.webp',
            ],
            [
                'category' => 'dispositifs-medicaux',
                'name_fr' => 'On Call Plus Lecteur de Glycémie',
                'name_ar' => 'أون كول بلس جهاز قياس السكر في الدم',
                'description_fr' => 'Système de surveillance de la glycémie On Call Plus (Acon), avec un petit échantillon de sang.',
                'description_ar' => 'جهاز لمراقبة نسبة السكر في الدم أون كول بلس (Acon)، بعينة دم صغيرة.',
                'image' => 'on-call-plus-lecteur.webp',
            ],
        ];
    }
}

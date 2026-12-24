<?php

namespace Database\Seeders;

use App\Models\Preparation;
use Illuminate\Database\Seeder;

/**
 * The pharmacy's preparations. The list comes from the pharmacy; the page texts are general advice
 * (no composition, no promise of a result) that the pharmacist must review and can edit in the admin.
 * Safe to run several times: an existing preparation (matched by slug) is not overwritten.
 */
class PreparationSeeder extends Seeder
{
    public function run(): void
    {
        $preparations = [
            [
                'slug' => 'mycose',
                'icon' => 'shield-check',
                'title_fr' => 'Préparation mycose',
                'title_ar' => 'مستحضر الفطريات',
                'summary_fr' => 'Pour les mycoses (champignons).',
                'summary_ar' => 'للفطريات.',
                'body_fr' => <<<'TXT'
                    Les mycoses de la peau sont dues à des champignons microscopiques. Elles apparaissent souvent entre les orteils ou dans les plis, là où la peau reste humide.

                    Pour bien vous orienter, indiquez au pharmacien :

                    - la zone concernée et depuis quand elle vous gêne ;
                    - les produits déjà essayés ;
                    - vos allergies, vos traitements en cours, une grossesse ou un allaitement ;
                    - l’âge de la personne, s’il s’agit d’un enfant.

                    Au quotidien :

                    - séchez bien la peau après la toilette, surtout entre les orteils et dans les plis ;
                    - changez de chaussettes et de sous-vêtements chaque jour ;
                    - ne partagez pas vos serviettes ni vos chaussures.

                    Consultez un médecin si la zone s’étend, devient douloureuse ou suinte, si les ongles ou le cuir chevelu sont touchés, ou si vous êtes diabétique.
                    TXT,
                'body_ar' => <<<'TXT'
                    تنتج فطريات الجلد عن فطريات مجهرية، وغالبًا ما تظهر بين أصابع القدمين أو في ثنايا الجلد حيث تبقى البشرة رطبة.

                    لتوجيهكم بشكل أفضل، أخبروا الصيدلي بما يلي:

                    - المنطقة المصابة ومنذ متى تزعجكم؛
                    - المنتجات التي سبق أن جربتموها؛
                    - الحساسية لديكم، والأدوية التي تتناولونها، والحمل أو الرضاعة؛
                    - عمر الشخص المعني إذا كان طفلًا.

                    في حياتكم اليومية:

                    - جففوا البشرة جيدًا بعد الاغتسال، خاصة بين أصابع القدمين وفي الثنايا؛
                    - غيّروا الجوارب والملابس الداخلية كل يوم؛
                    - لا تتشاركوا المناشف أو الأحذية.

                    استشيروا الطبيب إذا اتسعت المنطقة المصابة أو أصبحت مؤلمة أو خرج منها سائل، أو إذا أصيبت الأظافر أو فروة الرأس، أو إذا كنتم مصابين بالسكري.
                    TXT,
            ],
            [
                'slug' => 'eczema',
                'icon' => 'hand-heart',
                'title_fr' => 'Préparation eczéma',
                'title_ar' => 'مستحضر الأكزيما',
                'summary_fr' => 'Pour les peaux sujettes à l’eczéma.',
                'summary_ar' => 'للبشرة المعرضة للأكزيما.',
                'body_fr' => <<<'TXT'
                    L’eczéma rend la peau sèche, rouge et sujette aux démangeaisons. Il évolue souvent par poussées et n’est pas contagieux.

                    Pour bien vous orienter, indiquez au pharmacien :

                    - les zones concernées et la fréquence des poussées ;
                    - les crèmes et traitements déjà utilisés ;
                    - vos allergies, une grossesse ou un allaitement ;
                    - l’âge de la personne, surtout s’il s’agit d’un bébé ou d’un enfant.

                    Au quotidien :

                    - préférez des douches courtes et tièdes, avec un nettoyant doux sans parfum ;
                    - hydratez la peau régulièrement ;
                    - portez de préférence du coton et évitez la laine au contact de la peau ;
                    - gardez les ongles courts pour limiter les lésions de grattage.

                    Consultez un médecin si la peau suinte, forme des croûtes ou devient douloureuse, en cas de fièvre, ou si l’eczéma perturbe le sommeil.
                    TXT,
                'body_ar' => <<<'TXT'
                    تجعل الأكزيما البشرة جافة ومحمرة وتسبب الحكة. وغالبًا ما تظهر على شكل نوبات، وهي غير معدية.

                    لتوجيهكم بشكل أفضل، أخبروا الصيدلي بما يلي:

                    - المناطق المصابة ومدى تكرار النوبات؛
                    - الكريمات والعلاجات التي سبق استعمالها؛
                    - الحساسية لديكم، والحمل أو الرضاعة؛
                    - عمر الشخص المعني، خاصة إذا كان رضيعًا أو طفلًا.

                    في حياتكم اليومية:

                    - يُفضَّل الاستحمام لمدة قصيرة بماء فاتر مع منظف لطيف خالٍ من العطور؛
                    - رطّبوا البشرة بانتظام؛
                    - يُفضَّل ارتداء القطن وتجنب ملامسة الصوف للبشرة؛
                    - حافظوا على أظافر قصيرة للحد من آثار الحك.

                    استشيروا الطبيب إذا خرج سائل من البشرة أو تكونت عليها قشور أو أصبحت مؤلمة، أو في حالة الحمى، أو إذا كانت الأكزيما تعيق النوم.
                    TXT,
            ],
            [
                'slug' => 'visage',
                'icon' => 'smile',
                'title_fr' => 'Préparation visage',
                'title_ar' => 'مستحضر الوجه',
                'summary_fr' => 'Pour les allergies et sensibilités du visage, chez l’enfant et l’adulte.',
                'summary_ar' => 'لحساسية الوجه لدى الأطفال والبالغين.',
                'body_fr' => <<<'TXT'
                    La peau du visage est fine et réagit facilement : rougeurs, tiraillements, démangeaisons. Un cosmétique, le soleil, le froid ou une allergie peuvent en être la cause.

                    Pour bien vous orienter, indiquez au pharmacien :

                    - l’âge de la personne : les besoins d’un enfant et d’un adulte sont différents ;
                    - les signes observés et le moment où ils sont apparus ;
                    - les nouveaux produits utilisés récemment (crème, maquillage, savon, parfum) ;
                    - vos allergies, vos traitements en cours, une grossesse ou un allaitement.

                    Au quotidien :

                    - nettoyez le visage en douceur, sans frotter ;
                    - arrêtez le produit que vous soupçonnez d’être en cause ;
                    - limitez le nombre de produits appliqués ;
                    - protégez la peau du soleil.

                    Appelez immédiatement le SAMU (141) ou la Protection civile (15) si les lèvres, la langue ou le visage gonflent ou si la respiration devient difficile.

                    Consultez un médecin si les yeux sont touchés ou si les rougeurs persistent.
                    TXT,
                'body_ar' => <<<'TXT'
                    بشرة الوجه رقيقة وتتفاعل بسهولة: احمرار أو شد أو حكة. وقد يكون السبب مستحضر تجميل أو الشمس أو البرد أو الحساسية.

                    لتوجيهكم بشكل أفضل، أخبروا الصيدلي بما يلي:

                    - عمر الشخص المعني: احتياجات الطفل تختلف عن احتياجات البالغ؛
                    - العلامات التي لاحظتموها ووقت ظهورها؛
                    - المنتجات الجديدة التي استعملتموها مؤخرًا (كريم، مكياج، صابون، عطر)؛
                    - الحساسية لديكم، والأدوية التي تتناولونها، والحمل أو الرضاعة.

                    في حياتكم اليومية:

                    - نظفوا الوجه بلطف دون فرك؛
                    - توقفوا عن استعمال المنتج الذي تشكون في أنه السبب؛
                    - قللوا من عدد المنتجات المستعملة؛
                    - احموا البشرة من الشمس.

                    اتصلوا فورًا بالإسعاف الطبي SAMU على الرقم 141 أو بالوقاية المدنية على الرقم 15 إذا تورمت الشفتان أو اللسان أو الوجه، أو أصبح التنفس صعبًا.

                    استشيروا الطبيب إذا أصيبت العينان أو استمر الاحمرار.
                    TXT,
            ],
            [
                'slug' => 'cheveux',
                'icon' => 'droplets',
                'title_fr' => 'Préparation cheveux',
                'title_ar' => 'مستحضر الشعر',
                'summary_fr' => 'Pour tous les types de pellicules.',
                'summary_ar' => 'لجميع أنواع قشرة الرأس.',
                'body_fr' => <<<'TXT'
                    Les pellicules peuvent être sèches et fines, ou grasses et collées au cuir chevelu, avec parfois des démangeaisons.

                    Pour bien vous orienter, indiquez au pharmacien :

                    - l’aspect des pellicules (sèches ou grasses) et depuis quand elles sont présentes ;
                    - les shampooings et soins déjà essayés ;
                    - vos allergies, vos traitements en cours, une grossesse ou un allaitement ;
                    - l’âge de la personne, s’il s’agit d’un enfant.

                    Au quotidien :

                    - choisissez un shampooing doux et rincez soigneusement ;
                    - évitez de gratter le cuir chevelu ;
                    - évitez l’eau très chaude et le séchage à température élevée ;
                    - ne partagez pas vos peignes ni vos brosses.

                    Consultez un médecin en cas de plaques rouges épaisses, de croûtes, de douleur ou de chute de cheveux par endroits.
                    TXT,
                'body_ar' => <<<'TXT'
                    قد تكون قشرة الرأس جافة ورقيقة، أو دهنية وملتصقة بفروة الرأس، مع حكة أحيانًا.

                    لتوجيهكم بشكل أفضل، أخبروا الصيدلي بما يلي:

                    - شكل القشرة (جافة أو دهنية) ومنذ متى ظهرت؛
                    - أنواع الشامبو والعناية التي سبق أن جربتموها؛
                    - الحساسية لديكم، والأدوية التي تتناولونها، والحمل أو الرضاعة؛
                    - عمر الشخص المعني إذا كان طفلًا.

                    في حياتكم اليومية:

                    - اختاروا شامبو لطيفًا واشطفوا الشعر جيدًا؛
                    - تجنبوا حك فروة الرأس؛
                    - تجنبوا الماء الساخن جدًا والتجفيف بحرارة مرتفعة؛
                    - لا تتشاركوا الأمشاط أو فرش الشعر.

                    استشيروا الطبيب في حالة ظهور بقع حمراء سميكة أو قشور متصلبة أو ألم أو تساقط الشعر في مناطق محددة.
                    TXT,
            ],
        ];

        foreach ($preparations as $index => $preparation) {
            Preparation::query()->firstOrCreate(
                ['slug' => $preparation['slug']],
                [...$preparation, 'sort_order' => ($index + 1) * 10, 'is_published' => true],
            );
        }
    }
}

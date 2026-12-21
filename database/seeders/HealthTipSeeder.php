<?php

namespace Database\Seeders;

use App\Models\HealthTip;
use Illuminate\Database\Seeder;

/**
 * Initial "Conseils santé": general, widely accepted advice that always refers to a doctor or a
 * pharmacist. It must be reviewed and approved by the pharmacy before launch.
 * Safe to run several times: an existing tip (matched by slug) is not overwritten.
 *
 * Emergency numbers (Morocco): SAMU 141, Protection civile 15,
 * Centre Anti Poison et de Pharmacovigilance du Maroc 0801 000 180.
 */
class HealthTipSeeder extends Seeder
{
    public function run(): void
    {
        $tips = [
            [
                'slug' => 'bien-se-proteger-du-soleil',
                'icon' => 'sun',
                'is_featured' => true,
                'title_fr' => 'Bien se protéger du soleil',
                'title_ar' => 'الوقاية من أشعة الشمس',
                'summary_fr' => 'Les bons réflexes pour profiter du soleil en protégeant votre peau et celle de vos enfants.',
                'summary_ar' => 'عادات بسيطة للاستمتاع بالشمس مع حماية بشرتكم وبشرة أطفالكم.',
                'body_fr' => <<<'TXT'
                    Le soleil est le plus fort entre 12 h et 16 h : privilégiez l’ombre à ces heures-là.

                    - Appliquez une crème solaire à large spectre (UVA et UVB), d’indice 30 au minimum, et 50 pour les peaux claires ou sensibles et pour les enfants.
                    - Appliquez-la généreusement 20 à 30 minutes avant l’exposition, puis renouvelez-la toutes les deux heures et après chaque baignade ou forte transpiration.
                    - Portez un chapeau, des lunettes de soleil et des vêtements couvrants.
                    - Buvez de l’eau régulièrement, sans attendre d’avoir soif.

                    Les bébés de moins de 6 mois ne doivent pas être exposés directement au soleil.

                    Demandez conseil à votre pharmacien pour choisir une protection adaptée à votre type de peau.
                    TXT,
                'body_ar' => <<<'TXT'
                    تكون أشعة الشمس في أشدّها بين الساعة 12 و16: احرصوا على البقاء في الظل خلال هذه الساعات.

                    - استعملوا واقيًا شمسيًا واسع الطيف (ضد الأشعة UVA وUVB) بمؤشر حماية 30 على الأقل، و50 للبشرة الفاتحة أو الحساسة وللأطفال.
                    - ضعوه بكمية كافية قبل التعرض للشمس بـ20 إلى 30 دقيقة، وجدّدوه كل ساعتين وبعد كل سباحة أو تعرّق شديد.
                    - ارتدوا قبعة ونظارات شمسية وملابس تغطي الجسم.
                    - اشربوا الماء بانتظام دون انتظار الشعور بالعطش.

                    يجب ألّا يُعرَّض الرضّع الذين تقل أعمارهم عن 6 أشهر لأشعة الشمس المباشرة.

                    اطلبوا نصيحة صيدليكم لاختيار واقٍ شمسي يناسب نوع بشرتكم.
                    TXT,
            ],
            [
                'slug' => 'fievre-chez-l-enfant-quand-consulter',
                'icon' => 'thermometer',
                'is_featured' => true,
                'title_fr' => 'Fièvre chez l’enfant : quand consulter ?',
                'title_ar' => 'الحمى عند الطفل: متى يجب استشارة الطبيب؟',
                'summary_fr' => 'Comment réagir face à la fièvre d’un enfant, et les signes qui doivent faire consulter rapidement.',
                'summary_ar' => 'كيف تتصرفون أمام حمى الطفل، والعلامات التي تستدعي استشارة الطبيب بسرعة.',
                'body_fr' => <<<'TXT'
                    On parle de fièvre à partir de 38 °C. C’est une réaction fréquente de l’organisme face à une infection.

                    - Proposez souvent à boire à l’enfant.
                    - Ne le couvrez pas trop et gardez la pièce à une température agréable.
                    - Si un médicament contre la fièvre est nécessaire, respectez la dose adaptée au poids de l’enfant et l’intervalle entre deux prises. Votre pharmacien peut vous aider.

                    Consultez un médecin sans attendre si :

                    - l’enfant a moins de 3 mois ;
                    - la fièvre dure plus de 48 heures ;
                    - il est inhabituellement somnolent, difficile à réveiller ou très irritable ;
                    - il refuse de boire ou vomit à répétition ;
                    - des taches rouges ou violacées apparaissent sur sa peau ;
                    - il a du mal à respirer ou fait une convulsion.

                    En cas d’urgence, appelez le SAMU (141) ou la Protection civile (15).
                    TXT,
                'body_ar' => <<<'TXT'
                    نتحدث عن الحمى ابتداءً من 38 درجة مئوية، وهي ردّ فعل شائع للجسم في مواجهة العدوى.

                    - قدّموا للطفل الماء والسوائل باستمرار.
                    - لا تُكثروا من تغطيته، وحافظوا على درجة حرارة معتدلة في الغرفة.
                    - إذا احتاج الطفل إلى دواء خافض للحرارة، فالتزموا بالجرعة المناسبة لوزنه وبالمدة الفاصلة بين جرعتين. يمكن لصيدليكم مساعدتكم.

                    استشيروا الطبيب دون تأخير إذا:

                    - كان عمر الطفل أقل من 3 أشهر؛
                    - استمرت الحمى أكثر من 48 ساعة؛
                    - كان نعسانًا بشكل غير معتاد أو يصعب إيقاظه أو شديد الانفعال؛
                    - رفض الشرب أو تكرر تقيؤه؛
                    - ظهرت على جلده بقع حمراء أو بنفسجية؛
                    - واجه صعوبة في التنفس أو أصيب بتشنج.

                    في حالة الطوارئ، اتصلوا بالإسعاف الطبي SAMU على الرقم 141 أو بالوقاية المدنية على الرقم 15.
                    TXT,
            ],
            [
                'slug' => 'bien-conserver-ses-medicaments',
                'icon' => 'pill',
                'is_featured' => true,
                'title_fr' => 'Bien conserver ses médicaments',
                'title_ar' => 'حفظ الأدوية بشكل صحيح',
                'summary_fr' => 'Chaleur, humidité, enfants : quelques règles simples pour garder vos médicaments efficaces et sûrs.',
                'summary_ar' => 'الحرارة والرطوبة والأطفال: قواعد بسيطة للحفاظ على فعالية أدويتكم وسلامتها.',
                'body_fr' => <<<'TXT'
                    - Conservez vos médicaments dans leur boîte d’origine, avec la notice.
                    - Rangez-les dans un endroit sec, à l’abri de la chaleur et de la lumière : évitez la salle de bain et la voiture, surtout en été.
                    - Respectez les consignes particulières, par exemple « à conserver au réfrigérateur ».
                    - Gardez-les hors de la vue et de la portée des enfants.
                    - Vérifiez régulièrement les dates de péremption et ne gardez pas les médicaments périmés.

                    Ne jetez pas vos médicaments dans l’évier ou les toilettes : demandez conseil à votre pharmacien.

                    En cas d’ingestion accidentelle, appelez le Centre Anti Poison et de Pharmacovigilance du Maroc au 0801 000 180.
                    TXT,
                'body_ar' => <<<'TXT'
                    - احفظوا أدويتكم في علبتها الأصلية مع النشرة.
                    - ضعوها في مكان جاف بعيدًا عن الحرارة والضوء: تجنبوا الحمام والسيارة، خاصة في فصل الصيف.
                    - التزموا بتعليمات الحفظ الخاصة، مثل «يُحفظ في الثلاجة».
                    - احفظوها بعيدًا عن أنظار الأطفال ومتناولهم.
                    - تحققوا بانتظام من تواريخ انتهاء الصلاحية، ولا تحتفظوا بالأدوية المنتهية الصلاحية.

                    لا ترموا الأدوية في المغسلة أو المرحاض: اطلبوا نصيحة صيدليكم.

                    في حالة الابتلاع العرضي، اتصلوا بالمركز المغربي لمحاربة التسمم واليقظة الدوائية على الرقم 0801000180.
                    TXT,
            ],
            [
                'slug' => 'complements-alimentaires-les-bons-reflexes',
                'icon' => 'leaf',
                'is_featured' => false,
                'title_fr' => 'Compléments alimentaires : les bons réflexes',
                'title_ar' => 'المكملات الغذائية: عادات سليمة',
                'summary_fr' => 'Vitamines, minéraux, plantes : comment les utiliser utilement et en toute sécurité.',
                'summary_ar' => 'الفيتامينات والمعادن والنباتات: كيف تستعملونها بفائدة وأمان.',
                'body_fr' => <<<'TXT'
                    Un complément alimentaire complète une alimentation variée et équilibrée : il ne la remplace pas.

                    - Demandez conseil à votre pharmacien avant de commencer, surtout si vous prenez déjà des médicaments : certaines associations sont déconseillées.
                    - Pendant la grossesse ou l’allaitement, et pour un enfant, demandez toujours l’avis d’un professionnel de santé.
                    - Respectez la dose et la durée indiquées : en prendre plus n’est pas plus efficace.
                    - Évitez de cumuler plusieurs produits contenant les mêmes vitamines ou minéraux.

                    Si une fatigue ou un autre symptôme persiste, consultez un médecin plutôt que de multiplier les compléments.
                    TXT,
                'body_ar' => <<<'TXT'
                    المكمل الغذائي يكمّل نظامًا غذائيًا متنوعًا ومتوازنًا ولا يعوّضه.

                    - اطلبوا نصيحة صيدليكم قبل البدء، خاصة إذا كنتم تتناولون أدوية: بعض التركيبات غير مستحبة.
                    - خلال الحمل أو الرضاعة، وبالنسبة للأطفال، استشيروا دائمًا أحد مهنيي الصحة.
                    - التزموا بالجرعة والمدة المشار إليهما: تناول كمية أكبر لا يعني فعالية أكبر.
                    - تجنبوا الجمع بين عدة منتجات تحتوي على الفيتامينات أو المعادن نفسها.

                    إذا استمر التعب أو أي عرض آخر، استشيروا الطبيب بدل الإكثار من المكملات.
                    TXT,
            ],
            [
                'slug' => 'mesurer-sa-tension-a-domicile',
                'icon' => 'heart-pulse',
                'is_featured' => false,
                'title_fr' => 'Mesurer sa tension à domicile',
                'title_ar' => 'قياس ضغط الدم في المنزل',
                'summary_fr' => 'Une méthode simple pour obtenir des mesures fiables avec un tensiomètre.',
                'summary_ar' => 'طريقة بسيطة للحصول على قياسات موثوقة بجهاز قياس الضغط.',
                'body_fr' => <<<'TXT'
                    Choisissez de préférence un tensiomètre automatique qui se place au bras, et demandez conseil à votre pharmacien.

                    - Reposez-vous 5 minutes, assis, le dos appuyé, les pieds à plat et les jambes décroisées.
                    - Évitez le café, le tabac et l’effort physique dans les 30 minutes qui précèdent.
                    - Placez le brassard sur le bras nu, à hauteur du cœur, et ne parlez pas pendant la mesure.
                    - Faites 3 mesures à une minute d’intervalle, le matin avant le petit-déjeuner et la prise des médicaments, puis le soir avant le coucher, pendant 3 jours de suite.
                    - Notez tous les résultats et montrez-les à votre médecin.

                    Ne modifiez jamais votre traitement en fonction de vos mesures sans l’avis de votre médecin.
                    TXT,
                'body_ar' => <<<'TXT'
                    يُفضَّل اختيار جهاز أوتوماتيكي يوضع على الذراع، واطلبوا نصيحة صيدليكم.

                    - استريحوا 5 دقائق جالسين، مع إسناد الظهر ووضع القدمين على الأرض ودون وضع ساق على أخرى.
                    - تجنبوا القهوة والتدخين والمجهود البدني خلال الثلاثين دقيقة السابقة للقياس.
                    - ضعوا الكُمّ على الذراع العارية في مستوى القلب، ولا تتكلموا أثناء القياس.
                    - قوموا بـ3 قياسات تفصل بينها دقيقة واحدة، في الصباح قبل الفطور وتناول الأدوية، ثم في المساء قبل النوم، لمدة 3 أيام متتالية.
                    - دوّنوا جميع النتائج واعرضوها على طبيبكم.

                    لا تغيّروا علاجكم أبدًا بناءً على قياساتكم دون استشارة طبيبكم.
                    TXT,
            ],
            [
                'slug' => 'ramadan-et-traitement-preparez-vous',
                'icon' => 'moon',
                'is_featured' => false,
                'title_fr' => 'Ramadan et traitement : préparez-vous',
                'title_ar' => 'رمضان والعلاج: استعدوا مسبقًا',
                'summary_fr' => 'Diabète, hypertension, maladie chronique : parlez-en à votre médecin avant de jeûner.',
                'summary_ar' => 'السكري وارتفاع الضغط والأمراض المزمنة: تحدثوا مع طبيبكم قبل الصيام.',
                'body_fr' => <<<'TXT'
                    Si vous suivez un traitement régulier ou avez une maladie chronique (diabète, hypertension, maladie du cœur ou des reins…), consultez votre médecin quelques semaines avant le Ramadan pour savoir si vous pouvez jeûner et comment adapter vos prises.

                    - Ne modifiez pas seul les horaires ou les doses de vos médicaments.
                    - Entre le f’tour et le shour, buvez de l’eau régulièrement.
                    - Pendant la journée, en cas de malaise, de vertiges ou, si vous êtes diabétique, de signes d’hypoglycémie (sueurs, tremblements, faiblesse), rompez le jeûne et demandez de l’aide.

                    Votre pharmacien peut vous aider à organiser vos prises entre le f’tour et le shour, selon les indications de votre médecin.
                    TXT,
                'body_ar' => <<<'TXT'
                    إذا كنتم تتبعون علاجًا منتظمًا أو تعانون من مرض مزمن (السكري، ارتفاع ضغط الدم، أمراض القلب أو الكلى…)، فاستشيروا طبيبكم قبل رمضان ببضعة أسابيع لمعرفة ما إذا كان الصيام ممكنًا وكيفية تكييف مواعيد أدويتكم.

                    - لا تغيّروا مواعيد أدويتكم أو جرعاتها من تلقاء أنفسكم.
                    - اشربوا الماء بانتظام بين الإفطار والسحور.
                    - خلال النهار، في حالة الشعور بتوعك أو دوار، أو ظهور علامات انخفاض السكر في الدم لدى مرضى السكري (تعرّق، ارتعاش، ضعف)، أفطروا واطلبوا المساعدة.

                    يمكن لصيدليكم مساعدتكم على تنظيم مواعيد أدويتكم بين الإفطار والسحور وفق توجيهات طبيبكم.
                    TXT,
            ],
        ];

        foreach ($tips as $index => $tip) {
            HealthTip::query()->firstOrCreate(
                ['slug' => $tip['slug']],
                [...$tip, 'sort_order' => ($index + 1) * 10, 'is_published' => true],
            );
        }
    }
}

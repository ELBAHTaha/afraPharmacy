<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

/**
 * Initial questions and answers. They describe how the website works (WhatsApp requests, no online
 * payment, prescriptions not stored) and must be reviewed by the pharmacy before launch.
 * Safe to run several times: an existing question (matched by its French text) is not overwritten.
 */
class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question_fr' => 'Comment demander un produit ?',
                'question_ar' => 'كيف أستفسر عن منتج؟',
                'answer_fr' => 'Sur la fiche du produit, appuyez sur « Demander sur WhatsApp » : un message contenant le nom et le prix du produit est préparé. Envoyez-le, et la pharmacie vous confirme sa disponibilité et son prix.',
                'answer_ar' => 'في صفحة المنتج، اضغطوا على «اسأل عبر واتساب»: تُجهَّز رسالة تتضمن اسم المنتج وسعره. أرسلوها، وستؤكد لكم الصيدلية توفره وسعره.',
            ],
            [
                'question_fr' => 'Puis-je commander ou payer en ligne ?',
                'question_ar' => 'هل يمكنني الطلب أو الدفع عبر الإنترنت؟',
                'answer_fr' => 'Non. Le site ne propose ni commande ni paiement en ligne. Vos demandes sont traitées directement par la pharmacie, sur WhatsApp ou au comptoir.',
                'answer_ar' => 'لا. لا يتيح الموقع الطلب أو الدفع عبر الإنترنت. تعالج الصيدلية طلباتكم مباشرة، عبر واتساب أو في الصيدلية.',
            ],
            [
                'question_fr' => 'Comment envoyer mon ordonnance ?',
                'question_ar' => 'كيف أرسل وصفتي الطبية؟',
                'answer_fr' => 'Appuyez sur « Envoyer mon ordonnance » : WhatsApp s’ouvre et vous joignez la photo de votre ordonnance. Un pharmacien l’examine et vous répond. Pensez à apporter l’original de l’ordonnance lorsque vous venez à la pharmacie.',
                'answer_ar' => 'اضغطوا على «إرسال وصفتي الطبية»: يُفتح واتساب وترفقون صورة الوصفة. يطّلع عليها صيدلي ويجيبكم. لا تنسوا إحضار الوصفة الأصلية عند قدومكم إلى الصيدلية.',
            ],
            [
                'question_fr' => 'Les prix affichés sont-ils définitifs ?',
                'question_ar' => 'هل الأسعار المعروضة نهائية؟',
                'answer_fr' => 'Les prix affichés sont indicatifs. Le prix et la disponibilité sont confirmés par la pharmacie au moment de votre demande.',
                'answer_ar' => 'الأسعار المعروضة إرشادية. تؤكد الصيدلية السعر والتوفر عند استفساركم.',
            ],
            [
                'question_fr' => 'Comment savoir si un produit est disponible ?',
                'question_ar' => 'كيف أعرف إن كان المنتج متوفرًا؟',
                'answer_fr' => 'Le site n’affiche pas les stocks. Envoyez-nous un message sur WhatsApp ou passez à la pharmacie : nous vous indiquons si le produit est disponible.',
                'answer_ar' => 'لا يعرض الموقع المخزون. راسلونا عبر واتساب أو مرّوا بالصيدلية لنخبركم بتوفر المنتج.',
            ],
            [
                'question_fr' => 'Pouvez-vous me conseiller sans ordonnance ?',
                'question_ar' => 'هل يمكنكم نصحي دون وصفة طبية؟',
                'answer_fr' => 'Oui. Nos pharmaciens vous conseillent sur les soins de la peau, les produits pour bébé, les compléments alimentaires et les petits dispositifs médicaux, à la pharmacie ou sur WhatsApp. Si vos symptômes le nécessitent, ils vous orientent vers un médecin.',
                'answer_ar' => 'نعم. ينصحكم صيادلتنا في العناية بالبشرة ومنتجات الرضع والمكملات الغذائية والأجهزة الطبية الصغيرة، في الصيدلية أو عبر واتساب. وإذا استدعت أعراضكم ذلك، يوجهونكم إلى الطبيب.',
            ],
            [
                'question_fr' => 'Comment trouver la pharmacie de garde ?',
                'question_ar' => 'كيف أجد صيدلية الحراسة؟',
                'answer_fr' => 'En dehors de nos horaires, une pharmacie de garde assure la permanence à Nador. Consultez la section « Contact et accès » de ce site ou renseignez-vous auprès de la pharmacie.',
                'answer_ar' => 'خارج أوقات عملنا، تضمن صيدلية الحراسة الخدمة في الناظور. اطّلعوا على قسم «التواصل والوصول» في هذا الموقع أو استفسروا لدى الصيدلية.',
            ],
            [
                'question_fr' => 'Mes messages et mes photos sont-ils enregistrés sur ce site ?',
                'question_ar' => 'هل تُحفظ رسائلي وصوري في هذا الموقع؟',
                'answer_fr' => 'Non. Le site n’enregistre ni vos messages ni vos photos : ils sont échangés directement avec la pharmacie dans WhatsApp.',
                'answer_ar' => 'لا. لا يحفظ الموقع رسائلكم ولا صوركم: تُتبادل مباشرة مع الصيدلية عبر واتساب.',
            ],
        ];

        foreach ($faqs as $index => $faq) {
            Faq::query()->firstOrCreate(
                ['question_fr' => $faq['question_fr']],
                [...$faq, 'sort_order' => ($index + 1) * 10, 'is_published' => true],
            );
        }
    }
}

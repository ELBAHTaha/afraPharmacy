-- Pharmacie Afra : database structure + the 4 base categories + the settings row (name, pharmacist, phone, WhatsApp,
-- address, map) + the 8 FAQ entries and the 6 health tips (to be reviewed and approved by the pharmacist before launch).
-- Contains NO users and NO products: the first catalogue (with its photos) is added by
-- "php artisan db:seed --class=ProductSeeder --force" (see docs/DEPLOYMENT-HOSTINGER.md, hosting without SSH).
-- Use it only on a hosting plan without SSH (import in phpMyAdmin into an EMPTY database).
-- With SSH, run "php artisan migrate --force && php artisan db:seed --force" instead.
-- Regenerate after changing migrations (see docs/DEPLOYMENT-HOSTINGER.md).


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(120) NOT NULL,
  `name_fr` varchar(150) NOT NULL,
  `name_ar` varchar(150) NOT NULL,
  `description_fr` text DEFAULT NULL,
  `description_ar` text DEFAULT NULL,
  `icon` varchar(40) NOT NULL DEFAULT 'leaf',
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_is_active_sort_order_index` (`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'soins-de-la-peau','Soins de la peau / Dermocosmétique','العناية بالبشرة / مستحضرات التجميل الجلدية','Hydratation, nettoyage, protection solaire et soins dermocosmétiques pour le visage et le corps.','الترطيب والتنظيف والحماية من الشمس ومستحضرات العناية الجلدية للوجه والجسم.','sparkles',NULL,1,1,'2026-12-20 13:37:11','2026-12-20 13:37:11'),(2,'bebe-enfants','Bébé / Enfants','الرضع / الأطفال','Toilette, soins du change, alimentation et accessoires pour bébé et enfant.','منتجات النظافة والعناية والتغذية ومستلزمات الرضع والأطفال.','baby',NULL,1,2,'2026-12-20 13:37:11','2026-12-20 13:37:11'),(3,'complements-alimentaires','Compléments alimentaires','المكملات الغذائية','Vitamines, minéraux et compléments pour accompagner votre bien-être, sur conseil de votre pharmacien.','فيتامينات ومعادن ومكملات لدعم عافيتكم، بنصيحة من صيدليكم.','pill',NULL,1,3,'2026-12-20 13:37:11','2026-12-20 13:37:11'),(4,'dispositifs-medicaux','Petits dispositifs médicaux','الأجهزة الطبية الصغيرة','Thermomètres, tensiomètres, pansements et petit matériel de soin pour la maison.','موازين الحرارة وأجهزة قياس الضغط والضمادات ومستلزمات العلاج المنزلية.','stethoscope',NULL,1,4,'2026-12-20 13:37:11','2026-12-20 13:37:11');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `faqs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `question_fr` varchar(255) NOT NULL,
  `question_ar` varchar(255) NOT NULL,
  `answer_fr` text NOT NULL,
  `answer_ar` text NOT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faqs_is_published_sort_order_index` (`is_published`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `faqs` WRITE;
/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES (1,'Comment demander un produit ?','كيف أستفسر عن منتج؟','Sur la fiche du produit, appuyez sur « Demander sur WhatsApp » : un message contenant le nom et le prix du produit est préparé. Envoyez-le, et la pharmacie vous confirme sa disponibilité et son prix.','في صفحة المنتج، اضغطوا على «اسأل عبر واتساب»: تُجهَّز رسالة تتضمن اسم المنتج وسعره. أرسلوها، وستؤكد لكم الصيدلية توفره وسعره.',1,10,'2026-12-20 13:37:21','2026-12-20 13:37:21'),(2,'Puis-je commander ou payer en ligne ?','هل يمكنني الطلب أو الدفع عبر الإنترنت؟','Non. Le site ne propose ni commande ni paiement en ligne. Vos demandes sont traitées directement par la pharmacie, sur WhatsApp ou au comptoir.','لا. لا يتيح الموقع الطلب أو الدفع عبر الإنترنت. تعالج الصيدلية طلباتكم مباشرة، عبر واتساب أو في الصيدلية.',1,20,'2026-12-20 13:37:21','2026-12-20 13:37:21'),(3,'Comment envoyer mon ordonnance ?','كيف أرسل وصفتي الطبية؟','Appuyez sur « Envoyer mon ordonnance » : WhatsApp s’ouvre et vous joignez la photo de votre ordonnance. Un pharmacien l’examine et vous répond. Pensez à apporter l’original de l’ordonnance lorsque vous venez à la pharmacie.','اضغطوا على «إرسال وصفتي الطبية»: يُفتح واتساب وترفقون صورة الوصفة. يطّلع عليها صيدلي ويجيبكم. لا تنسوا إحضار الوصفة الأصلية عند قدومكم إلى الصيدلية.',1,30,'2026-12-20 13:37:21','2026-12-20 13:37:21'),(4,'Les prix affichés sont-ils définitifs ?','هل الأسعار المعروضة نهائية؟','Les prix affichés sont indicatifs. Le prix et la disponibilité sont confirmés par la pharmacie au moment de votre demande.','الأسعار المعروضة إرشادية. تؤكد الصيدلية السعر والتوفر عند استفساركم.',1,40,'2026-12-20 13:37:21','2026-12-20 13:37:21'),(5,'Comment savoir si un produit est disponible ?','كيف أعرف إن كان المنتج متوفرًا؟','Le site n’affiche pas les stocks. Envoyez-nous un message sur WhatsApp ou passez à la pharmacie : nous vous indiquons si le produit est disponible.','لا يعرض الموقع المخزون. راسلونا عبر واتساب أو مرّوا بالصيدلية لنخبركم بتوفر المنتج.',1,50,'2026-12-20 13:37:21','2026-12-20 13:37:21'),(6,'Pouvez-vous me conseiller sans ordonnance ?','هل يمكنكم نصحي دون وصفة طبية؟','Oui. Nos pharmaciens vous conseillent sur les soins de la peau, les produits pour bébé, les compléments alimentaires et les petits dispositifs médicaux, à la pharmacie ou sur WhatsApp. Si vos symptômes le nécessitent, ils vous orientent vers un médecin.','نعم. ينصحكم صيادلتنا في العناية بالبشرة ومنتجات الرضع والمكملات الغذائية والأجهزة الطبية الصغيرة، في الصيدلية أو عبر واتساب. وإذا استدعت أعراضكم ذلك، يوجهونكم إلى الطبيب.',1,60,'2026-12-20 13:37:21','2026-12-20 13:37:21'),(7,'Comment trouver la pharmacie de garde ?','كيف أجد صيدلية الحراسة؟','En dehors de nos horaires, une pharmacie de garde assure la permanence à Nador. Consultez la section « Contact et accès » de ce site ou renseignez-vous auprès de la pharmacie.','خارج أوقات عملنا، تضمن صيدلية الحراسة الخدمة في الناظور. اطّلعوا على قسم «التواصل والوصول» في هذا الموقع أو استفسروا لدى الصيدلية.',1,70,'2026-12-20 13:37:21','2026-12-20 13:37:21'),(8,'Mes messages et mes photos sont-ils enregistrés sur ce site ?','هل تُحفظ رسائلي وصوري في هذا الموقع؟','Non. Le site n’enregistre ni vos messages ni vos photos : ils sont échangés directement avec la pharmacie dans WhatsApp.','لا. لا يحفظ الموقع رسائلكم ولا صوركم: تُتبادل مباشرة مع الصيدلية عبر واتساب.',1,80,'2026-12-20 13:37:22','2026-12-20 13:37:22');
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `health_tips`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `health_tips` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(160) NOT NULL,
  `title_fr` varchar(160) NOT NULL,
  `title_ar` varchar(160) NOT NULL,
  `summary_fr` varchar(300) NOT NULL,
  `summary_ar` varchar(300) NOT NULL,
  `body_fr` text NOT NULL,
  `body_ar` text NOT NULL,
  `icon` varchar(40) NOT NULL DEFAULT 'heart-pulse',
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `health_tips_slug_unique` (`slug`),
  KEY `health_tips_is_published_sort_order_index` (`is_published`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `health_tips` WRITE;
/*!40000 ALTER TABLE `health_tips` DISABLE KEYS */;
INSERT INTO `health_tips` VALUES (1,'bien-se-proteger-du-soleil','Bien se protéger du soleil','الوقاية من أشعة الشمس','Les bons réflexes pour profiter du soleil en protégeant votre peau et celle de vos enfants.','عادات بسيطة للاستمتاع بالشمس مع حماية بشرتكم وبشرة أطفالكم.','Le soleil est le plus fort entre 12 h et 16 h : privilégiez l’ombre à ces heures-là.\n\n- Appliquez une crème solaire à large spectre (UVA et UVB), d’indice 30 au minimum, et 50 pour les peaux claires ou sensibles et pour les enfants.\n- Appliquez-la généreusement 20 à 30 minutes avant l’exposition, puis renouvelez-la toutes les deux heures et après chaque baignade ou forte transpiration.\n- Portez un chapeau, des lunettes de soleil et des vêtements couvrants.\n- Buvez de l’eau régulièrement, sans attendre d’avoir soif.\n\nLes bébés de moins de 6 mois ne doivent pas être exposés directement au soleil.\n\nDemandez conseil à votre pharmacien pour choisir une protection adaptée à votre type de peau.','تكون أشعة الشمس في أشدّها بين الساعة 12 و16: احرصوا على البقاء في الظل خلال هذه الساعات.\n\n- استعملوا واقيًا شمسيًا واسع الطيف (ضد الأشعة UVA وUVB) بمؤشر حماية 30 على الأقل، و50 للبشرة الفاتحة أو الحساسة وللأطفال.\n- ضعوه بكمية كافية قبل التعرض للشمس بـ20 إلى 30 دقيقة، وجدّدوه كل ساعتين وبعد كل سباحة أو تعرّق شديد.\n- ارتدوا قبعة ونظارات شمسية وملابس تغطي الجسم.\n- اشربوا الماء بانتظام دون انتظار الشعور بالعطش.\n\nيجب ألّا يُعرَّض الرضّع الذين تقل أعمارهم عن 6 أشهر لأشعة الشمس المباشرة.\n\nاطلبوا نصيحة صيدليكم لاختيار واقٍ شمسي يناسب نوع بشرتكم.','sun',1,1,10,'2026-12-20 13:37:26','2026-12-20 13:37:26'),(2,'fievre-chez-l-enfant-quand-consulter','Fièvre chez l’enfant : quand consulter ?','الحمى عند الطفل: متى يجب استشارة الطبيب؟','Comment réagir face à la fièvre d’un enfant, et les signes qui doivent faire consulter rapidement.','كيف تتصرفون أمام حمى الطفل، والعلامات التي تستدعي استشارة الطبيب بسرعة.','On parle de fièvre à partir de 38 °C. C’est une réaction fréquente de l’organisme face à une infection.\n\n- Proposez souvent à boire à l’enfant.\n- Ne le couvrez pas trop et gardez la pièce à une température agréable.\n- Si un médicament contre la fièvre est nécessaire, respectez la dose adaptée au poids de l’enfant et l’intervalle entre deux prises. Votre pharmacien peut vous aider.\n\nConsultez un médecin sans attendre si :\n\n- l’enfant a moins de 3 mois ;\n- la fièvre dure plus de 48 heures ;\n- il est inhabituellement somnolent, difficile à réveiller ou très irritable ;\n- il refuse de boire ou vomit à répétition ;\n- des taches rouges ou violacées apparaissent sur sa peau ;\n- il a du mal à respirer ou fait une convulsion.\n\nEn cas d’urgence, appelez le SAMU (141) ou la Protection civile (15).','نتحدث عن الحمى ابتداءً من 38 درجة مئوية، وهي ردّ فعل شائع للجسم في مواجهة العدوى.\n\n- قدّموا للطفل الماء والسوائل باستمرار.\n- لا تُكثروا من تغطيته، وحافظوا على درجة حرارة معتدلة في الغرفة.\n- إذا احتاج الطفل إلى دواء خافض للحرارة، فالتزموا بالجرعة المناسبة لوزنه وبالمدة الفاصلة بين جرعتين. يمكن لصيدليكم مساعدتكم.\n\nاستشيروا الطبيب دون تأخير إذا:\n\n- كان عمر الطفل أقل من 3 أشهر؛\n- استمرت الحمى أكثر من 48 ساعة؛\n- كان نعسانًا بشكل غير معتاد أو يصعب إيقاظه أو شديد الانفعال؛\n- رفض الشرب أو تكرر تقيؤه؛\n- ظهرت على جلده بقع حمراء أو بنفسجية؛\n- واجه صعوبة في التنفس أو أصيب بتشنج.\n\nفي حالة الطوارئ، اتصلوا بالإسعاف الطبي SAMU على الرقم 141 أو بالوقاية المدنية على الرقم 15.','thermometer',1,1,20,'2026-12-20 13:37:26','2026-12-20 13:37:26'),(3,'bien-conserver-ses-medicaments','Bien conserver ses médicaments','حفظ الأدوية بشكل صحيح','Chaleur, humidité, enfants : quelques règles simples pour garder vos médicaments efficaces et sûrs.','الحرارة والرطوبة والأطفال: قواعد بسيطة للحفاظ على فعالية أدويتكم وسلامتها.','- Conservez vos médicaments dans leur boîte d’origine, avec la notice.\n- Rangez-les dans un endroit sec, à l’abri de la chaleur et de la lumière : évitez la salle de bain et la voiture, surtout en été.\n- Respectez les consignes particulières, par exemple « à conserver au réfrigérateur ».\n- Gardez-les hors de la vue et de la portée des enfants.\n- Vérifiez régulièrement les dates de péremption et ne gardez pas les médicaments périmés.\n\nNe jetez pas vos médicaments dans l’évier ou les toilettes : demandez conseil à votre pharmacien.\n\nEn cas d’ingestion accidentelle, appelez le Centre Anti Poison et de Pharmacovigilance du Maroc au 0801 000 180.','- احفظوا أدويتكم في علبتها الأصلية مع النشرة.\n- ضعوها في مكان جاف بعيدًا عن الحرارة والضوء: تجنبوا الحمام والسيارة، خاصة في فصل الصيف.\n- التزموا بتعليمات الحفظ الخاصة، مثل «يُحفظ في الثلاجة».\n- احفظوها بعيدًا عن أنظار الأطفال ومتناولهم.\n- تحققوا بانتظام من تواريخ انتهاء الصلاحية، ولا تحتفظوا بالأدوية المنتهية الصلاحية.\n\nلا ترموا الأدوية في المغسلة أو المرحاض: اطلبوا نصيحة صيدليكم.\n\nفي حالة الابتلاع العرضي، اتصلوا بالمركز المغربي لمحاربة التسمم واليقظة الدوائية على الرقم 0801000180.','pill',1,1,30,'2026-12-20 13:37:26','2026-12-20 13:37:26'),(4,'complements-alimentaires-les-bons-reflexes','Compléments alimentaires : les bons réflexes','المكملات الغذائية: عادات سليمة','Vitamines, minéraux, plantes : comment les utiliser utilement et en toute sécurité.','الفيتامينات والمعادن والنباتات: كيف تستعملونها بفائدة وأمان.','Un complément alimentaire complète une alimentation variée et équilibrée : il ne la remplace pas.\n\n- Demandez conseil à votre pharmacien avant de commencer, surtout si vous prenez déjà des médicaments : certaines associations sont déconseillées.\n- Pendant la grossesse ou l’allaitement, et pour un enfant, demandez toujours l’avis d’un professionnel de santé.\n- Respectez la dose et la durée indiquées : en prendre plus n’est pas plus efficace.\n- Évitez de cumuler plusieurs produits contenant les mêmes vitamines ou minéraux.\n\nSi une fatigue ou un autre symptôme persiste, consultez un médecin plutôt que de multiplier les compléments.','المكمل الغذائي يكمّل نظامًا غذائيًا متنوعًا ومتوازنًا ولا يعوّضه.\n\n- اطلبوا نصيحة صيدليكم قبل البدء، خاصة إذا كنتم تتناولون أدوية: بعض التركيبات غير مستحبة.\n- خلال الحمل أو الرضاعة، وبالنسبة للأطفال، استشيروا دائمًا أحد مهنيي الصحة.\n- التزموا بالجرعة والمدة المشار إليهما: تناول كمية أكبر لا يعني فعالية أكبر.\n- تجنبوا الجمع بين عدة منتجات تحتوي على الفيتامينات أو المعادن نفسها.\n\nإذا استمر التعب أو أي عرض آخر، استشيروا الطبيب بدل الإكثار من المكملات.','leaf',1,0,40,'2026-12-20 13:37:26','2026-12-20 13:37:26'),(5,'mesurer-sa-tension-a-domicile','Mesurer sa tension à domicile','قياس ضغط الدم في المنزل','Une méthode simple pour obtenir des mesures fiables avec un tensiomètre.','طريقة بسيطة للحصول على قياسات موثوقة بجهاز قياس الضغط.','Choisissez de préférence un tensiomètre automatique qui se place au bras, et demandez conseil à votre pharmacien.\n\n- Reposez-vous 5 minutes, assis, le dos appuyé, les pieds à plat et les jambes décroisées.\n- Évitez le café, le tabac et l’effort physique dans les 30 minutes qui précèdent.\n- Placez le brassard sur le bras nu, à hauteur du cœur, et ne parlez pas pendant la mesure.\n- Faites 3 mesures à une minute d’intervalle, le matin avant le petit-déjeuner et la prise des médicaments, puis le soir avant le coucher, pendant 3 jours de suite.\n- Notez tous les résultats et montrez-les à votre médecin.\n\nNe modifiez jamais votre traitement en fonction de vos mesures sans l’avis de votre médecin.','يُفضَّل اختيار جهاز أوتوماتيكي يوضع على الذراع، واطلبوا نصيحة صيدليكم.\n\n- استريحوا 5 دقائق جالسين، مع إسناد الظهر ووضع القدمين على الأرض ودون وضع ساق على أخرى.\n- تجنبوا القهوة والتدخين والمجهود البدني خلال الثلاثين دقيقة السابقة للقياس.\n- ضعوا الكُمّ على الذراع العارية في مستوى القلب، ولا تتكلموا أثناء القياس.\n- قوموا بـ3 قياسات تفصل بينها دقيقة واحدة، في الصباح قبل الفطور وتناول الأدوية، ثم في المساء قبل النوم، لمدة 3 أيام متتالية.\n- دوّنوا جميع النتائج واعرضوها على طبيبكم.\n\nلا تغيّروا علاجكم أبدًا بناءً على قياساتكم دون استشارة طبيبكم.','heart-pulse',1,0,50,'2026-12-20 13:37:26','2026-12-20 13:37:26'),(6,'ramadan-et-traitement-preparez-vous','Ramadan et traitement : préparez-vous','رمضان والعلاج: استعدوا مسبقًا','Diabète, hypertension, maladie chronique : parlez-en à votre médecin avant de jeûner.','السكري وارتفاع الضغط والأمراض المزمنة: تحدثوا مع طبيبكم قبل الصيام.','Si vous suivez un traitement régulier ou avez une maladie chronique (diabète, hypertension, maladie du cœur ou des reins…), consultez votre médecin quelques semaines avant le Ramadan pour savoir si vous pouvez jeûner et comment adapter vos prises.\n\n- Ne modifiez pas seul les horaires ou les doses de vos médicaments.\n- Entre le f’tour et le shour, buvez de l’eau régulièrement.\n- Pendant la journée, en cas de malaise, de vertiges ou, si vous êtes diabétique, de signes d’hypoglycémie (sueurs, tremblements, faiblesse), rompez le jeûne et demandez de l’aide.\n\nVotre pharmacien peut vous aider à organiser vos prises entre le f’tour et le shour, selon les indications de votre médecin.','إذا كنتم تتبعون علاجًا منتظمًا أو تعانون من مرض مزمن (السكري، ارتفاع ضغط الدم، أمراض القلب أو الكلى…)، فاستشيروا طبيبكم قبل رمضان ببضعة أسابيع لمعرفة ما إذا كان الصيام ممكنًا وكيفية تكييف مواعيد أدويتكم.\n\n- لا تغيّروا مواعيد أدويتكم أو جرعاتها من تلقاء أنفسكم.\n- اشربوا الماء بانتظام بين الإفطار والسحور.\n- خلال النهار، في حالة الشعور بتوعك أو دوار، أو ظهور علامات انخفاض السكر في الدم لدى مرضى السكري (تعرّق، ارتعاش، ضعف)، أفطروا واطلبوا المساعدة.\n\nيمكن لصيدليكم مساعدتكم على تنظيم مواعيد أدويتكم بين الإفطار والسحور وفق توجيهات طبيبكم.','moon',1,0,60,'2026-12-20 13:37:26','2026-12-20 13:37:26');
/*!40000 ALTER TABLE `health_tips` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_16_150325_create_categories_table',1),(5,'2026_12_16_150328_create_products_table',1),(6,'2026_12_16_150332_create_pharmacy_settings_table',1),(7,'2026_12_16_150335_add_is_admin_to_users_table',1),(8,'2026_12_16_215407_add_pharmacist_name_to_pharmacy_settings_table',1),(9,'2026_12_17_015507_create_faqs_table',1),(10,'2026_12_17_015509_create_health_tips_table',1),(11,'2026_12_20_133300_make_price_nullable_on_products_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `pharmacy_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pharmacy_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pharmacy_name` varchar(120) NOT NULL DEFAULT 'Pharmacie Afra',
  `pharmacist_name_fr` varchar(120) DEFAULT NULL,
  `pharmacist_name_ar` varchar(120) DEFAULT NULL,
  `announcement_fr` varchar(255) DEFAULT NULL,
  `announcement_ar` varchar(255) DEFAULT NULL,
  `address_fr` varchar(255) DEFAULT NULL,
  `address_ar` varchar(255) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `whatsapp_number` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `opening_hours_fr` text DEFAULT NULL,
  `opening_hours_ar` text DEFAULT NULL,
  `garde_information_fr` text DEFAULT NULL,
  `garde_information_ar` text DEFAULT NULL,
  `google_maps_url` varchar(500) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `hero_image` varchar(255) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `tiktok_url` varchar(255) DEFAULT NULL,
  `youtube_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `pharmacy_settings` WRITE;
/*!40000 ALTER TABLE `pharmacy_settings` DISABLE KEYS */;
INSERT INTO `pharmacy_settings` VALUES (1,'Pharmacie Afra','Nasrin Arigui',NULL,NULL,NULL,'Rue Moulay Rachid, Jaadar, Afra, Zeghanghane – Nador','شارع مولاي رشيد، جعدر، افرا، زغنغن – الناضور','05 36 35 08 08','212605093474',NULL,NULL,NULL,NULL,NULL,'https://www.google.com/maps/search/?api=1&query=35.1520248,-2.98004',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-20 13:37:17','2026-12-20 13:37:17');
/*!40000 ALTER TABLE `pharmacy_settings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `slug` varchar(180) NOT NULL,
  `name_fr` varchar(180) NOT NULL,
  `name_ar` varchar(180) NOT NULL,
  `description_fr` text DEFAULT NULL,
  `description_ar` text DEFAULT NULL,
  `price` decimal(10,2) unsigned DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_demo` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_is_published_category_id_index` (`is_published`,`category_id`),
  KEY `products_is_published_is_featured_index` (`is_published`,`is_featured`),
  KEY `products_name_fr_index` (`name_fr`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


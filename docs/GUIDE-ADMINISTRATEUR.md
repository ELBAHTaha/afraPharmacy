# Guide de l’administration : Pharmacie Afra

Ce guide explique comment gérer le site vous-même : produits, prix, photos, catégories et informations de la pharmacie. Aucune connaissance technique n’est nécessaire.

---

## 1. Se connecter

1. Ouvrez **https://www.votre-domaine.ma/admin** (remplacez par l’adresse du site).
2. Saisissez votre e-mail et votre mot de passe, puis cliquez sur **Connexion**.

- Il n’existe pas de page d’inscription : seul le développeur peut créer un compte administrateur.
- **Mot de passe oublié ?** Demandez au développeur de le réinitialiser. La commande `php artisan pharmacy:create-admin` avec votre e-mail vous en donne un nouveau.
- Ne partagez pas votre mot de passe, et déconnectez-vous sur un ordinateur partagé : cliquez sur vos initiales en haut à droite, puis **Déconnexion**.

## 2. Le tableau de bord

C’est la première page après la connexion. Vous y trouvez :

- **les chiffres du catalogue** : produits au total, produits publiés, brouillons et catégories visibles ;
- **Avant la mise en ligne** : la liste des informations qui manquent encore (numéro WhatsApp, adresse, horaires…). Le bouton **Compléter les paramètres** ouvre directement la bonne page ;
- **Produits par catégorie**.

Le menu à gauche donne accès à : **Produits**, **Catégories**, **Paramètres de la pharmacie** et **Voir le site**.

## 3. Les produits

### Ajouter un produit

1. Menu **Produits** → bouton vert **Nouveau produit**.
2. Onglet **Français** : le **nom du produit** (obligatoire) et une **description** (facultative).
3. Onglet **العربية (arabe)** : le nom en arabe (obligatoire) et la description en arabe. Le texte s’écrit automatiquement de droite à gauche.
4. **Photo du produit** : glissez une photo dans le cadre ou cliquez sur **Parcourir**.
5. **Prix affiché** : en dirhams (MAD), par exemple `89` ou `89.50`. Utilisez un point pour les centimes. **Laissez vide** si vous ne voulez pas afficher de prix : le site indique alors « Prix sur demande » et le message WhatsApp demande le prix.
6. **Catégorie** : choisissez l’une des catégories.
7. **Visibilité** :
   - **Publié sur le site** : allumé, le produit est visible ; éteint, c’est un brouillon que seuls les administrateurs voient ;
   - **Produit phare (page d’accueil)** : affiche le produit dans « Produits phares » sur la page d’accueil. Quatre produits phares suffisent.
8. Cliquez sur **Créer**.

> Le site n’affiche **pas** de stock et ne propose **pas** de paiement en ligne. Chaque produit a un bouton **WhatsApp** qui envoie à la pharmacie un message déjà rempli avec le nom et le prix du produit. Le client vous demande ainsi la disponibilité.

### Modifier un produit ou son prix

1. Menu **Produits** → cliquez sur **Modifier** à droite du produit.
2. Changez ce que vous voulez, puis cliquez sur **Sauvegarder les modifications**.

Le bouton **Voir sur le site**, en haut, ouvre la page du produit telle que les clients la voient, même pour un brouillon.

**Raccourcis dans la liste :** les interrupteurs **Publié** et **Phare** se changent directement dans la liste, sans ouvrir le produit. La barre **Rechercher** et le bouton filtre (entonnoir) aident à retrouver un produit.

### Changer ou retirer une photo

- Dans le produit, survolez la photo actuelle et cliquez sur la croix pour la retirer, puis ajoutez la nouvelle.
- **Formats acceptés : JPG, PNG ou WebP, 4 Mo maximum.** Les photos sont automatiquement réduites et optimisées, et leurs informations cachées (position GPS…) sont supprimées.
- Le crayon sur la photo permet de la recadrer ou de la faire pivoter.
- **Conseils :** fond clair et uni, produit centré, photo nette et format carré de préférence. Utilisez vos propres photos, ou celles fournies par la marque si vous avez le droit de les utiliser.

### Masquer ou supprimer un produit

- **Masquer temporairement** (rupture, produit saisonnier) : éteignez **Publié**. Le produit disparaît du site mais reste dans l’administration.
- **Supprimer définitivement** : **Supprimer** à droite du produit, puis confirmez. La photo est supprimée aussi. **Cette action est irréversible.**
- **Plusieurs produits à la fois** : cochez les cases à gauche, puis choisissez **Publier**, **Dépublier (brouillon)** ou **Supprimer la sélection** dans le menu qui apparaît au-dessus de la liste.

### Le premier catalogue

Le site démarre avec une trentaine de produits pris en photo dans vos rayons (crèmes, solaires, biberons, compléments, tensiomètre, lecteurs de glycémie). Ils n’ont **pas encore de prix** : le site affiche « Prix sur demande ».

- Pour **ajouter un prix** : ouvrez le produit, remplissez **Prix affiché**, puis **Enregistrer**.
- Pour **remplacer une photo** par une plus nette : ouvrez le produit, supprimez la photo et envoyez-en une nouvelle.
- Un produit que vous ne vendez plus : éteignez **Publié sur le site** ou supprimez-le.

S’il reste d’anciens produits d’exemple (badge jaune **Exemple**), supprimez-les : **Produits** → bouton rouge **Supprimer les produits de démonstration**. Vos vrais produits ne sont pas touchés.

## 4. Les catégories

Menu **Catégories**. Le site a quatre catégories principales :

1. Soins de la peau / Dermocosmétique
2. Bébé / Enfants
3. Compléments alimentaires
4. Petits dispositifs médicaux

Vous pouvez :

- **modifier** le nom et la description en français et en arabe, l’**icône** et l’**image** facultative ;
- **changer l’ordre d’affichage** : bouton **Classer les enregistrements** en haut de la liste, glissez les lignes, puis cliquez à nouveau sur le bouton pour terminer ;
- **masquer** une catégorie : éteignez **Visible**. Ses produits disparaissent alors du site, sans être supprimés ;
- **ajouter** une nouvelle catégorie avec **Nouvelle catégorie**.

Pour éviter les erreurs, **les quatre catégories principales ne peuvent pas être supprimées**. Une catégorie qui contient encore des produits ne peut pas l’être non plus : déplacez ou supprimez d’abord ses produits.

## 5. Les conseils santé

Menu **Conseils santé**. Les conseils sont publiés sur la page « Conseils santé » du site, et trois d’entre eux apparaissent sur la page d’accueil.

- **Ajouter** un conseil avec **Nouveau conseil**. Remplissez les onglets **Français** et **العربية** : le titre, un **résumé** d’une ou deux phrases (affiché sur la carte du conseil) et le **texte du conseil**.
- **Mise en forme du texte :** laissez **une ligne vide** entre deux paragraphes. Pour une liste à puces, commencez chaque ligne par un tiret suivi d’un espace (« - Buvez souvent »). Aucun autre formatage n’est nécessaire.
- **Visible sur le site :** décochez pour masquer un conseil sans le supprimer. Un conseil masqué reste consultable par vous avec **Voir sur le site** (aperçu réservé à l’administrateur).
- **Mettre en avant sur l’accueil :** l’accueil affiche trois conseils, ceux mis en avant en premier.
- **Icône** et **ordre d’affichage** : choisissez l’illustration de la carte ; les plus petits nombres apparaissent en premier. Vous pouvez aussi glisser-déposer les lignes de la liste.

Les conseils sont des **informations générales** : le site rappelle sous chaque conseil qu’ils ne remplacent pas l’avis d’un médecin ou d’un pharmacien, et indique les numéros d’urgence (SAMU 141, Protection civile 15). Relisez chaque conseil avant de le publier.

## 6. Les questions fréquentes

Menu **Questions fréquentes**. Les questions s’affichent sur la page d’accueil, dans la section « Questions fréquentes », et aussi dans les résultats de recherche Google.

- **Ajouter** une question avec **Nouvelle question**, en français et en arabe (question et réponse). Les règles de mise en forme sont les mêmes que pour les conseils.
- **Visible sur le site** pour masquer une question ; **ordre d’affichage** ou glisser-déposer pour changer l’ordre.
- Sans aucune question visible, la section disparaît de la page d’accueil.

## 7. Les paramètres de la pharmacie

Menu **Paramètres de la pharmacie**. Ces informations apparaissent partout sur le site : en-tête, pied de page, section contact et carte. Cliquez sur **Enregistrer** en bas de la page ; les changements sont visibles immédiatement.

| Section | Contenu | Conseil |
| --- | --- | --- |
| **Identité** | Nom de la pharmacie, pharmacien(ne) titulaire (français et arabe), logo | Le nom du titulaire s’affiche dans « À propos », précédé de « Dr ». Sans orthographe arabe, la version arabe reprend le nom en français. Sans logo envoyé, le logo par défaut est utilisé. |
| **Contact** | **Numéro WhatsApp**, téléphone, e-mail | Le numéro WhatsApp reçoit **toutes** les demandes de produits et les photos d’ordonnance. Format `06 12 34 56 78` ou `+212 6 12 34 56 78`. Testez-le depuis un téléphone. |
| **Adresse et carte** | Adresse en français et en arabe, lien Google Maps | Collez le lien complet de la barre d’adresse de Google Maps : la carte place alors le repère sur les coordonnées exactes. Avec un lien court (« maps.app.goo.gl ») ou sans lien, la carte est calculée à partir de l’adresse. |
| **Horaires et garde** | Horaires d’ouverture, information de garde, en français et en arabe | Une ligne par jour ou par période, par exemple « Lundi – Samedi : 9h00 – 20h00 ». **Pensez à mettre à jour l’information de garde à chaque changement de tour.** |
| **Bandeau d’annonce** | Le message en haut du site | Laissez vide pour le message par défaut. |
| **Réseaux sociaux** | Facebook, Instagram, TikTok, YouTube | Les icônes n’apparaissent que pour les liens remplis. |
| **Photo de la page d’accueil** | Une vraie photo de la pharmacie | Elle remplace l’illustration de la page d’accueil. |

Tant qu’une information manque, elle est listée sur le tableau de bord dans **Avant la mise en ligne**.

## 8. Les ordonnances

Le site **ne stocke aucune photo d’ordonnance**. Le bouton « Envoyer mon ordonnance » ouvre WhatsApp vers le numéro de la pharmacie, et le client envoie sa photo directement dans la conversation. Le site rappelle aux clients qu’il ne remplace pas l’avis du pharmacien ni celui du médecin.

## 9. Bonnes pratiques

- **Prix :** ils sont présentés comme « prix indicatif ». Mettez-les à jour quand ils changent.
- **Langues :** remplissez toujours les deux langues. Si un texte arabe manque, le site affiche le texte français à la place.
- **Vérifiez** chaque nouveau produit avec **Voir sur le site**, sur téléphone de préférence : la plupart des clients visitent le site depuis leur téléphone.
- En cas de doute ou de message d’erreur, faites une capture d’écran et envoyez-la au développeur.

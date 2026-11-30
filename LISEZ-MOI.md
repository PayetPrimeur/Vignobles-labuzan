# Vignobles Labuzan — site en PHP

## Organisation des dossiers
- `www/` → ce qui est visible sur Internet (pages, CSS, JS, polices). Sur OVH : le dossier `www` de l'hébergement.
- `app/` → le code privé du site (jamais accessible depuis le web).
- `storage/` → fichiers privés (journal d'erreurs, base de test, sessions).
- `bin/`, `dev-router.php`, `demarrer.bat` → outils pour tester sur votre ordinateur.

## Tester sur votre ordinateur
### Avec WAMP : un double-clic
1. Récupérez le dépôt dans un dossier à vous (par exemple `C:\vignobles-labuzan`), pas dans le dossier `www` de WAMP.
2. Démarrez WAMP (icône verte).
3. Double-cliquez sur **demarrer.bat** et laissez la fenêtre noire ouverte.
4. Ouvrez http://localhost:8001 dans votre navigateur.

### Mise à jour automatique (sans retélécharger)
Si le dossier a été récupéré avec Git (`git clone https://github.com/PayetPrimeur/Vignobles-labuzan.git C:\vignobles-labuzan`, ou « Clone repository » dans GitHub Desktop), **demarrer.bat** récupère tout seul la dernière version depuis GitHub à chaque lancement. Il faut Git pour Windows (https://git-scm.com/download/win) ; la première fois, Windows demande de se connecter à GitHub. `app/config.php` et la base locale `storage/dev.sqlite` ne sont jamais écrasés.

Au premier lancement, `app/config.php` est créé avec une clé d'installation (ligne `install_key`). Diagnostic : http://localhost:8001/check.php?key=VOTRE_CLE

### En ligne de commande
`php bin/init.php` puis `php -S localhost:8001 -t www dev-router.php`

En local, la base est un simple fichier SQLite (`storage/dev.sqlite`), créé automatiquement. Les e-mails ne partent pas : ils sont écrits dans `storage/logs/mail.log`.

## Adresses des pages
| Page | Adresse |
|---|---|
| Accueil | `/` |
| Notre histoire | `/notre-histoire/` |
| Château des Gravières | `/chateau-des-gravieres/` |
| Château Martignac | `/chateau-martignac/` |
| Fiche d'une cuvée (produit) | sous son château : `/chateau-des-gravieres/grand-vin-rouge/`, `/chateau-des-gravieres/grand-vin-blanc/`, `/chateau-des-gravieres/la-grave-singalier/`, `/chateau-des-gravieres/gravea/`, `/chateau-martignac/rouge/`, `/chateau-martignac/blanc/` |
| Visites & dégustations | `/visites-degustations/` |
| Commander en ligne | `/commander-en-ligne/` |
| Professionnels | `/professionnels/` |
| Contact | `/contact/` |
| Mentions légales / Confidentialité | `/mentions-legales/`, `/confidentialite/` |

Une adresse sans « / » final est redirigée vers la bonne. La version anglaise est sous `/en/` (`/en/our-history/`, `/en/our-wines/gravea/`, `/en/visits-tastings/`, `/en/order-online/`, `/en/trade/`, `/en/contact/`…). Elle se coupe avec `'english' => false` dans `app/config.php`.

Les anciennes adresses `/nos-vins/…` et celles du site WordPress (`/les-origines/`, `/contact-visites/`, `/chateau-du-barrailh/`…) sont redirigées vers les nouvelles pages : liste dans `app/redirects.php`.

## Pages château et produits
- Le menu « Nos vins » mène aux deux châteaux. Chaque page château présente ses bouteilles en cartes produits (comme les pôles de Seveo) : une ligne par couleur (rouges, blancs), filtre en haut, défilement avec flèches au-delà de 4 cartes.
- Un clic sur une carte ouvre la fiche complète du vin (l'essentiel, millésime, dégustation, analyses, palmarès, FAQ).
- Administration → **Produits** : ajouter une bouteille (nom, château, couleur, adresse), la modifier, la masquer, la supprimer, changer l'ordre. Depuis chaque produit : « Fiche » pour les textes, « Photos » pour les vues de la bouteille et la fiche PDF.

## Frise chronologique (page Notre histoire)
- Quand le visiteur arrive sur la frise, elle reste fixe à l'écran : le défilement fait avancer les années une à une (photo de fond, carte avec photo, titre et texte), puis la page reprend son défilement normal.
- Menu des années à gauche (en haut sur mobile) : un clic amène directement à l'année.
- Textes : Administration → Modifier le site → Notre histoire → cliquer sur la frise, une étape par ligne au format `date | titre | texte` (12 étapes au maximum).
- Photos : Administration → Modifier le site → Notre histoire → onglet « Photos et fichiers », groupe Frise chronologique : pour chaque étape, une photo de carte et une grande photo de fond (archives, paysages ; affichée en noir et blanc). Sans photo de fond, l'année s'affiche en grand chiffre détouré.

## Où modifier quoi
- **Sans toucher au code (administration)** : tous les textes FR/EN des pages, les six cuvées et leurs millésimes, les photos, les fiches techniques PDF, les réseaux sociaux.
- Textes d'origine des pages : `app/data/pages.php` ; données d'origine des vins : `app/data/wines.php`
- Coordonnées, horaires du caveau, lien Calendly : `app/site.php`
- Titres et descriptions pour Google : `app/seo.php`
- Couleurs et typographies : début de `www/css/style.css` (bloc `:root`)
- Polices (Instrument Serif, Instrument Sans, Crimson Pro) : hébergées dans `www/assets/fonts`, aucun appel à Google.

## Slider et bouteilles 3D de l'accueil
- Une diapositive par cuvée. Les bouteilles sont de vrais objets 3D (WebGL, bibliothèque Three.js) : verre réfléchissant, capsule, étiquette enroulée. Elles flottent, tournent lentement, suivent légèrement la souris et, à chaque changement, glissent en tournant sur elles-mêmes.
- **Bouteilles en photo 3D** : avec les photos détourées d'une cuvée (face obligatoire, puis le plus de vues possible : tournée à droite, trois-quarts dos droite, dos, trois-quarts dos gauche, tournée à gauche), la bouteille 3D est reconstruite à partir des photos : forme exacte, vraie capsule, vraies étiquettes, et elle s'arrête toujours l'étiquette de face. Même appareil, même distance, même cadrage pour toutes les vues (exemple fourni : Château des Gravières Grand Vin Rouge, dans `www/assets/bouteilles/`).
- Sans photos, l'étiquette est dessinée automatiquement à partir du nom, de l'appellation et du millésime. Pour utiliser la vraie étiquette : Administration → Modifier le site → page de la cuvée → onglet « Photos et fichiers » (image à plat, format paysage).
- Si le navigateur ne gère pas la 3D, ou si le visiteur a demandé moins d'animations, des bouteilles 2D s'affichent à la place (ou les photos détourées si elles ont été envoyées).
- Code source : `src/bottle3d.js`. Le fichier utilisé par le site, `www/js/bottle3d.js`, est généré avec esbuild : `npx esbuild src/bottle3d.js --bundle --format=esm --minify --legal-comments=eof --outfile=www/js/bottle3d.js` (après `npm install three esbuild`).

## Contenus « à valider »
Certains textes et données du cahier des charges doivent être confirmés par le client (signatures proposées, analyses, palmarès, certification, portraits longs…).
- Sur la version de test, ils sont affichés, entourés de pointillés rouges (la raison apparaît au survol).
- En production, ils sont **masqués automatiquement** tant qu'ils n'ont pas été cochés « Contenu vérifié » dans l'administration (Modifier le site → À valider).
- Liste complète des éléments à demander au client : `A-FOURNIR-PAR-LE-CLIENT.md`.

## Formulaires
- **Contact** (`/contact/`) et **Professionnels** (`/professionnels/`, avec société, pays, activité) : enregistrés dans Messages et envoyés par e-mail.
- **Demande de commande** (`/commander-en-ligne/`) : cuvées disponibles, quantités, retrait ou livraison. Enregistrée dans Demandes et envoyée par e-mail. Pas de paiement en ligne.
- Protection : question anti-spam, champ piège, délai minimum, limite d'envois, case de consentement RGPD.

## Réservation des visites
Calendrier Calendly du client, chargé seulement quand le visiteur clique sur « Afficher le calendrier » (aucun cookie Calendly avant). Lien direct de secours affiché à côté.

## Préproduction
- Tant que `env` n'est pas `'production'` dans `app/config.php`, le site demande aux moteurs de recherche de ne pas l'indexer et `robots.txt` bloque tout.
- Le bandeau « Préproduction » et les emplacements « Photo à fournir » ne s'affichent jamais en production ; un emplacement sans photo disparaît simplement.
- En préproduction, chaque emplacement photo encore vide affiche la photo de vignes `www/assets/img/vignes.webp` pour juger des visuels et des transitions. Elle n'apparaît jamais en production : les grands en-têtes sans photo y prennent un fond vert sombre.

## Mots en gras
- Dans l'administration, entourer un mot de `**doubles étoiles**` le met en gras (utile pour le référencement) ; `*une étoile*` le met en italique. Dans un titre, le gras s'affiche dans la police sans empattement.

## Logo
- Fichiers dans `www/assets/img/` : `logo-labuzan-480.webp` (fond clair), `logo-labuzan-clair-480.webp` (version ivoire pour fonds sombres), `logo-labuzan-240.webp` (en-tête), `favicon.png` (onglet du navigateur).

## Vérification de l'âge
- Fenêtre affichée à la première visite ; la réponse est retenue 30 jours dans le navigateur.
- Le contenu reste présent dans la page pour les moteurs de recherche.

## Administration
- Adresse : `/admin/` (aucun lien depuis le site).
- **Première configuration** : la page demande la clé d'installation, une adresse e-mail et un mot de passe de 12 caractères minimum, choisis par le client lui-même. Cette page disparaît ensuite.
- Connexion protégée (blocage progressif après 3 erreurs), mot de passe oublié par e-mail.
- **Modifier le site** : l'éditeur visuel. Le site s'affiche tel quel (sans animations) ; on choisit la page en haut, puis :
  - on clique sur un texte pour l'écrire directement dans la page (boutons G et I pour le gras et l'italique), ou on le modifie dans le panneau de droite, en français et en anglais ;
  - on clique sur une photo pour la remplacer ou la retirer ; l'onglet « Photos et fichiers » du panneau liste aussi les fiches PDF, les vues des bouteilles et les étiquettes ;
  - la recherche en haut retrouve n'importe quel texte ou photo du site et ouvre la bonne page ;
  - FR / EN bascule l'aperçu dans la langue, l'icône téléphone affiche la version mobile ;
  - tout est enregistré en **brouillon**, visible seulement dans l'éditeur. **Publier** met en ligne toutes les modifications d'un coup, **Tout annuler** revient à la version en ligne ;
  - la liste « À valider » regroupe les contenus à vérifier ; la case « Contenu vérifié, publiable » est dans le panneau de chaque texte.
- **Produits** : nom, château, prix, ordre et visibilité des cuvées.
- **Demandes** (demandes de commande), **Messages**, **Réseaux**, **Sécurité**.

### Changer de millésime
Dans Modifier le site, ouvrir la page de la cuvée, mettre à jour l'année et les informations du nouveau millésime, remplacer la photo de la bouteille et la fiche PDF dans l'onglet « Photos et fichiers », puis Publier.

### Donner le site au client
1. Mettez le site en ligne **sans** créer de mot de passe vous-même.
2. Transmettez au client, par un canal privé, la clé d'installation (`install_key` de `app/config.php`).
3. Il ouvre `/admin/`, saisit la clé, son e-mail et son mot de passe.

## Mise en ligne
Voir `DEPLOIEMENT.md` (OVH, étape par étape).

## Carte Google Maps
- Pages Visites (« Nous trouver ») et Contact. La carte se charge seulement si le visiteur a accepté Google Maps dans le bandeau cookies, ou s'il clique sur « Afficher la carte ».
- Sans réglage, elle utilise le lien d'intégration public de Google Maps. Pour passer par l'API officielle (Maps Embed API, gratuite), créer une clé sur console.cloud.google.com, la limiter au domaine du site, et la renseigner dans `app/config.php` : `'google_maps_key' => '...'`.

## Bandeau cookies
- Petit encart en bas à gauche, après la vérification de l’âge : Accepter, Refuser, Personnaliser (Calendly, Google Maps).
- Accepter affiche directement le calendrier et la carte. Le choix est gardé 6 mois et modifiable via « Gestion des cookies » dans le pied de page.

## Mise en ligne
Tout est expliqué pas à pas dans **DEPLOIEMENT.md** : site de test privé sur `nouveau.vignobles-labuzan.fr`, puis bascule le jour de la validation. `preparer-ovh.bat` prépare le dossier à envoyer par FTP (`a-envoyer-ovh`) avec la configuration OVH (`config-ovh.php`, jamais envoyé sur GitHub).

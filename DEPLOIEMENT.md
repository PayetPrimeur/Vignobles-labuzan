# Mise en ligne chez OVH — pas à pas

Le site s'installe **d'abord sur une adresse de test privée** (`nouveau.vignobles-labuzan.fr`), protégée par un mot de passe. Le client y fait toutes ses modifications dans l'administration pendant que l'ancien site WordPress reste en ligne. Le jour où il valide, on bascule l'adresse principale : rien n'est à refaire.

Prévoir environ 1 heure, plus jusqu'à 24 h d'attente pour l'adresse de test (DNS et certificat).

---

## Ce qu'il faut avant de commencer
- **Le projet à jour sur votre ordinateur** dans `C:\vignobles-labuzan` (récupéré avec Git, voir LISEZ-MOI).
- **FileZilla** (gratuit) : https://filezilla-project.org → « Download FileZilla Client ».
- **Un accès à l'espace client OVH du domaine.** Le plus simple : le client vous ajoute en *contact technique* (Espace client → en haut à droite, son nom → *Gestion des contacts* → *Modifier les contacts* de l'hébergement et du domaine, avec votre identifiant OVH). Sinon, faites-le avec lui, à côté de lui ou en partage d'écran.
- **Le mot de passe de l'adresse `contact@vignobles-labuzan.fr`**, à demander au client. Ne le changez pas vous-même : ses logiciels de messagerie et Calendly l'utilisent.

---

## Étape 1 — Repérer l'hébergement
1. Connectez-vous sur https://www.ovh.com/manager/
2. Menu du haut : **Web Cloud**, puis à gauche **Hébergements**, cliquez sur l'hébergement du client.
3. Onglet **Informations générales**, notez :
   - l'**offre** (Starter, Perso, Pro, Performance). Avec **Starter** (1 seul site), impossible d'ajouter l'adresse de test : il faut passer en Perso (bouton « Changer d'offre », sans rien perdre) ;
   - la **version PHP globale**. Si elle est **inférieure à 7.4**, arrêtez-vous et prévenez-moi : il faudra d'abord vérifier que le WordPress actuel supporte une version plus récente.
4. Onglet **Multisite** : vous voyez `vignobles-labuzan.fr` et `www.vignobles-labuzan.fr` avec leur **dossier racine**, en général `www`. C'est là qu'est le WordPress : **n'y touchez pas**.

> Si le domaine n'apparaît dans aucun hébergement OVH (WordPress hébergé ailleurs), envoyez-moi une capture : la méthode change un peu.

## Étape 2 — Créer la base de données
1. Onglet **Bases de données** → **Créer une base de données**.
2. Choisissez **MySQL**, la version la plus récente proposée (8.0).
3. Choisissez un **nom d'utilisateur** (ex. `labuzan`) et un **mot de passe** (OVH impose majuscule, minuscule, chiffre, 8 à 30 caractères). Notez-les.
4. Validez, attendez quelques minutes que la ligne apparaisse, puis notez :
   - le **serveur** (adresse finissant par `.mysql.db`) ;
   - le **nom de la base** ;
   - l'**utilisateur**.

> Si OVH refuse d'en créer une (quota atteint, ou offre Starter qui n'en a qu'une), utilisez la base du WordPress (les identifiants sont dans le fichier `wp-config.php` du WordPress, lignes `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`). Le nouveau site crée ses propres tables (`admin`, `products`, `orders`…), qui ne touchent pas à celles de WordPress (`wp_…`).

## Étape 3 — Créer l'adresse de test
1. Onglet **Multisite** → **Ajouter un domaine ou sous-domaine**.
2. Choisissez **Ajouter un domaine enregistré chez OVHcloud** → sélectionnez `vignobles-labuzan.fr`.
3. Écran suivant :
   - **Sous-domaine** : `nouveau` ;
   - **Dossier racine** : `labuzan/www` (exactement) ;
   - cochez **SSL** ;
   - si OVH le propose, cochez **Modifier la zone DNS** ;
   - ne cochez **pas** « Créer également le sous-domaine www ».
4. Validez. La ligne `nouveau.vignobles-labuzan.fr` apparaît en quelques minutes.
5. Toujours dans **Multisite**, si la colonne SSL indique « À générer », allez dans **Informations générales** → **Certificat SSL** → **…** → **Regénérer le certificat SSL**. Comptez jusqu'à 24 h.

## Étape 4 — Préparer la configuration sur votre ordinateur
1. Dans `C:\vignobles-labuzan`, double-cliquez sur **preparer-ovh.bat**.
2. **La première fois**, la fenêtre noire affiche :
   - la **clé d'installation** : gardez-la précieusement, elle sert au diagnostic et à la création du compte admin par le client ;
   - le **mot de passe du site de test** : c'est celui que vous et le client taperez pour voir le site.

   Le Bloc-notes s'ouvre sur `config-ovh.php`.
3. Dans le Bloc-notes, remplacez chaque `A-REMPLIR` (5 endroits), **en gardant les apostrophes** :
   - bloc `'db'` : serveur, nom de base, utilisateur, mot de passe de l'étape 2 ;
   - bloc `'mail'` → `'pass'` : mot de passe de `contact@vignobles-labuzan.fr`.

   Laissez tout le reste. Enregistrez (Ctrl + S) et fermez.
   Le mot de passe de contact@ est inconnu pour l'instant ? Laissez ce `A-REMPLIR` : le site marche, seuls les e-mails ne partent pas (les messages et demandes restent visibles dans l'admin). Complétez-le plus tard.
4. Relancez **preparer-ovh.bat**. Il doit afficher « Dossier pret : a-envoyer-ovh » : la configuration est correcte.

> `config-ovh.php` contient des mots de passe : il reste sur votre ordinateur et n'est jamais envoyé sur GitHub.

## Étape 5 — Brancher l'envoi automatique (à faire une seule fois)
Ensuite, chaque modification poussée sur GitHub part toute seule sur le site de test, en une à deux minutes. Plus de FileZilla.

1. **Identifiants FTP** : hébergement OVH → onglet **FTP-SSH**. Notez le **serveur FTP** (`ftp.clusterXXX.hosting.ovh.net`) et le **login FTP**. Mot de passe inconnu ? Dans le tableau, **…** → **Modifier le mot de passe** (ça ne touche pas au WordPress).
2. Sur https://github.com/PayetPrimeur/Vignobles-labuzan : **Settings** → à gauche **Secrets and variables** → **Actions** → bouton vert **New repository secret**. Créez ces 4 secrets (le nom exactement, puis la valeur, puis **Add secret**) :

   | Nom | Valeur |
   |---|---|
   | `FTP_SERVER` | le serveur FTP, ex. `ftp.cluster0XX.hosting.ovh.net` |
   | `FTP_USERNAME` | le login FTP |
   | `FTP_PASSWORD` | le mot de passe FTP |
   | `OVH_CONFIG` | **tout** le contenu de `config-ovh.php` (Bloc-notes → Ctrl + A → Ctrl + C → coller) |

   GitHub garde ces valeurs chiffrées : personne ne peut les relire, même pas moi.
3. Onglet **Actions** du dépôt → **Mise en ligne OVH (site de test)** → **Run workflow** → **Run workflow**. Au bout d'une à deux minutes, une coche verte apparaît. Croix rouge : cliquez dessus, faites une capture et envoyez-la-moi.

Sur le serveur, le dossier `labuzan` contient alors `app`, `bin`, `storage`, `www` et `config.php`, à côté de l'ancien `www` du WordPress, qui n'est pas touché.

> Les photos envoyées par le client (`www/uploads`), sa base de données et les journaux ne sont jamais écrasés ni supprimés par l'envoi automatique.

> Si vous modifiez `config-ovh.php` plus tard, recopiez son contenu dans le secret `OVH_CONFIG` (bouton crayon).

<details><summary>Sans GitHub : envoi manuel avec FileZilla (secours)</summary>

1. Dans FileZilla, barre du haut : Hôte (le serveur FTP), Identifiant, Mot de passe, Port `21`, puis **Connexion rapide**. Acceptez le certificat si demandé.
2. À droite (le serveur), créez si besoin le dossier `labuzan` et entrez dedans.
3. À gauche, ouvrez `C:\vignobles-labuzan\a-envoyer-ovh` (créé par `preparer-ovh.bat`), sélectionnez tout son contenu et glissez-le à droite. Choisissez **Écraser** si on vous le demande.
</details>

## Étape 6 — Vérifier
1. Ouvrez https://nouveau.vignobles-labuzan.fr : la page « Site en préparation » demande le mot de passe du site de test.
2. Puis ouvrez `https://nouveau.vignobles-labuzan.fr/check.php?key=VOTRE_CLE` (la clé d'installation). Tout doit être **vert** :
   - la version de PHP doit être 8.3, grâce au fichier `.ovhconfig` envoyé dans `www` ;
   - la base de données doit être connectée ;
   - les dossiers doivent être accessibles en écriture ;
   - la connexion doit être en HTTPS (sinon, le certificat de l’étape 3 n’est pas encore prêt).
3. Ajoutez `&testmail=1` à la fin de l'adresse : un e-mail de test part vers contact@. Vérifiez qu'il arrive (et les indésirables).
4. Parcourez le site : accueil, châteaux, une page vin, la frise, le formulaire de contact.

En cas de point rouge, faites une capture et envoyez-la-moi. Les erreurs détaillées sont aussi dans `/labuzan/storage/logs/php.log`.

## Étape 7 — Le client prend la main
1. Envoyez au client :
   - l'adresse `https://nouveau.vignobles-labuzan.fr/admin/` ;
   - le **mot de passe du site de test** ;
   - par **téléphone** (pas par e-mail), la **clé d'installation**.
2. Il crée lui-même son compte (e-mail + mot de passe). **Ne le créez pas à sa place.**
3. Il peut ensuite :
   - corriger les textes, puis cocher « Contenu vérifié, publiable » pour chaque contenu « À valider » (entouré en rouge sur le site de test ; la liste complète est dans « Modifier le site » → « À valider ») puis cliquer sur « Publier » ;
   - ajouter ses photos et ses photos de bouteilles détourées, et déposer les fiches techniques PDF ;
   - gérer ses produits.

**Pendant la phase de test, prévenez-le :**
- les formulaires envoient de **vrais e-mails** sur contact@ ;
- le calendrier de réservation est le **vrai Calendly** : une réservation de test bloque un vrai créneau et doit être annulée.

## Mettre à jour le site de test après mes modifications
Rien à faire : chaque modification poussée sur GitHub est envoyée automatiquement sur `nouveau.vignobles-labuzan.fr` (suivi dans l'onglet **Actions** du dépôt).

Les textes, photos et produits du client ne sont jamais écrasés : ils sont dans la base de données et dans `www/uploads`, que l'envoi ne touche pas.

---

## Le jour de la mise en ligne (après validation et paiement)
0. **Couper l'envoi automatique** avant tout : GitHub → **Actions** → **Mise en ligne OVH (site de test)** → **…** en haut à droite → **Disable workflow**. Sinon le prochain envoi remettrait la configuration du site de test sur le site en ligne. On décidera ensemble comment publier les mises à jour en production.
1. **Sauvegarder WordPress** : dans FileZilla, téléchargez le dossier `www` du serveur sur votre ordinateur. Dans OVH → **Bases de données** → **…** sur la base WordPress → **Créer une sauvegarde**.
2. **Passer le site en production** : ouvrez `config-ovh.php` dans le Bloc-notes et modifiez :
   - `'env' => 'production',`
   - `'site_url' => 'https://www.vignobles-labuzan.fr',`
   - le bloc `'legal'` : raison sociale, forme, SIREN, etc. (fournis par le client).

   Enregistrez, lancez **preparer-ovh.bat**, puis envoyez **uniquement** `config.php` dans `labuzan` avec FileZilla.
3. **Basculer l'adresse principale** : onglet **Multisite** → **…** sur `vignobles-labuzan.fr` → **Modifier le domaine** → dossier racine `labuzan/www` → valider. Faites de même pour `www.vignobles-labuzan.fr`. La bascule prend quelques minutes.
4. **Vérifier** :
   - https://www.vignobles-labuzan.fr affiche le nouveau site, sans mot de passe ni badge « Préproduction » ;
   - les anciennes adresses redirigent : `/les-origines/`, `/contact-visites/`, `/credits-et-mentions-legales/`… (liste dans `app/redirects.php`) ;
   - `/robots.txt` et `/sitemap.xml` répondent.
5. **Après** :
   - déclarez le site dans Google Search Console et envoyez `/sitemap.xml` ;
   - mettez à jour la fiche Google Business (lien, horaires) ;
   - au bout de quelques semaines, l'adresse `nouveau.` peut être supprimée du Multisite.

**Retour en arrière** en cas de souci : remettez le dossier racine `www` sur les deux lignes du Multisite. Le WordPress revient immédiatement, il n'a jamais été modifié.

---

## Sécurité
- Ne communiquez jamais `config-ovh.php` ni la clé d'installation par e-mail.
- `check.php` exige la clé : il peut rester en place, ou être supprimé de `labuzan/www` après la mise en ligne.
- Le dossier `labuzan` (hors `www`) n'est pas accessible depuis Internet : la configuration et les journaux y sont à l'abri.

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
| Nos vins | `/nos-vins/` |
| Fiche d'une cuvée | `/nos-vins/gravieres-grand-vin-rouge/`, `/nos-vins/gravieres-grand-vin-blanc/`, `/nos-vins/la-grave-singalier/`, `/nos-vins/gravea/`, `/nos-vins/martignac-rouge/`, `/nos-vins/martignac-blanc/` |
| Visites & dégustations | `/visites-degustations/` |
| Acheter nos vins | `/acheter-nos-vins/` |
| Professionnels | `/professionnels/` |
| Contact | `/contact/` |
| Mentions légales / Confidentialité | `/mentions-legales/`, `/confidentialite/` |

Une adresse sans « / » final est redirigée vers la bonne. La version anglaise (`/en/...`) est prévue : elle s'active avec `'english' => true` dans `app/config.php` une fois les traductions prêtes.

## Où modifier quoi
- Coordonnées, horaires du caveau, lien de réservation : `app/site.php`
- Les six cuvées (nom, château, couleur, appellation, signature, millésime) : `app/wines.php`
- Titres et descriptions pour Google : `app/seo.php`
- Couleurs et typographies : début de `www/css/style.css` (bloc `:root`)
- Polices (Instrument Serif, Instrument Sans, Crimson Pro) : hébergées dans `www/assets/fonts`, aucun appel à Google.

## Préproduction
- Tant que `env` n'est pas `'production'` dans `app/config.php`, le site demande aux moteurs de recherche de ne pas l'indexer et `robots.txt` bloque tout.
- Les encadrés pointillés « Préproduction » et les emplacements « Photo à fournir » ne s'affichent jamais en production.

## Vérification de l'âge
- Fenêtre affichée à la première visite ; la réponse est retenue 30 jours dans le navigateur.
- Le contenu reste présent dans la page pour les moteurs de recherche.

## Administration
- Adresse : `/admin/` (aucun lien depuis le site).
- **Première configuration** : la page demande la clé d'installation, une adresse e-mail et un mot de passe de 12 caractères minimum, choisis par le client lui-même. Cette page disparaît ensuite.
- Connexion protégée (blocage progressif après 3 erreurs), mot de passe oublié par e-mail, rubrique Sécurité, Réseaux sociaux, Messages du formulaire de contact.

### Donner le site au client
1. Mettez le site en ligne **sans** créer de mot de passe vous-même.
2. Transmettez au client, par un canal privé, la clé d'installation (`install_key` de `app/config.php`).
3. Il ouvre `/admin/`, saisit la clé, son e-mail et son mot de passe.

## À régler avant la mise en ligne
- `site_url` : l'adresse publique du site.
- `env` à `'production'`.
- Bloc `db` (MySQL OVH) et bloc `mail` (SMTP OVH).
- Bloc `legal` : raison sociale, forme, capital, SIREN, RCS, TVA, directeur de la publication. Tant qu'un champ est vide, la page affiche « à compléter ».

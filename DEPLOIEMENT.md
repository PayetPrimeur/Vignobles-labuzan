# Mise en ligne chez OVH (hébergement Perso ou supérieur)

À faire **uniquement après validation du client**.

## 1. Côté client (espace client OVH)
1. Hébergement web (offre Perso minimum, PHP 8.1 ou plus) et domaine `vignobles-labuzan.fr` (conserver le domaine actuel).
2. Ajouter le développeur comme **contact technique**.
3. Si l'ancien site WordPress est hébergé ailleurs : noter où, pour basculer le domaine le jour J sans coupure.

## 2. Préparer l'hébergement
1. **PHP** : Multisite → version PHP 8.2 ou plus récente, dossier racine `www`.
2. **Base de données** : Bases de données → créer une base MySQL. Noter le serveur (`xxxxx.mysql.db`), le nom, l'utilisateur et le mot de passe.
3. **Adresse e-mail** : vérifier que `contact@vignobles-labuzan.fr` existe (elle est déjà reliée à Calendly) et noter son mot de passe pour l'envoi des e-mails du site.
4. **SSL** : activer le certificat gratuit (Let's Encrypt) sur le domaine.

## 3. Envoyer les fichiers (FTP, par exemple avec FileZilla)
- Le contenu du dossier `www/` du projet va dans le dossier `www/` de l'hébergement.
- Les dossiers `app/`, `storage/` et `bin/` vont **à côté** de `www/` (au même niveau), jamais dedans.
- Ne pas envoyer : `demarrer.bat`, `dev-router.php`, `storage/dev.sqlite`, le dossier `src/`, les fichiers `.md`.

## 4. Configurer `app/config.php` (créé sur votre ordinateur avec `php bin/init.php`, puis envoyé)
- `'env' => 'production'`
- `'site_url' => 'https://www.vignobles-labuzan.fr'`
- `'english' => true` (ou `false` si la traduction n'est pas validée)
- Bloc `db` : remplacer par le bloc MySQL (voir les commentaires du fichier).
- Bloc `mail` : remplacer par le bloc SMTP OVH (`ssl0.ovh.net`, port 465, adresse `contact@vignobles-labuzan.fr`).
- Bloc `legal` : raison sociale, forme, capital, SIREN, RCS, TVA, directeur de la publication.
- Garder la `install_key` secrète.

## 5. Vérifier
1. Ouvrir `https://www.vignobles-labuzan.fr/check.php?key=CLE` : tout doit être vert. Cliquer sur le test d'envoi d'e-mail (`&testmail=1`).
2. Ouvrir `/admin/` : **ne pas créer le compte soi-même**. Transmettre la clé d'installation au client par téléphone ; il choisit lui-même son e-mail et son mot de passe.
3. Tester : formulaire de contact, demande de commande, formulaire professionnel, affichage du calendrier Calendly (réservation, annulation, synchronisation de l'agenda).
4. Vérifier les anciennes adresses (elles doivent rediriger) : `/les-origines/`, `/contact-visites/`, `/chateau-du-barrailh/`, `/credits-et-mentions-legales/`, etc. La liste est dans `app/redirects.php`.
5. Vérifier `/robots.txt` et `/sitemap.xml`.
6. Supprimer `www/check.php` une fois tout validé (ou la laisser : elle exige la clé).

## 6. Après la mise en ligne
- Google Search Console et Bing Webmaster Tools : déclarer le site et envoyer `/sitemap.xml`.
- Mettre à jour la fiche Google Business (adresse, horaires, lien du site) pour qu'elle corresponde au site.
- Liens depuis l'office de tourisme, le syndicat des Graves, le CIVB, Gironde Tourisme.
- Suivi mensuel : impressions, clics, réservations, demandes.

## Retour en arrière
Garder une copie de l'ancien site WordPress (fichiers et base) jusqu'à validation complète. En cas de problème, il suffit de repointer le domaine vers l'ancien hébergement.

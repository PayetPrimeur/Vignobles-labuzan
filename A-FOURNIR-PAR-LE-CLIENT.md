# Informations à fournir ou à valider par le client

Document interne : jamais publié sur le site (les fichiers à la racine du projet ne sont pas en ligne).

Tous les contenus « à valider » sont visibles sur la version de test (soulignés en pointillés rouges, raison au survol) et **masqués automatiquement en production** tant qu'ils ne sont pas cochés « Contenu vérifié » dans l'administration (*Modifier le site → À valider*).

## Photos (à déposer dans *Modifier le site*, en cliquant sur la photo ou dans l'onglet « Photos et fichiers »)
- Logo Labuzan en haute définition, logos des deux châteaux
- Grandes photos paysage (format horizontal, au moins 2400 px de large) pour les en-têtes de page : Notre histoire, chaque château, Visites, Acheter, Professionnels, Contact, et le fond des bandeaux « Réserver une visite ». Tant qu'elles manquent, la version de test affiche une photo de vignes provisoire ; en production, un fond vert sombre la remplace.
- Les quatre vignerons ensemble ; Raphaël au chai à barriques ; Mathis dans les vignes ; une archive familiale
- Sols, graves, argile bleue (idéalement une photo de fosse pédologique à Martignac)
- Chai, barriques, vinification intégrale de Gravéa
- Une dégustation réelle au domaine (grand fond du bloc visite de l'accueil)
- Six photos de bouteilles du millésime exact
- Macaron Ambassadeur de Graves (si le droit d'usage est confirmé) et preuves des médailles

## Fiches techniques (PDF FR et EN)
- La Grave Singalier 2023, Gravéa 2022, Château Martignac Blanc 2025 : fiches attendues
- Les fiches existantes : contrôler les coordonnées et signatures avant de les mettre en ligne
- Limite d'envoi : vérifier la taille maximale acceptée par l'hébergement (`check.php`). Les fiches actuelles font environ 2 Mo.

## Données des vins
- Disponibilité réelle des six millésimes (case « Millésime disponible à la vente »)
- Gravières Grand Vin Rouge 2022 : protocole d'élevage contradictoire (fiche : 1/3 de barriques neuves ; présentation KEDGE : staves et barriques de 1 à 3 ans)
- Analyses identiques entre Gravières Rouge 2022 et Martignac Rouge 2022, et convention d'acidité : à contrôler
- Palmarès Martignac complet (Bruxelles 2024 cité dans la présentation KEDGE) et années Ambassadeur de Graves (sélection ou millésime)
- Certification HVE4 : validité actuelle du certificat
- Données climatiques : sources
- Citations littéraires : attribution et texte exact ; celle de Gravéa 2022 est provisoire
- Signatures et accroches proposées : Gravières Blanc, La Grave Singalier, Martignac Rouge, Martignac Blanc
- Gravéa : appellation exacte sur l'étiquette ; accords proposés
- La Grave Singalier : commercialisation du 2023, vinification, élevage, service, garde
- Martignac Blanc : millésime commercialisé (2023 ou 2025), protocole (staves, chauffe, bâtonnage), dégustation, service, garde, accords, analyses
- Production par cuvée : publication facultative, à confirmer

## Histoire
- Date de l'acquisition du Château du Barrailh par Bernard et Nicole
- Historique de la sélection Ambassadeur de Graves
- Portraits longs de Raphaël et Mathis, manifeste commun : à valider par les deux frères

## Pages pratiques (textes proposés, à valider)
- Visites : déroulé, accessibilité, stationnement ; vérifier l'essai Calendly, les rappels J-1 et les remerciements J+1, le lien vers les avis Google
- Acheter : minimum de commande, frais et zones de livraison, tarifs (PDF éventuel) ; aucun tarif professionnel public
- Professionnels et Contact : textes d'introduction

## Administratif
- Mentions légales : raison sociale, forme, capital, SIREN, RCS, TVA, directeur de la publication
- Adresses officielles Instagram et Facebook (à saisir dans *Réseaux*)
- Traduction anglaise : relecture de l'ensemble
- Anciennes adresses du site WordPress : vérifier les redirections proposées dans `app/redirects.php`

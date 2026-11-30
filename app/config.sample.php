<?php
// Configuration du site. Ce fichier est un modèle : « php bin/init.php » en crée une copie (app/config.php)
// avec une clé d'installation aléatoire. Ne mettez JAMAIS app/config.php dans un dépôt public.
return [
    // 'dev' sur votre ordinateur, 'preprod' sur un hébergement de test, 'production' en ligne.
    // Hors 'production', le site demande aux moteurs de recherche de ne pas l'indexer.
    'env' => 'dev',

    // Mot de passe d'accès au site de test (hors 'production' uniquement). Laisser vide pour ne rien demander.
    'preprod_password' => '',

    // Clé Google Maps Embed API (console.cloud.google.com, API « Maps Embed API », clé limitée au domaine du site).
    // Laisser vide : la carte s'affiche quand même, via le lien d'intégration public de Google Maps.
    'google_maps_key' => '',

    // Version anglaise (/en/...) : mettre false pour la masquer.
    'english' => true,

    // Adresse qui reçoit les messages du formulaire de contact
    'contact_email' => 'contact@vignobles-labuzan.fr',
    // 'contact_to' => 'autre-adresse@exemple.fr',

    // Base de données. En local : SQLite (aucune installation). En ligne (OVH) : MySQL, voir le bloc ci-dessous.
    'db' => [
        'driver' => 'sqlite',
        'path'   => __DIR__ . '/../storage/dev.sqlite',
    ],
    /* En ligne, remplacez le bloc 'db' par :
    'db' => [
        'driver' => 'mysql',
        'host'   => 'xxxxx.mysql.db',   // fourni par OVH à la création de la base
        'name'   => 'xxxxx',
        'user'   => 'xxxxx',
        'pass'   => 'xxxxx',
    ],
    */

    // Adresse publique du site, utilisée dans les liens envoyés par e-mail et le référencement (OBLIGATOIRE en ligne), sans « / » final
    'site_url' => 'http://localhost:8001',

    // À mettre à true UNIQUEMENT si l'hébergeur place le site derrière un proxy qui renseigne X-Forwarded-For
    'trust_proxy' => false,

    // E-mails. 'log' = écrits dans storage/logs/mail.log (local, rien ne part).
    'mail' => ['driver' => 'log'],
    /* En ligne :
    'mail' => [
        'driver'     => 'smtp',
        'host'       => 'ssl0.ovh.net',
        'port'       => 465,
        'encryption' => 'ssl',
        'user'       => 'contact@vignobles-labuzan.fr',
        'pass'       => 'mot de passe de cette adresse e-mail',
        'from'       => 'contact@vignobles-labuzan.fr',
        'from_name'  => 'Vignobles Labuzan',
    ],
    */

    // Mentions légales : à compléter avec les informations réelles de l'entreprise (laisser '' tant qu'elles ne sont pas confirmées).
    'legal' => [
        'company'   => '',   // raison sociale (par défaut : Vignobles Labuzan)
        'form'      => '',   // forme juridique (SAS, SCEA, EARL, …)
        'capital'   => '',   // capital social
        'address'   => '',   // siège social (par défaut : adresse de la propriété)
        'siren'     => '',
        'rcs'       => '',
        'vat'       => '',   // TVA intracommunautaire
        'director'  => '',   // directeur de la publication
        'dpo_email' => '',   // e-mail pour les demandes RGPD (par défaut : contact_email)
    ],

    // Clé d'installation : protège la page de diagnostic (/check.php) et la première configuration de l'administration
    'install_key' => '__INSTALL_KEY__',
];

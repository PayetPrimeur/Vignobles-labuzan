<?php partial('page_head', [
    'eyebrow' => t('Erreur 404', 'Error 404'),
    'h1'      => t('Page <em>introuvable.</em>', 'Page <em>not found.</em>'),
    'lead'    => t('Cette page n’existe pas ou a été déplacée.', 'This page does not exist or has been moved.'),
    'ctas'    => [[t('Retour à l’accueil', 'Back to home'), url('home')], [t('Nos vins', 'Our wines'), url('gravieres') . '#cuvees']],
]); ?>

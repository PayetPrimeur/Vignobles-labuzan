<?php partial('page_head', [
    'eyebrow'   => t('Notre propriété historique', 'Our historic estate'),
    'h1'        => 'Château <em>des Gravières</em>',
    'lead_slot' => 'gravieres.signature',
    'sub_slot'  => 'gravieres.intro',
    'ctas'      => [[t('Voir nos cuvées', 'See our wines'), '#cuvees'], [t('Visiter la propriété', 'Visit the estate'), url('visites') . '#reserver']],
    'bg'        => 'gravieres-hero',
    'ghost'     => 'Graves',
]); ?>

<?php partial('showcase', ['chateau' => 'gravieres']); ?>

<?php partial('story', [
    'eyebrow' => t('La propriété', 'The estate'),
    'title'   => t('<strong>Notre</strong> <em>savoir-faire.</em>', '<strong>Our</strong> <em>craft.</em>'),
    'slot'    => 'gravieres-chai',
    'alt'     => t('Le chai à barriques du Château des Gravières', 'The barrel cellar at Château des Gravières'),
    'ghost'   => 'Portets',
    'items'   => [['gravieres.origine_title', 'gravieres.origine'], ['gravieres.terroir_title', 'gravieres.terroir'], ['gravieres.chai_title', 'gravieres.chai']],
]); ?>

<?php partial('cta_band', [
    'title' => t('Découvrez nos vins <em>là où ils prennent vie.</em>', 'Discover our wines <em>where they come to life.</em>'),
    'text'  => t('Visite et dégustation gratuites, privatives, en français ou en anglais.', 'Free private visit and tasting, in French or English.'),
    'ctas'  => [[t('Réserver une visite gratuite', 'Book a free visit'), url('visites') . '#reserver'], [t('Commander en ligne', 'Order online'), url('acheter')]],
]); ?>

<?php partial('faq', ['slot' => 'gravieres.faq']); ?>

<?php partial('other_chateau', ['chateau' => 'gravieres']); ?>

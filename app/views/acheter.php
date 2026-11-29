<?php partial('page_head', [
    'eyebrow' => t('Acheter nos vins', 'Buy our wines'),
    'h1'      => t('Acheter nos vins <em>directement à la propriété.</em>', 'Buy our wines <em>directly at the estate.</em>'),
    'lead'    => t('Retrouvez nos cuvées directement à la propriété. Pour connaître nos tarifs, les disponibilités et les modalités de livraison, contactez-nous.', 'Find our wines directly at the estate. For prices, availability and delivery terms, please contact us.'),
    'ctas'    => [[t('Demander nos tarifs', 'Ask for our prices'), url('contact')], [t('Nous contacter', 'Contact us'), url('contact')]],
]); ?>
<?php partial('todo', ['step' => 'étape 6', 'items' => ['Six cartes bouteilles avec le millésime réellement disponible', 'Formulaire de demande de commande envoyé par e-mail (cuvées, quantités, retrait ou livraison)']]); ?>

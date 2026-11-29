<?php partial('page_head', [
    'eyebrow' => t('Notre propriété historique', 'Our historic estate'),
    'h1'      => 'Château des Gravières',
    'lead'    => t('Le berceau de notre histoire familiale.', 'Where our family story began.'),
    'sub'     => t('Une propriété, huit générations de vignerons et un savoir-faire transmis depuis 1847 au cœur du vignoble des Graves.', 'One estate, eight generations of winegrowers and know-how handed down since 1847 in the heart of the Graves.'),
    'ctas'    => [[t('Découvrir nos cuvées', 'Discover our wines'), '#cuvees'], [t('Visiter la propriété', 'Visit the estate'), url('visites')]],
]); ?>
<?php partial('todo', ['step' => 'étape 4', 'items' => ['Là où tout a commencé, terroir, de la vigne à la bouteille', 'Les quatre cuvées du Château des Gravières, FAQ']]); ?>

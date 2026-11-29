<?php partial('page_head', [
    'eyebrow' => t('Visites & dégustations', 'Visits & tastings'),
    'h1'      => t('Visites et dégustations <em>gratuites dans les Graves.</em>', 'Free visits and tastings <em>in the Graves.</em>'),
    'lead'    => t('Venez découvrir notre propriété familiale à Portets. Nous vous accueillons sur réservation pour une visite privative et une dégustation de nos vins, en français ou en anglais. Chaque créneau est réservé à votre groupe.', 'Come and discover our family estate in Portets. We welcome you by reservation for a private visit and a tasting of our wines, in French or English. Each slot is reserved for your group alone.'),
]); ?>
<section class="shell facts reveal" id="reserver">
  <dl>
    <div><dt><?= e(t('Tarif', 'Price')) ?></dt><dd><?= e(t('Gratuit', 'Free')) ?></dd></div>
    <div><dt><?= e(t('Durée', 'Length')) ?></dt><dd><?= e(t('Environ 1 h', 'About 1 hour')) ?></dd></div>
    <div><dt><?= e(t('Groupe', 'Group')) ?></dt><dd><?= e(t('1 à 20 personnes', '1 to 20 people')) ?></dd></div>
    <div><dt><?= e(t('Langues', 'Languages')) ?></dt><dd><?= e(t('Français, anglais', 'French, English')) ?></dd></div>
  </dl>
  <p><a class="btn btn-solid" href="<?= e(site('calendly')) ?>" target="_blank" rel="noopener"><?= e(t('Réserver une visite gratuite', 'Book a free visit')) ?></a></p>
</section>
<?php partial('todo', ['step' => 'étape 7', 'items' => ['Calendrier Calendly intégré (chargé au clic), lien direct de secours', 'Déroulé de la visite, accès et stationnement, FAQ']]); ?>

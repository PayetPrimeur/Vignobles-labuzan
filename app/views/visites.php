<?php partial('page_head', [
    'eyebrow'   => t('Visites & dégustations', 'Visits & tastings'),
    'h1'        => t('Visites et dégustations <em>gratuites dans les Graves.</em>', 'Free visits and tastings <em>in the Graves.</em>'),
    'sub_slot'  => 'visites.intro',
]); ?>

<section class="shell facts reveal">
  <dl>
    <div><dt><?= e(t('Tarif', 'Price')) ?></dt><dd><?= e(t('Gratuit', 'Free')) ?></dd></div>
    <div><dt><?= e(t('Durée', 'Length')) ?></dt><dd><?= e(t('Environ 1 h', 'About 1 hour')) ?></dd></div>
    <div><dt><?= e(t('Groupe', 'Group')) ?></dt><dd><?= e(t('1 à 20 personnes', '1 to 20 people')) ?></dd></div>
    <div><dt><?= e(t('Langues', 'Languages')) ?></dt><dd><?= e(t('Français, anglais', 'French, English')) ?></dd></div>
  </dl>
</section>

<section class="booking" id="reserver">
  <div class="shell booking-in">
    <div class="booking-copy">
      <?php partial('sec_head', ['eyebrow' => t('Réservation', 'Booking'), 'title' => t('Choisissez <em>votre créneau.</em>', 'Choose <em>your slot.</em>')]); ?>
      <p class="reveal"><?= e(t('Chaque créneau est réservé à un seul groupe. Indiquez le nombre de participants et la langue souhaitée lors de la réservation : vous recevez aussitôt une confirmation par e-mail.', 'Each slot is reserved for a single group. Give the number of guests and your preferred language when booking: you will receive a confirmation email straight away.')) ?></p>
      <p class="reveal muted"><?= e(t('Vous préférez nous appeler ?', 'Would you rather call us?')) ?> <a class="lnk" href="<?= e(phone_href(site('phone'))) ?>"><?= e(site('phone')) ?></a></p>
    </div>
    <div class="cal reveal" data-cal="<?= e(site('calendly') . '?hide_gdpr_banner=1&locale=' . lang()) ?>">
      <div class="cal-ph">
        <p><?= e(t('Le calendrier de réservation est fourni par Calendly. En l’affichant, vous acceptez que Calendly dépose les cookies nécessaires à son fonctionnement.', 'The booking calendar is provided by Calendly. By displaying it, you accept the cookies Calendly needs to work.')) ?></p>
        <button type="button" class="btn btn-solid" data-cal-load><?= e(t('Afficher le calendrier', 'Show the calendar')) ?></button>
        <a class="lnk" href="<?= e(site('calendly')) ?>" target="_blank" rel="noopener"><?= e(t('Ou ouvrir le calendrier dans un nouvel onglet', 'Or open the calendar in a new tab')) ?></a>
      </div>
    </div>
  </div>
</section>

<?php if ($steps = c_lines('visites.deroule')): ?>
<section class="split">
  <div class="shell split-in">
    <div class="split-media reveal">
      <?php partial('photo', ['slot' => 'visites-photo', 'alt' => t('Dégustation au domaine', 'Tasting at the estate'), 'label' => t('Dégustation réelle au domaine', 'Real tasting at the estate'), 'ratio' => '4/5']); ?>
    </div>
    <div class="split-copy">
      <?php partial('sec_head', ['eyebrow' => t('Déroulé', 'What to expect'), 'title' => t('Une heure <em>en famille.</em>', 'An hour <em>with the family.</em>')]); ?>
      <ol <?= c_wrap_attrs('visites.deroule', 'steps reveal') ?>><?php foreach ($steps as $st): ?><li><?= e($st) ?></li><?php endforeach ?></ol>
    </div>
  </div>
</section>
<?php endif ?>

<section class="text-block text-alt">
  <div class="shell narrow">
    <?php partial('sec_head', ['eyebrow' => t('Venir', 'Getting here'), 'title' => t('Nous <em>trouver.</em>', 'Find <em>us.</em>')]); ?>
    <address class="reveal"><strong><?= e(site('name')) ?></strong><br><?= e(site('street')) ?><br><?= e(site('zip') . ' ' . site('city')) ?></address>
    <?= cp('visites.pratique', ['class' => 'prose reveal']) ?>
    <p class="reveal"><a class="btn" href="<?= e(maps_url()) ?>" target="_blank" rel="noopener"><?= e(t('Itinéraire', 'Directions')) ?></a></p>
  </div>
</section>

<?php partial('faq', ['slot' => 'visites.faq']); ?>

<?php $hours = cellar_hours(); ?>
<?php partial('page_head', [
    'eyebrow'   => t('Contact', 'Contact'),
    'h1'        => t('<strong>Nous contacter</strong> <em>à Portets.</em>', '<strong>Contact us</strong> <em>in Portets.</em>'),
    'lead_slot' => 'contact.intro',
    'bg'        => 'contact-hero',
    'short'    => true,
    'ghost'     => 'Portets',
    'ctas'      => [[t('Nous écrire', 'Write to us'), '#formulaire'], [t('Réserver une visite gratuite', 'Book a free visit'), url('visites') . '#reserver']],
]); ?>
<section class="shell contact-grid">
  <div class="contact-info reveal">
    <h2><?= e(t('Coordonnées', 'Details')) ?></h2>
    <address>
      <strong><?= e(site('name')) ?></strong><br>
      <?= e(site('street')) ?><br><?= e(site('zip') . ' ' . site('city') . ', ' . site('country')) ?>
    </address>
    <p><a class="lnk" href="<?= e(phone_href(site('phone'))) ?>"><?= e(site('phone')) ?></a><br>
       <a class="lnk" href="mailto:<?= e(site('email')) ?>"><?= e(site('email')) ?></a></p>
    <p><a class="lnk" href="<?= e(maps_url()) ?>" target="_blank" rel="noopener"><?= e(t('Itinéraire', 'Directions')) ?></a></p>
    <h2><?= e(t('Caveau', 'Cellar door')) ?></h2>
    <p><?= e($hours['days']) ?><br><?= e($hours['slots']) ?><br><span class="muted"><?= e($hours['note']) ?></span></p>
    <p><a class="btn" href="<?= e(url('visites')) ?>#reserver"><?= e(t('Réserver une visite gratuite', 'Book a free visit')) ?></a></p>
    <?= social_render('social-inline') ?>
  </div>
  <div class="contact-form reveal" id="formulaire">
    <h2><?= e(t('Écrivez-nous', 'Write to us')) ?></h2>
    <?php require __DIR__ . '/_contact_form.php'; ?>
  </div>
</section>

<section class="find find-contact" id="acces">
  <div class="shell">
    <?php partial('map', ['class' => 'map-wide']); ?>
  </div>
</section>

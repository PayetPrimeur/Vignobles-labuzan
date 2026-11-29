<?php $hours = cellar_hours(); ?>
<?php partial('page_head', [
    'eyebrow' => t('Contact', 'Contact'),
    'h1'      => t('Nous <em>contacter.</em>', 'Get in <em>touch.</em>'),
    'lead'    => t('Une question sur nos vins, une visite ou une commande ? Écrivez-nous ou passez au caveau.', 'A question about our wines, a visit or an order? Write to us or drop by the cellar door.'),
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
    <h2><?= e(t('Caveau', 'Cellar door')) ?></h2>
    <p><?= e($hours['days']) ?><br><?= e($hours['slots']) ?><br><span class="muted"><?= e($hours['note']) ?></span></p>
    <p><a class="btn" href="<?= e(url('visites')) ?>#reserver"><?= e(t('Réserver une visite gratuite', 'Book a free visit')) ?></a></p>
  </div>
  <div class="contact-form reveal" id="formulaire">
    <h2><?= e(t('Écrivez-nous', 'Write to us')) ?></h2>
    <?php require __DIR__ . '/_contact_form.php'; ?>
  </div>
</section>
<?php partial('todo', ['step' => 'étape 7', 'items' => ['Carte ou lien d’itinéraire officiel', 'Liens Instagram et Facebook officiels (à fournir)']]); ?>

<?php $mail = (string)config('contact_email', site('email')); ?>
<?php partial('page_head', [
    'eyebrow' => t('Informations légales', 'Legal information'),
    'h1'      => t('Mentions <em>légales.</em>', 'Legal <em>notice.</em>'),
    'ctas'    => [[t('Nous contacter', 'Contact us'), url('contact')], [t('Retour à l’accueil', 'Back to home'), url('home')]],
]); ?>
<section class="shell legal">
  <h2><?= e(t('Éditeur du site', 'Site publisher')) ?></h2>
  <p>
    <strong><?= legal_or_todo('company') ?></strong><?php if (legal('form') !== ''): ?>, <?= e(legal('form')) ?><?php endif ?><?php if (legal('capital') !== ''): ?> — <?= e(t('capital de', 'share capital of')) ?> <?= e(legal('capital')) ?><?php endif ?><br>
    <?= e(t('Siège social :', 'Registered office:')) ?> <?= legal_or_todo('address') ?><br>
    SIREN : <?= legal_or_todo('siren') ?> — RCS : <?= legal_or_todo('rcs') ?><br>
    <?= e(t('TVA intracommunautaire :', 'VAT number:')) ?> <?= legal_or_todo('vat') ?><br>
    <?= e(t('Téléphone :', 'Phone:')) ?> <?= e(site('phone')) ?> — E-mail : <a href="mailto:<?= e($mail) ?>"><?= e($mail) ?></a>
  </p>

  <h2><?= e(t('Directeur de la publication', 'Publication director')) ?></h2>
  <p><?= legal_or_todo('director') ?></p>

  <h2><?= e(t('Hébergeur', 'Hosting')) ?></h2>
  <p>OVH SAS, 2 rue Kellermann, 59100 Roubaix, France — <a href="https://www.ovhcloud.com" rel="noopener" target="_blank">www.ovhcloud.com</a>.</p>

  <h2><?= e(t('Propriété intellectuelle', 'Intellectual property')) ?></h2>
  <p><?= e(t("L'ensemble du contenu du site (textes, photographies, logos, marques, mise en page) est la propriété des Vignobles Labuzan ou de leurs partenaires et est protégé par le droit de la propriété intellectuelle. Toute reproduction, représentation ou diffusion, totale ou partielle, sans autorisation écrite préalable est interdite.", 'All content on this site (texts, photographs, logos, trademarks, layout) belongs to Vignobles Labuzan or its partners and is protected by intellectual property law. Any reproduction, representation or distribution, in whole or in part, without prior written permission is prohibited.')) ?></p>

  <h2><?= e(t('Responsabilité', 'Liability')) ?></h2>
  <p><?= e(t("Les informations présentées sur les vins (assemblages, dégustation, analyses) sont données à titre indicatif et peuvent évoluer d'un millésime à l'autre. Le site ne propose pas de vente en ligne : une demande de commande n'engage ni le visiteur ni les Vignobles Labuzan tant qu'elle n'a pas été confirmée par écrit. La vente d'alcool est interdite aux mineurs.", 'Information about the wines (blends, tasting notes, analyses) is indicative and may change from one vintage to the next. The site does not sell online: an order request commits neither the visitor nor Vignobles Labuzan until confirmed in writing. The sale of alcohol to minors is prohibited.')) ?></p>

  <h2><?= e(t('Données personnelles', 'Personal data')) ?></h2>
  <p><?= t('Le traitement de vos données est détaillé dans notre <a href="' . e(url('confidentialite')) . '">politique de confidentialité</a>.', 'How your data is processed is described in our <a href="' . e(url('confidentialite')) . '">privacy policy</a>.') ?></p>

  <h2><?= e(t('Droit applicable', 'Governing law')) ?></h2>
  <p><?= e(t('Le site est soumis au droit français. En cas de litige, les tribunaux français sont compétents.', 'This site is governed by French law. In the event of a dispute, the French courts have jurisdiction.')) ?></p>
</section>

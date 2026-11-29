<?php partial('page_head', [
    'eyebrow'   => t('Un terroir de caractère', 'A terroir of character'),
    'h1'        => 'Château <em>Martignac</em>',
    'lead_slot' => 'martignac.signature',
    'sub_slot'  => 'martignac.intro',
    'ctas'      => [[t('Découvrir les cuvées', 'Discover the wines'), '#cuvees'], [t('Découvrir le terroir', 'Discover the terroir'), '#terroir']],
    'bg'        => 'martignac-hero',
    'ghost'     => 'Argile',
]); ?>

<?php partial('showcase', ['chateau' => 'martignac']); ?>

<?php ob_start(); ?>
<?php if (isset(media_map()['martignac-sol'])): ?>
<?php partial('photo', ['slot' => 'martignac-sol', 'alt' => t('Fosse pédologique : graves sur argile bleue', 'Soil pit: gravel over blue clay'), 'label' => '', 'ratio' => '4/5']); ?>
<?php else: ?>
<figure class="soil-fig">
  <svg viewBox="0 0 320 400" role="img" aria-labelledby="soil-t">
        <title id="soil-t"><?= e(t('Schéma de coupe indicatif : vigne, graves, sous-sol d’argile bleue', 'Indicative cross-section: vine, gravel, blue clay subsoil')) ?></title>
        <rect x="0" y="0" width="320" height="70" fill="#F7F4ED"/>
        <path d="M150 70 V30 M150 40 C130 30 122 22 120 12 M150 46 C170 36 180 28 184 18" stroke="#293D32" stroke-width="3" fill="none" stroke-linecap="round"/>
        <rect x="0" y="70" width="320" height="140" fill="#D9CBB0"/>
        <g fill="#B9A685"><circle cx="30" cy="100" r="9"/><circle cx="80" cy="130" r="12"/><circle cx="130" cy="95" r="7"/><circle cx="200" cy="120" r="11"/><circle cx="260" cy="95" r="8"/><circle cx="290" cy="160" r="12"/><circle cx="50" cy="175" r="10"/><circle cx="170" cy="180" r="9"/><circle cx="230" cy="185" r="7"/><circle cx="110" cy="190" r="6"/></g>
        <rect x="0" y="210" width="320" height="190" fill="#7E93A0"/>
        <path d="M150 70 C148 120 156 160 150 210 C146 260 156 300 150 350 M150 150 C130 180 118 220 112 260 M150 170 C172 200 186 240 190 280" stroke="#4A3B2A" stroke-width="2" fill="none"/>
        <g font-family="Instrument Sans, sans-serif" font-size="13" fill="#1F2622"><text x="12" y="92"><?= e(t('Graves', 'Gravel')) ?></text></g>
        <g font-family="Instrument Sans, sans-serif" font-size="13" fill="#F7F4ED"><text x="12" y="234"><?= e(t('Argile bleue', 'Blue clay')) ?></text></g>
      </svg>
  <figcaption><?= e(t('Schéma de coupe indicatif, non à l’échelle.', 'Indicative cross-section, not to scale.')) ?></figcaption>
</figure>
<?php endif ?>
<?php $soil = ob_get_clean(); ?>
<?php partial('story', [
    'id'      => 'terroir',
    'eyebrow' => t('Le terroir', 'The terroir'),
    'title'   => t('Le terroir <strong>d’argile bleue.</strong>', 'The <strong>blue clay</strong> terroir.'),
    'figure'  => $soil,
    'ghost'   => '2016',
    'items'   => [['martignac.carte_title', 'martignac.carte'], ['martignac.argile_title', 'martignac.argile'], ['martignac.merlot_title', 'martignac.merlot']],
]); ?>

<?php if (c('martignac.ambassadeur') !== ''): ?>
<section class="amb">
  <span class="ghost" aria-hidden="true">Graves</span>
  <div class="shell amb-in">
    <?php if ($logo = media_url('logo-ambassadeur')): ?><img class="amb-logo reveal" src="<?= e($logo) ?>" alt="Ambassadeur de Graves" width="120" height="120" loading="lazy"><?php endif ?>
    <div>
      <p class="eyebrow eyebrow-light reveal"><span>Ambassadeur de Graves</span></p>
      <?= cx('h2', 'martignac.ambassadeur_title', ['class' => 'reveal']) ?>
    </div>
    <?= cp('martignac.ambassadeur', ['class' => 'prose reveal']) ?>
  </div>
</section>
<?php endif ?>

<?php partial('cta_band', [
    'title' => t('Déguster nos vins <em>à Portets.</em>', 'Taste our wines <em>in Portets.</em>'),
    'text'  => t('Visite et dégustation gratuites, privatives, en français ou en anglais.', 'Free private visit and tasting, in French or English.'),
    'ctas'  => [[t('Réserver une visite gratuite', 'Book a free visit'), url('visites') . '#reserver'], [t('Commander en ligne', 'Order online'), url('acheter')]],
]); ?>

<?php partial('faq', ['slot' => 'martignac.faq']); ?>

<?php partial('other_chateau', ['chateau' => 'martignac']); ?>

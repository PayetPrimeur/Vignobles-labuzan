<?php partial('page_head', [
    'eyebrow'   => t('Un terroir de caractère', 'A terroir of character'),
    'h1'        => 'Château Martignac',
    'lead_slot' => 'martignac.signature',
    'sub_slot'  => 'martignac.intro',
    'ctas'      => [[t('Découvrir les cuvées', 'Discover the wines'), '#cuvees'], [t('Découvrir le terroir', 'Discover the terroir'), '#terroir']],
]); ?>

<section class="split">
  <div class="shell split-in">
    <div class="split-media reveal">
      <?php partial('photo', ['slot' => 'martignac-hero', 'alt' => t('Le vignoble du Château Martignac', 'The Château Martignac vineyard'), 'label' => t('La propriété', 'The estate'), 'ratio' => '4/5', 'eager' => true]); ?>
    </div>
    <div class="split-copy">
      <?php partial('sec_head', ['eyebrow' => '2016', 'slot' => 'martignac.carte_title']); ?>
      <?= cp('martignac.carte', ['class' => 'prose reveal']) ?>
    </div>
  </div>
</section>

<section class="soil" id="terroir" style="--hue:var(--ardoise)">
  <div class="shell soil-in">
    <div class="soil-copy">
      <?php partial('sec_head', ['eyebrow' => t('Le terroir', 'The terroir'), 'slot' => 'martignac.argile_title']); ?>
      <?= cp('martignac.argile', ['class' => 'prose reveal']) ?>
    </div>
    <figure class="soil-fig reveal">
      <?php if (media_url('martignac-sol') !== null): ?>
        <?php partial('photo', ['slot' => 'martignac-sol', 'alt' => t('Fosse pédologique : graves sur argile bleue', 'Soil pit: gravel over blue clay'), 'label' => '', 'ratio' => '4/5']); ?>
      <?php else: ?>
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
      <?php endif ?>
    </figure>
  </div>
</section>

<section class="text-block">
  <div class="shell narrow">
    <?php partial('sec_head', ['eyebrow' => 'Merlot', 'slot' => 'martignac.merlot_title']); ?>
    <?= cp('martignac.merlot', ['class' => 'prose reveal']) ?>
  </div>
</section>

<?php if (c('martignac.ambassadeur') !== ''): ?>
<section class="text-block text-alt">
  <div class="shell narrow ambassadeur">
    <?php if ($logo = media_url('logo-ambassadeur')): ?><img class="amb-logo reveal" src="<?= e($logo) ?>" alt="Ambassadeur de Graves" width="120" height="120" loading="lazy"><?php endif ?>
    <?php partial('sec_head', ['eyebrow' => 'Ambassadeur de Graves', 'slot' => 'martignac.ambassadeur_title']); ?>
    <?= cp('martignac.ambassadeur', ['class' => 'prose reveal']) ?>
  </div>
</section>
<?php endif ?>

<section class="estates" id="cuvees">
  <div class="shell">
    <?php partial('sec_head', ['eyebrow' => t('Les cuvées', 'The wines'), 'title' => t('Un rouge, <em>un blanc.</em>', 'One red, <em>one white.</em>'), 'center' => true]); ?>
    <?php $tags = c_lines('martignac.cards'); $i = 0; ?>
    <div class="wgrid wgrid-2">
      <?php foreach (wines_of('martignac') as $w): partial('wine_card', ['w' => $w, 'tagline' => $tags[$i++] ?? null]); endforeach ?>
    </div>
  </div>
</section>

<?php partial('cta_band', [
    'title' => c_inline(c('martignac.famille_title')),
    'text'  => c('martignac.famille'),
    'ctas'  => [[t('Déguster nos vins à Portets', 'Taste our wines in Portets'), url('visites') . '#reserver'], [t('Château des Gravières', 'Château des Gravières'), url('gravieres')]],
]); ?>

<?php partial('faq', ['slot' => 'martignac.faq']); ?>

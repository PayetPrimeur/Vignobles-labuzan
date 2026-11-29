<?php $slides = array_map('wine', array_keys(wines())); ?>
<section class="hs" data-slider aria-roledescription="carrousel" aria-label="<?= e(t('Nos cuvées', 'Our wines')) ?>">
  <div class="hs-bg" aria-hidden="true">
    <?php foreach ($slides as $i => $w): ?><span class="hs-tint<?= $i === 0 ? ' on' : '' ?>" style="--tint:<?= e(wine_tint($w)) ?>"></span><?php endforeach ?>
    <span class="hs-mark">Labuzan</span>
  </div>
  <div class="shell hs-in">
    <div class="hs-copy">
      <div class="hs-names" aria-live="polite">
        <?php foreach ($slides as $i => $w): $ch = chateaux()[$w['chateau']]; ?>
        <div class="hs-name<?= $i === 0 ? ' on' : '' ?>" style="--hue:<?= e(wine_hue($w)) ?>"<?= $i === 0 ? '' : ' aria-hidden="true"' ?>>
          <p class="hs-wine"><?= e($w['short'] === $w['name'] ? $w['name'] : $w['short']) ?></p>
          <p class="hs-meta">
            <span><?= e(trim(($w['appellation'] !== '' ? $w['appellation'] . ' · ' : '') . wine_color_label($w['color']) . ($w['vintage'] !== '' ? ' · ' . $w['vintage'] : ''))) ?></span>
            <a class="pill" href="<?= e(url('vin', ['slug' => $w['slug']])) ?>"<?= $i === 0 ? '' : ' tabindex="-1"' ?>><?= e(t('Découvrir ce vin', 'Discover this wine')) ?></a>
          </p>
        </div>
        <?php endforeach ?>
      </div>
      <?= cx('h1', 'home.hero_title', ['class' => 'hs-title']) ?>
      <?= cx('p', 'home.hero_text', ['class' => 'hero-lead']) ?>
      <div class="ctas">
        <a class="btn btn-solid" href="<?= e(url('visites')) ?>#reserver"><?= e(t('Réserver une visite gratuite', 'Book a free visit')) ?></a>
        <a class="btn" href="#nos-chateaux"><?= e(t('Découvrir nos vins', 'Discover our wines')) ?></a>
      </div>
    </div>
    <div class="hs-stage">
      <?php foreach ($slides as $i => $w): ?>
      <a class="hs-slide<?= $i === 0 ? ' on' : '' ?>" data-bottle="<?= e(bottle_json($w)) ?>" href="<?= e(url('vin', ['slug' => $w['slug']])) ?>" style="--hue:<?= e(wine_hue($w)) ?>"<?= $i === 0 ? '' : ' aria-hidden="true" tabindex="-1"' ?>>
        <span class="hs-badge"><?= e(chateaux()[$w['chateau']]['name']) ?></span>
        <span class="hs-float"><span class="hs-turn"><?php partial('bottle', ['w' => $w, 'eager' => $i === 0]); ?></span></span>
        <span class="hs-shadow" aria-hidden="true"></span>
      </a>
      <?php endforeach ?>
    </div>
  </div>
  <div class="shell hs-nav">
    <button type="button" class="hs-arrow" data-prev><svg viewBox="0 0 28 16" aria-hidden="true"><path d="M27 8H2M8 1 1 8l7 7" fill="none" stroke="currentColor" stroke-width="1.6"/></svg><span><?= e(t('Précédent', 'Previous')) ?></span></button>
    <div class="hs-dots" role="group" aria-label="<?= e(t('Choisir une cuvée', 'Choose a wine')) ?>">
      <?php foreach ($slides as $i => $w): ?><button type="button" class="hs-dot" data-go="<?= $i ?>" aria-label="<?= e($w['name']) ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>></button><?php endforeach ?>
    </div>
    <button type="button" class="hs-arrow" data-next><span><?= e(t('Suivant', 'Next')) ?></span><svg viewBox="0 0 28 16" aria-hidden="true"><path d="M1 8h25M20 1l7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.6"/></svg></button>
  </div>
</section>

<?php if ($marks = c_pairs('home.marks')): ?>
<section class="marks" aria-label="<?= e(t('Repères', 'Key figures')) ?>">
  <div class="shell marks-in">
    <?php foreach ($marks as $n => [$v, $l]): ?><div class="mark reveal" style="--d:<?= $n * 120 ?>ms"><b><?= e($v) ?></b><span><?= e($l) ?></span></div><?php endforeach ?>
  </div>
</section>
<?php endif ?>

<section class="split split-family">
  <span class="ghost ghost-l" aria-hidden="true">1847</span>
  <div class="shell split-in">
    <div class="split-media reveal">
      <?php partial('photo', ['slot' => 'home-famille', 'alt' => t('Thierry, Denis, Raphaël et Mathis Labuzan', 'Thierry, Denis, Raphaël and Mathis Labuzan'), 'label' => t('Les quatre vignerons', 'The four winegrowers'), 'ratio' => '4/5']); ?>
    </div>
    <div class="split-copy">
      <?php partial('sec_head', ['eyebrow' => t('La famille', 'The family'), 'slot' => 'home.family_title']); ?>
      <?= cp('home.family_text', ['class' => 'prose prose-lg reveal']) ?>
      <p class="reveal"><a class="btn" href="<?= e(url('histoire')) ?>"><?= e(t('Découvrir notre histoire', 'Discover our history')) ?></a></p>
    </div>
  </div>
</section>

<section class="estates" id="nos-chateaux">
  <div class="shell">
    <div class="es-head">
      <?php partial('sec_head', ['eyebrow' => t('Nos propriétés', 'Our estates'), 'slot' => 'home.chateaux_title']); ?>
      <?= cp('home.terroir_text', ['class' => 'prose reveal']) ?>
    </div>
    <div class="es-grid">
      <?php foreach (chateaux() as $key => $ch): $img = media_url($key . '-hero'); ?>
      <article class="es-card reveal" style="--hue:<?= e($ch['hue']) ?>">
        <div class="es-img" aria-hidden="true"><?php if ($img !== null): ?><img src="<?= e($img) ?>" alt="" loading="lazy" decoding="async"><?php endif ?></div>
        <div class="es-body">
          <p class="es-k"><?= e($ch['kicker']) ?></p>
          <h3><a class="es-link" href="<?= e(url($ch['route'])) ?>"><?= e($ch['name']) ?></a></h3>
          <?= cx('p', 'home.' . $key . '_text', ['class' => 'es-t']) ?>
          <ul class="es-wines">
            <?php foreach (wines_of($key) as $w): ?><li><a href="<?= e(url('vin', ['slug' => $w['slug']])) ?>"><span class="dot dot-<?= e($w['color']) ?>" aria-hidden="true"></span><?= e($w['short']) ?></a></li><?php endforeach ?>
          </ul>
          <span class="es-go"><?= e(t('Découvrir la propriété', 'Discover the estate')) ?><svg viewBox="0 0 28 16" aria-hidden="true"><path d="M1 8h25M20 1l7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.6"/></svg></span>
        </div>
      </article>
      <?php endforeach ?>
    </div>
    <div class="wgrid wgrid-6">
      <?php foreach (array_keys(wines()) as $slug): partial('wine_card', ['w' => wine($slug)]); endforeach ?>
    </div>
  </div>
</section>

<?php $vimg = media_url('home-visite'); ?>
<section class="visit">
  <div class="visit-bg" aria-hidden="true"><?php if ($vimg !== null): ?><img src="<?= e($vimg) ?>" alt="" loading="lazy" decoding="async" data-par><?php endif ?></div>
  <span class="ghost" aria-hidden="true">Portets</span>
  <div class="shell visit-in">
    <div class="visit-copy">
      <p class="eyebrow eyebrow-light reveal"><span><?= e(t('Visites & dégustations', 'Visits & tastings')) ?></span></p>
      <?= cx('h2', 'home.visit_title', ['class' => 'reveal']) ?>
      <?= cx('p', 'home.visit_text', ['class' => 'reveal']) ?>
      <div class="ctas reveal">
        <a class="btn btn-light" href="<?= e(url('visites')) ?>#reserver"><?= e(t('Réserver une visite gratuite', 'Book a free visit')) ?></a>
        <a class="btn btn-ghost" href="<?= e(url('visites')) ?>"><?= e(t('Le déroulé de la visite', 'What to expect')) ?></a>
      </div>
    </div>
    <?php if ($facts = c_lines('home.visit_facts')): ?>
    <ul <?= c_wrap_attrs('home.visit_facts', 'visit-facts reveal') ?>><?php foreach ($facts as $n => $fct): ?><li><span><?= sprintf('%02d', $n + 1) ?></span><?= e($fct) ?></li><?php endforeach ?></ul>
    <?php endif ?>
  </div>
</section>

<?php partial('faq', ['slot' => 'home.faq']); ?>

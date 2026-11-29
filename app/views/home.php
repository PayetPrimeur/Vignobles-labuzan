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
    <?php foreach ($marks as [$n, $l]): ?><div class="mark reveal"><b><?= e($n) ?></b><span><?= e($l) ?></span></div><?php endforeach ?>
  </div>
</section>
<?php endif ?>

<section class="split">
  <div class="shell split-in">
    <div class="split-media reveal">
      <?php partial('photo', ['slot' => 'home-famille', 'alt' => t('Thierry, Denis, Raphaël et Mathis Labuzan', 'Thierry, Denis, Raphaël and Mathis Labuzan'), 'label' => t('Les quatre vignerons', 'The four winegrowers'), 'ratio' => '4/5']); ?>
    </div>
    <div class="split-copy">
      <?php partial('sec_head', ['eyebrow' => t('La famille', 'The family'), 'slot' => 'home.family_title']); ?>
      <?= cp('home.family_text', ['class' => 'prose reveal']) ?>
      <p class="reveal"><a class="btn" href="<?= e(url('histoire')) ?>"><?= e(t('Notre histoire', 'Our history')) ?></a></p>
    </div>
  </div>
</section>

<section class="estates" id="nos-chateaux">
  <div class="shell">
    <?php partial('sec_head', ['eyebrow' => t('Nos propriétés', 'Our estates'), 'slot' => 'home.chateaux_title', 'center' => true]); ?>
    <div class="estate-cards">
      <?php foreach (chateaux() as $key => $ch): ?>
      <article class="estate reveal" style="--hue:<?= e($ch['hue']) ?>">
        <p class="estate-k"><?= e($ch['kicker']) ?></p>
        <h3><a href="<?= e(url($ch['route'])) ?>"><?= e($ch['name']) ?></a></h3>
        <?= cx('p', 'home.' . $key . '_text', ['class' => 'estate-t']) ?>
        <ul class="estate-wines">
          <?php foreach (wines_of($key) as $w): ?><li><a href="<?= e(url('vin', ['slug' => $w['slug']])) ?>"><span class="dot dot-<?= e($w['color']) ?>" aria-hidden="true"></span><?= e($w['short']) ?></a></li><?php endforeach ?>
        </ul>
        <a class="lnk" href="<?= e(url($ch['route'])) ?>"><?= e(t('Découvrir les vins', 'Discover the wines')) ?> →</a>
      </article>
      <?php endforeach ?>
    </div>
    <div class="wgrid wgrid-6">
      <?php foreach (array_keys(wines()) as $slug): partial('wine_card', ['w' => wine($slug)]); endforeach ?>
    </div>
  </div>
</section>

<section class="split split-rev">
  <div class="shell split-in">
    <div class="split-media reveal">
      <?php partial('photo', ['slot' => 'home-terroir', 'alt' => t('Les sols graveleux des Graves', 'The gravel soils of the Graves'), 'label' => t('Graves, sols, parcelles', 'Gravel, soils, plots'), 'ratio' => '4/5']); ?>
    </div>
    <div class="split-copy">
      <?php partial('sec_head', ['eyebrow' => t('Terroirs', 'Terroirs'), 'slot' => 'home.terroir_title']); ?>
      <?= cp('home.terroir_text', ['class' => 'prose reveal']) ?>
    </div>
  </div>
</section>

<section class="visit-band">
  <div class="shell visit-in">
    <div class="visit-copy">
      <p class="eyebrow eyebrow-light reveal"><span><?= e(t('Visites & dégustations', 'Visits & tastings')) ?></span></p>
      <?= cx('h2', 'home.visit_title', ['class' => 'reveal']) ?>
      <?= cx('p', 'home.visit_text', ['class' => 'reveal']) ?>
      <?php if ($facts = c_lines('home.visit_facts')): ?>
      <ul class="visit-facts reveal"><?php foreach ($facts as $fct): ?><li><?= e($fct) ?></li><?php endforeach ?></ul>
      <?php endif ?>
      <p class="reveal"><a class="btn btn-light" href="<?= e(url('visites')) ?>#reserver"><?= e(t('Réserver une visite gratuite', 'Book a free visit')) ?></a></p>
    </div>
    <div class="visit-media reveal">
      <?php partial('photo', ['slot' => 'home-visite', 'alt' => t('Dégustation au domaine', 'Tasting at the estate'), 'label' => t('Dégustation réelle au domaine', 'Real tasting at the estate'), 'ratio' => '1/1']); ?>
    </div>
  </div>
</section>

<section class="buy">
  <div class="shell buy-in">
    <?php partial('sec_head', ['eyebrow' => t('Achat à la propriété', 'Buying at the estate'), 'slot' => 'home.buy_title', 'center' => true]); ?>
    <?= cx('p', 'home.buy_text', ['class' => 'buy-t reveal']) ?>
    <p class="reveal"><a class="btn btn-solid" href="<?= e(url('acheter')) ?>"><?= e(t('Découvrir nos vins et commander', 'Discover our wines and order')) ?></a></p>
  </div>
</section>

<section class="seasons">
  <div class="shell">
    <div class="seasons-head">
      <?php partial('sec_head', ['eyebrow' => t('La vie du domaine', 'Life on the estate'), 'slot' => 'home.seasons_title']); ?>
      <?= cx('p', 'home.seasons_text', ['class' => 'reveal']) ?>
      <?= social_render('social-inline') ?>
    </div>
    <div class="seasons-grid">
      <?php for ($i = 1; $i <= 3; $i++): ?>
      <div class="reveal"><?php partial('photo', ['slot' => 'home-saison-' . $i, 'alt' => t('La vie du domaine', 'Life on the estate'), 'label' => t('Photo de saison', 'Seasonal photo') . ' ' . $i, 'ratio' => '1/1']); ?></div>
      <?php endfor ?>
    </div>
  </div>
</section>

<?php partial('faq', ['slot' => 'home.faq']); ?>

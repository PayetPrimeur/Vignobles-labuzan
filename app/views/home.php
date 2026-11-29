<section class="hero">
  <div class="shell hero-in">
    <div class="hero-copy">
      <?= cx('p', 'home.hero_eyebrow', ['class' => 'eyebrow eyebrow-txt reveal']) ?>
      <?= cx('h1', 'home.hero_title', ['class' => 'reveal']) ?>
      <?= cx('p', 'home.hero_text', ['class' => 'hero-lead reveal']) ?>
      <div class="ctas reveal">
        <a class="btn btn-solid" href="<?= e(url('visites')) ?>#reserver"><?= e(t('Réserver une visite gratuite', 'Book a free visit')) ?></a>
        <a class="btn" href="<?= e(url('vins')) ?>"><?= e(t('Découvrir nos vins', 'Discover our wines')) ?></a>
      </div>
    </div>
    <div class="hero-media reveal">
      <?php partial('photo', ['slot' => 'home-hero', 'alt' => t('Le vignoble de la famille Labuzan à Portets', 'The Labuzan family vineyard in Portets'), 'label' => t('Panorama authentique du domaine', 'Authentic panorama of the estate'), 'ratio' => '4/5', 'eager' => true]); ?>
    </div>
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

<section class="estates">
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

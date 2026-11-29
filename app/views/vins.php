<?php partial('page_head', [
    'eyebrow' => t('Nos vins', 'Our wines'),
    'h1'      => t('Deux propriétés, <em>six cuvées.</em>', 'Two estates, <em>six wines.</em>'),
    'lead'    => t('Graves rouges et blancs secs, Bordeaux Supérieur rouge : les vins du Château des Gravières et du Château Martignac.', 'Red and dry white Graves, red Bordeaux Supérieur: the wines of Château des Gravières and Château Martignac.'),
    'ctas'    => [[t('Acheter nos vins', 'Buy our wines'), url('acheter')], [t('Déguster à la propriété', 'Taste at the estate'), url('visites') . '#reserver']],
]); ?>
<?php foreach (chateaux() as $key => $ch): ?>
<section class="estates estates-list" style="--hue:<?= e($ch['hue']) ?>">
  <div class="shell">
    <header class="list-head reveal">
      <p class="estate-k"><?= e($ch['kicker']) ?></p>
      <h2><?= e($ch['name']) ?></h2>
      <?= cx('p', $key . '.signature', ['class' => 'list-sig']) ?>
      <a class="lnk" href="<?= e(url($ch['route'])) ?>"><?= e(t('Découvrir la propriété', 'Discover the estate')) ?> →</a>
    </header>
    <?php $w = wines_of($key); ?>
    <div class="wgrid wgrid-<?= count($w) ?>"><?php foreach ($w as $wine) partial('wine_card', ['w' => $wine]); ?></div>
  </div>
</section>
<?php endforeach ?>

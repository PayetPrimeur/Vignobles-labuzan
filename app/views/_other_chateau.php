<?php /** @var string $chateau */ foreach (chateaux() as $key => $c): if ($key === $chateau) continue; ?>
<section class="other" style="--hue:<?= e($c['hue']) ?>">
  <div class="shell other-in reveal">
    <div>
      <p class="estate-k"><?= e(t('L’autre propriété de la famille', 'The family’s other estate')) ?></p>
      <h2><?= e($c['name']) ?></h2>
      <p class="other-sig"><?= e($c['signature']) ?></p>
    </div>
    <ul class="other-wines"><?php foreach (wines_of($key) as $w): ?><li><a href="<?= e(url('vin', ['slug' => $w['slug']])) ?>"><span class="dot dot-<?= e($w['color']) ?>" aria-hidden="true"></span><?= e($w['short']) ?></a></li><?php endforeach ?></ul>
    <a class="btn" href="<?= e(url($c['route'])) ?>"><?= e(t('Découvrir', 'Discover')) ?> <?= e($c['name']) ?></a>
  </div>
</section>
<?php endforeach ?>

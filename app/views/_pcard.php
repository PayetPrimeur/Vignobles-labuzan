<?php /** @var array $w */ $u = url('vin', ['slug' => $w['slug']]); $img = media_url('vin-' . $w['slug']); ?>
<article class="pcard reveal" style="--hue:<?= e(wine_hue($w)) ?>;--tint:<?= e(wine_tint($w)) ?>">
  <a class="pcard-img" href="<?= e($u) ?>" tabindex="-1" aria-hidden="true">
    <?php if ($img !== null): ?><img src="<?= e($img) ?>" alt="" loading="lazy" decoding="async"><?php else: partial('bottle', ['w' => $w]); endif ?>
  </a>
  <div class="pcard-body">
    <span class="pcard-maker"><?= e(chateaux()[$w['chateau']]['name']) ?></span>
    <h3><a href="<?= e($u) ?>"><?= e($w['short'] === $w['name'] ? $w['name'] : $w['short']) ?></a></h3>
    <span class="pcard-meta"><span class="dot dot-<?= e($w['color']) ?>" aria-hidden="true"></span><?= e(trim(($w['appellation'] !== '' ? $w['appellation'] . ' · ' : '') . wine_color_label($w['color']) . ($w['vintage'] !== '' ? ' · ' . $w['vintage'] : ''))) ?></span>
    <?php if ($w['signature'] !== ''): ?><p class="pcard-sum"><?= e($w['signature']) ?></p><?php endif ?>
    <div class="pcard-foot"><a class="btn" href="<?= e($u) ?>"><?= e(t('Voir la fiche', 'View the wine')) ?></a></div>
  </div>
</article>

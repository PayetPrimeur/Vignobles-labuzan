<?php /** @var array $w */ ?>
<a class="wcard reveal" href="<?= e(url('vin', ['slug' => $w['slug']])) ?>" style="--hue:<?= e(wine_hue($w)) ?>">
  <?php partial('photo', ['slot' => 'vin-' . $w['slug'], 'alt' => $w['name'] . ' ' . $w['vintage'], 'label' => t('Bouteille', 'Bottle'), 'ratio' => '3/5', 'class' => 'wcard-img']); ?>
  <span class="wcard-meta"><span class="dot dot-<?= e($w['color']) ?>" aria-hidden="true"></span><?= e(trim(($w['appellation'] !== '' ? $w['appellation'] . ' · ' : '') . wine_color_label($w['color']) . ($w['vintage'] !== '' ? ' · ' . $w['vintage'] : ''))) ?></span>
  <span class="wcard-name"><?= e($w['name']) ?></span>
  <?php if (!empty($tagline)): ?><span class="wcard-tag"><?= e($tagline) ?></span><?php elseif ($w['signature'] !== ''): ?><span class="wcard-tag"><?= e($w['signature']) ?></span><?php endif ?>
</a>

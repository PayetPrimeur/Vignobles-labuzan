<?php /** @var ?string $src @var string $alt @var string $label @var string $ratio */ ?>
<figure class="photo<?= empty($src) ? ' photo-empty' : '' ?>" style="--ratio:<?= e($ratio ?? '4/3') ?>">
  <?php if (!empty($src)): ?>
  <img src="<?= e($src) ?>" alt="<?= e($alt) ?>" loading="<?= !empty($eager) ? 'eager' : 'lazy' ?>" decoding="async"<?= !empty($eager) ? ' fetchpriority="high"' : '' ?>>
  <?php elseif (!is_production()): ?>
  <figcaption><?= e(t('Photo à fournir', 'Photo to be supplied')) ?><span><?= e($label) ?></span></figcaption>
  <?php endif ?>
</figure>

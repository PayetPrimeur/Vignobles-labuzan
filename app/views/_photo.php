<?php /** @var string $slot @var string $alt @var string $label @var ?string $ratio */
$src = media_url($slot);
if ($src === null && is_production() && !edit_mode()) return;
?>
<figure class="photo<?= $src === null ? ' photo-empty' : '' ?><?= !empty($class) ? ' ' . e($class) : '' ?>" style="--ratio:<?= e($ratio ?? '4/3') ?>">
  <?php if ($src !== null): ?>
  <img src="<?= e($src) ?>" alt="<?= e($alt) ?>" loading="<?= !empty($eager) ? 'eager' : 'lazy' ?>" decoding="async"<?= !empty($eager) ? ' fetchpriority="high"' : '' ?>>
  <?php else: ?>
  <figcaption><?= e(t('Photo à fournir', 'Photo to be supplied')) ?><span><?= e($label) ?></span></figcaption>
  <?php endif ?>
</figure>

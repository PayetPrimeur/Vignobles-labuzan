<?php /** @var string $title @var ?string $text @var array $ctas */ $src = media_url($bg ?? 'bandeau-fond'); ?>
<section class="band">
  <div class="band-bg" aria-hidden="true"><?php if ($src !== null): ?><img src="<?= e($src) ?>" alt="" loading="lazy" decoding="async" data-par><?php endif ?></div>
  <span class="ghost" aria-hidden="true"><?= e($ghost ?? 'Labuzan') ?></span>
  <div class="shell band-in">
    <p class="eyebrow eyebrow-light reveal"><span><?= e($eyebrow ?? t('Portets · Graves', 'Portets · Graves')) ?></span></p>
    <h2 class="reveal"><?= $title ?></h2>
    <?php if (!empty($text)): ?><p class="reveal"><?= e($text) ?></p><?php endif ?>
    <div class="ctas reveal">
      <?php foreach ($ctas as $i => [$label, $href]): ?><a class="btn<?= $i === 0 ? ' btn-light' : ' btn-ghost' ?>" href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach ?>
    </div>
  </div>
</section>

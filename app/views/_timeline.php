<?php
$steps = [];
foreach (c_lines('histoire.frise') as $line) {
    $p = array_map('trim', explode('|', $line, 3));
    if ($p[0] === '') continue;
    $steps[] = ['date' => $p[0], 'title' => $p[1] ?? '', 'text' => $p[2] ?? ''];
}
if (!$steps) return;
$steps = array_slice($steps, 0, 12);
$n = count($steps);
$fallbackBg = media_url('frise-fond');
?>
<section <?= c_wrap_attrs('histoire.frise', 'tline') ?> data-timeline style="--n:<?= $n ?>" aria-label="<?= e(t('Frise chronologique', 'Timeline')) ?>">
  <div class="tl-pin">
    <div class="tl-bgs" aria-hidden="true">
      <?php foreach ($steps as $i => $s): $bg = media_url('frise-' . ($i + 1) . '-fond') ?? $fallbackBg; ?>
      <div class="tl-bg<?= $i === 0 ? ' on' : '' ?>"><?php if ($bg): ?><img src="<?= e($bg) ?>" alt="" loading="lazy" decoding="async"><?php else: ?><span class="tl-bg-year"><?= e($s['date']) ?></span><?php endif ?></div>
      <?php endforeach ?>
      <div class="tl-veil"></div>
    </div>

    <nav class="tl-nav" aria-label="<?= e(t('Années', 'Years')) ?>">
      <img class="tl-logo" src="<?= e(asset('assets/img/logo-labuzan-clair-480.webp')) ?>" alt="<?= e(site('name')) ?>" width="120" height="134" loading="lazy">
      <ol>
        <?php foreach ($steps as $i => $s): ?><li><button type="button" data-tl-go="<?= $i ?>"<?= $i === 0 ? ' aria-current="step"' : '' ?>><?= e($s['date']) ?></button></li><?php endforeach ?>
      </ol>
      <div class="tl-meter" aria-hidden="true"><span></span></div>
    </nav>

    <div class="tl-stage">
      <div class="tl-axis" aria-hidden="true"><span class="tl-axis-fill"></span></div>
      <ol class="tl-track">
        <?php foreach ($steps as $i => $s): $img = media_url('frise-' . ($i + 1)); ?>
        <li class="tl-item<?= $i % 2 ? ' tl-r' : ' tl-l' ?><?= $i === 0 ? ' on' : '' ?>" style="--i:<?= $i ?>" data-tl-item>
          <span class="tl-hex"><span><?= e($s['date']) ?></span></span>
          <article class="tl-card">
            <?php if ($img): ?><img class="tl-img" src="<?= e($img) ?>" alt="<?= e($s['title']) ?>" loading="lazy" decoding="async">
            <?php elseif (!is_production()): ?><div class="tl-img tl-img-empty"><span><?= e(t('Photo à fournir', 'Photo to be supplied')) ?></span></div><?php endif ?>
            <div class="tl-body">
              <p class="tl-date"><?= e($s['date']) ?></p>
              <?php if ($s['title'] !== ''): ?><h3><?= e($s['title']) ?></h3><?php endif ?>
              <?php if ($s['text'] !== ''): ?><p><?= e($s['text']) ?></p><?php endif ?>
            </div>
          </article>
        </li>
        <?php endforeach ?>
      </ol>
    </div>
    <p class="tl-hint" aria-hidden="true"><?= e(t('Faites défiler', 'Scroll')) ?> <span>↓</span></p>
  </div>
</section>

<?php /** @var string $eyebrow @var string $h1 */
$photo = !empty($bg);
$src = $photo ? media_url($bg) : null;
?>
<section class="phead<?= $photo ? ' phead-photo' : '' ?><?= !empty($short) ? ' phead-short' : '' ?>">
  <?php if ($photo): ?>
  <div class="phead-bg" aria-hidden="true"><?php if ($src !== null): ?><img src="<?= e($src) ?>" alt="" fetchpriority="high" decoding="async" data-par><?php endif ?></div>
  <?php endif ?>
  <?php if (!empty($ghost)): ?><span class="ghost" aria-hidden="true"><?= e($ghost) ?></span><?php endif ?>
  <div class="shell phead-in">
    <p class="eyebrow<?= $photo ? ' eyebrow-light' : '' ?> reveal"><span><?= e($eyebrow) ?></span></p>
    <h1 class="reveal"><?= $h1 ?></h1>
    <?php if (!empty($lead_slot)): ?><?= cx('p', $lead_slot, ['class' => 'phead-lead reveal']) ?><?php elseif (!empty($lead)): ?><p class="phead-lead reveal"><?= e($lead) ?></p><?php endif ?>
    <?php if (!empty($sub_slot)): ?><?= cx('p', $sub_slot, ['class' => 'phead-sub reveal']) ?><?php endif ?>
    <?php if (!empty($ctas)): ?>
    <div class="ctas reveal">
      <?php foreach ($ctas as $i => [$label, $href]): ?><a class="btn<?= $i === 0 ? ($photo ? ' btn-light' : ' btn-solid') : ($photo ? ' btn-ghost' : '') ?>" href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach ?>
    </div>
    <?php endif ?>
  </div>
  <?php if ($photo): ?><span class="phead-scroll" aria-hidden="true"></span><?php endif ?>
</section>

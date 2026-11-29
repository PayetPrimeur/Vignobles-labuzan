<?php /** @var string $eyebrow @var string $h1 */ ?>
<section class="phead">
  <div class="shell phead-in">
    <p class="eyebrow reveal"><span><?= e($eyebrow) ?></span></p>
    <h1 class="reveal"><?= $h1 ?></h1>
    <?php if (!empty($lead_slot)): ?><?= cx('p', $lead_slot, ['class' => 'phead-lead reveal']) ?><?php elseif (!empty($lead)): ?><p class="phead-lead reveal"><?= e($lead) ?></p><?php endif ?>
    <?php if (!empty($sub_slot)): ?><?= cx('p', $sub_slot, ['class' => 'phead-sub reveal']) ?><?php endif ?>
    <?php if (!empty($ctas)): ?>
    <div class="ctas reveal">
      <?php foreach ($ctas as $i => [$label, $href]): ?><a class="btn<?= $i === 0 ? ' btn-solid' : '' ?>" href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach ?>
    </div>
    <?php endif ?>
  </div>
</section>

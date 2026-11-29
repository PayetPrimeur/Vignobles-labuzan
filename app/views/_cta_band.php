<?php /** @var string $title @var ?string $text @var array $ctas */ ?>
<section class="band">
  <div class="shell band-in">
    <h2 class="reveal"><?= $title ?></h2>
    <?php if (!empty($text)): ?><p class="reveal"><?= e($text) ?></p><?php endif ?>
    <div class="ctas reveal">
      <?php foreach ($ctas as $i => [$label, $href]): ?><a class="btn<?= $i === 0 ? ' btn-light' : ' btn-ghost' ?>" href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach ?>
    </div>
  </div>
</section>

<?php /** @var string $eyebrow @var string $title @var string $slot @var string $alt @var array $items */ ?>
<section class="story" id="<?= e($id ?? 'propriete') ?>">
  <?php if (!empty($ghost)): ?><span class="ghost ghost-r" aria-hidden="true"><?= e($ghost) ?></span><?php endif ?>
  <div class="shell">
    <?php partial('sec_head', ['eyebrow' => $eyebrow, 'title' => $title]); ?>
    <div class="story-in">
      <div class="story-media reveal">
        <?php if (!empty($figure)): ?><?= $figure ?><?php else: ?>
        <?php partial('photo', ['slot' => $slot, 'alt' => $alt, 'label' => $alt, 'ratio' => '4/5']); ?>
        <?php endif ?>
      </div>
      <ol class="story-list">
        <?php foreach ($items as $n => [$tslot, $xslot]): if (c($xslot) === '') continue; ?>
        <li class="reveal">
          <span class="story-n"><?= sprintf('%02d', $n + 1) ?></span>
          <?= cx('h3', $tslot) ?>
          <?= cp($xslot) ?>
        </li>
        <?php endforeach ?>
      </ol>
    </div>
  </div>
</section>

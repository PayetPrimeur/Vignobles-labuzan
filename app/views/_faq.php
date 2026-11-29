<?php /** @var string $slot */ $items = c_faq($slot); if (!$items) return; ?>
<section <?= c_wrap_attrs($slot, 'faq') ?> aria-labelledby="faq-t">
  <div class="shell faq-in">
    <header class="sec-head">
      <p class="eyebrow reveal"><span><?= e(t('Questions fréquentes', 'Frequently asked questions')) ?></span></p>
      <h2 id="faq-t" class="reveal"><?= t('Vos questions, <em>nos réponses.</em>', 'Your questions, <em>our answers.</em>') ?></h2>
    </header>
    <div class="faq-list reveal">
      <?php foreach ($items as [$q, $a]): ?>
      <details>
        <summary><?= c_inline($q) ?><span class="faq-plus" aria-hidden="true"></span></summary>
        <div class="faq-a"><p><?= nl2br(c_inline($a), false) ?></p></div>
      </details>
      <?php endforeach ?>
    </div>
  </div>
</section>

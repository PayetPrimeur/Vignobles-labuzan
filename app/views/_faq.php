<?php /** @var string $slot */ $items = c_faq($slot); if (!$items) return; ?>
<section <?= c_wrap_attrs($slot, 'faq') ?> aria-labelledby="faq-t">
  <div class="shell faq-in">
    <header class="sec-head faq-head">
      <p class="eyebrow reveal"><span><?= e(t('Questions fréquentes', 'Frequently asked questions')) ?></span></p>
      <h2 id="faq-t" class="reveal"><?= t('<strong>Vos questions</strong>, <em>nos réponses.</em>', '<strong>Your questions</strong>, <em>our answers.</em>') ?></h2>
      <p class="faq-more reveal"><?= e(t('Une autre question ?', 'Another question?')) ?> <a class="lnk" href="<?= e(url('contact')) ?>#formulaire"><?= e(t('Écrivez-nous', 'Write to us')) ?></a></p>
    </header>
    <div class="faq-list reveal">
      <?php foreach ($items as $n => [$q, $a]): ?>
      <details>
        <summary><span class="faq-n"><?= sprintf('%02d', $n + 1) ?></span><span class="faq-q"><?= c_inline($q) ?></span><span class="faq-plus" aria-hidden="true"></span></summary>
        <div class="faq-a"><p><?= nl2br(c_inline($a), false) ?></p></div>
      </details>
      <?php endforeach ?>
    </div>
  </div>
</section>

<?php partial('page_head', [
    'eyebrow'   => t('Notre histoire', 'Our history'),
    'h1'        => t('Huit générations de vignerons <em>depuis 1847.</em>', 'Eight generations of winegrowers <em>since 1847.</em>'),
    'lead_slot' => 'histoire.accroche',
]); ?>

<section class="split">
  <div class="shell split-in">
    <div class="split-media reveal">
      <?php partial('photo', ['slot' => 'histoire-famille', 'alt' => t('Thierry, Denis, Raphaël et Mathis Labuzan', 'Thierry, Denis, Raphaël and Mathis Labuzan'), 'label' => t('Les quatre vignerons', 'The four winegrowers'), 'ratio' => '4/5', 'eager' => true]); ?>
    </div>
    <div class="split-copy">
      <?php partial('sec_head', ['eyebrow' => 'Portets · 1847', 'title' => t('Une famille, <em>une terre.</em>', 'One family, <em>one land.</em>')]); ?>
      <?= cp('histoire.intro', ['class' => 'prose reveal']) ?>
    </div>
  </div>
</section>

<?php if ($frise = c_pairs('histoire.frise')): ?>
<section <?= c_wrap_attrs('histoire.frise', 'timeline') ?>>
  <div class="shell">
    <?php partial('sec_head', ['eyebrow' => t('Repères', 'Milestones'), 'title' => t('De 1847 <em>à aujourd’hui.</em>', 'From 1847 <em>to today.</em>'), 'center' => true]); ?>
    <ol class="tl">
      <?php foreach ($frise as [$date, $evt]): ?><li class="reveal"><b><?= e($date) ?></b><span><?= e($evt) ?></span></li><?php endforeach ?>
    </ol>
  </div>
</section>
<?php endif ?>

<section class="text-block">
  <div class="shell narrow">
    <?php partial('sec_head', ['eyebrow' => t('La septième génération', 'The seventh generation'), 'slot' => 'histoire.batisseurs_title']); ?>
    <?= cp('histoire.batisseurs', ['class' => 'prose reveal']) ?>
  </div>
</section>

<section class="text-block text-alt">
  <div class="shell narrow">
    <?php partial('sec_head', ['eyebrow' => t('La huitième génération', 'The eighth generation'), 'slot' => 'histoire.heritage_title']); ?>
    <?= cp('histoire.heritage', ['class' => 'prose reveal']) ?>
  </div>
</section>

<section class="portraits">
  <div class="shell portraits-in">
    <?php foreach ([['raphael', 'Raphaël', t('Commercial et assistant maître de chai', 'Sales and assistant cellar master'), t('Raphaël Labuzan au chai à barriques', 'Raphaël Labuzan in the barrel cellar'), t('Raphaël au chai à barriques', 'Raphaël in the barrel cellar')],
                    ['mathis', 'Mathis', t('Au cœur du travail de la vigne', 'At the heart of vineyard work'), t('Mathis Labuzan dans les vignes', 'Mathis Labuzan in the vineyard'), t('Mathis dans les vignes', 'Mathis in the vineyard')]] as [$k, $name, $role, $alt, $label]): ?>
    <article class="portrait reveal" id="<?= e($k) ?>">
      <?php partial('photo', ['slot' => 'histoire-' . $k, 'alt' => $alt, 'label' => $label, 'ratio' => '4/5']); ?>
      <div class="portrait-copy">
        <p class="portrait-role"><?= e($role) ?></p>
        <h3><?= e($name) ?> <em>Labuzan</em></h3>
        <?= cx('blockquote', 'histoire.' . $k . '_quote', ['class' => 'quote']) ?>
        <?= cp('histoire.' . $k, ['class' => 'prose']) ?>
        <?php if (c('histoire.' . $k . '_long') !== ''): ?>
        <details class="more">
          <summary><?= e(t('Lire son parcours', 'Read about his path')) ?></summary>
          <?= cp('histoire.' . $k . '_long') ?>
        </details>
        <?php endif ?>
      </div>
    </article>
    <?php endforeach ?>
  </div>
</section>

<section class="text-block">
  <div class="shell narrow">
    <?php partial('sec_head', ['eyebrow' => t('Trois générations', 'Three generations'), 'slot' => 'histoire.quotidien_title']); ?>
    <?= cp('histoire.quotidien', ['class' => 'prose reveal']) ?>
    <div class="reveal"><?php partial('photo', ['slot' => 'histoire-archive', 'alt' => t('Archive de la famille Labuzan', 'Labuzan family archive'), 'label' => t('Archive familiale', 'Family archive'), 'ratio' => '3/2']); ?></div>
  </div>
</section>

<?php if (c('histoire.manifeste') !== ''): ?>
<section class="manifesto">
  <div class="shell narrow">
    <?= cp('histoire.manifeste', ['class' => 'prose manifesto-t reveal']) ?>
    <p class="manifesto-sign reveal">— Raphaël &amp; Mathis Labuzan</p>
  </div>
</section>
<?php endif ?>

<?php partial('cta_band', [
    'title' => t('Et si nous faisions <em>connaissance ?</em>', 'Shall we <em>meet?</em>'),
    'text'  => t('Venez découvrir la propriété et déguster nos vins, gratuitement et sur réservation.', 'Come and discover the estate and taste our wines, free of charge and by reservation.'),
    'ctas'  => [[t('Réserver une visite gratuite', 'Book a free visit'), url('visites') . '#reserver'], [t('Nos vins', 'Our wines'), url('gravieres') . '#cuvees']],
]); ?>

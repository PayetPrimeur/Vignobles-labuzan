<?php partial('page_head', [
    'eyebrow'   => t('Notre histoire', 'Our history'),
    'h1'        => t('<strong>Huit générations</strong> de vignerons <em>depuis 1847.</em>', '<strong>Eight generations</strong> of winegrowers <em>since 1847.</em>'),
    'lead_slot' => 'histoire.accroche',
    'bg'        => 'histoire-hero',
    'ghost'     => '1847',
    'ctas'      => [[t('Réserver une visite gratuite', 'Book a free visit'), url('visites') . '#reserver'], [t('Découvrir nos vins', 'Discover our wines'), url('gravieres') . '#cuvees']],
]); ?>

<section class="split">
  <div class="shell split-in">
    <div class="split-media reveal">
      <?php partial('photo', ['slot' => 'histoire-famille', 'alt' => t('Thierry, Denis, Raphaël et Mathis Labuzan', 'Thierry, Denis, Raphaël and Mathis Labuzan'), 'label' => t('Les quatre vignerons', 'The four winegrowers'), 'ratio' => '4/5']); ?>
    </div>
    <div class="split-copy">
      <?php partial('sec_head', ['eyebrow' => 'Portets · 1847', 'title' => t('<strong>Une famille</strong>, <em>une terre.</em>', '<strong>One family</strong>, <em>one land.</em>')]); ?>
      <?= cp('histoire.intro', ['class' => 'prose prose-lg reveal']) ?>
    </div>
  </div>
</section>

<?php partial('timeline'); ?>

<section class="portraits">
  <div class="shell">
    <div class="portraits-head">
      <?php partial('sec_head', ['eyebrow' => t('La huitième génération', 'The eighth generation'), 'slot' => 'histoire.heritage_title']); ?>
      <?= cp('histoire.heritage', ['class' => 'prose reveal']) ?>
    </div>
    <div class="portraits-in">
      <?php foreach ([['raphael', 'Raphaël', t('Commercial et assistant maître de chai', 'Sales and assistant cellar master'), t('Raphaël Labuzan au chai à barriques', 'Raphaël Labuzan in the barrel cellar'), t('Raphaël au chai à barriques', 'Raphaël in the barrel cellar')],
                      ['mathis', 'Mathis', t('Au cœur du travail de la vigne', 'At the heart of vineyard work'), t('Mathis Labuzan dans les vignes', 'Mathis Labuzan in the vineyard'), t('Mathis dans les vignes', 'Mathis in the vineyard')]] as $i => [$k, $name, $role, $alt, $label]): ?>
      <article class="portrait reveal" id="<?= e($k) ?>" style="--d:<?= $i * 150 ?>ms">
        <div class="portrait-media">
          <?php partial('photo', ['slot' => 'histoire-' . $k, 'alt' => $alt, 'label' => $label, 'ratio' => '4/5']); ?>
          <h3><?= e($name) ?> <em>Labuzan</em></h3>
        </div>
        <div class="portrait-copy">
          <p class="portrait-role"><?= e($role) ?></p>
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
  </div>
</section>

<?php if (c('histoire.manifeste') !== ''): $mimg = media_url('histoire-archive'); ?>
<section class="manifesto">
  <div class="manifesto-bg" aria-hidden="true"><?php if ($mimg !== null): ?><img src="<?= e($mimg) ?>" alt="" loading="lazy" decoding="async" data-par><?php endif ?></div>
  <div class="shell narrow">
    <?= cx('p', 'histoire.quotidien', ['class' => 'manifesto-lead reveal']) ?>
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

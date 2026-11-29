<?php
$s   = $wine['slug'];
$ch  = chateaux()[$wine['chateau']];
$hue = wine_hue($wine);
$h1  = e($wine['name']);
if (str_starts_with($wine['name'], $ch['name'] . ' ')) $h1 = e($ch['name']) . ' <em>' . e(substr($wine['name'], strlen($ch['name']) + 1)) . '</em>';
$slot = fn(string $f): string => 'vin.' . $s . '.' . $f;
$pdf = media_url('pdf-' . $s . '-' . lang()) ?? media_url('pdf-' . $s . '-fr');
$essentials = array_filter([
    t('Appellation', 'Appellation')     => $wine['appellation'] !== '' ? [$wine['appellation']] : [],
    t('Assemblage', 'Blend')            => c_lines($slot('assemblage')),
    t('Vignoble', 'Vineyard')           => c_lines($slot('vignoble')),
    t('Production', 'Production')       => c_lines($slot('production')),
    t('Certification', 'Certification') => c($slot('certification')) !== '' ? [c($slot('certification'))] : [],
]);
$essential_slots = [t('Production', 'Production') => $slot('production'), t('Certification', 'Certification') => $slot('certification')];
$tasting = array_filter([t('Robe', 'Colour') => $slot('robe'), t('Nez', 'Nose') => $slot('nez'), t('Bouche', 'Palate') => $slot('bouche')], fn($sl) => c($sl) !== '');
$making  = array_filter([t('Vinification', 'Winemaking') => $slot('vinification'), t('Élevage', 'Ageing') => $slot('elevage')], fn($sl) => c($sl) !== '');
$service = array_filter([t('Service', 'Serving') => $slot('service'), t('Garde', 'Cellaring') => $slot('garde'), t('Accords', 'Food pairing') => $slot('accords')], fn($sl) => c($sl) !== '');
$figures = array_slice(c_pairs($slot('chiffres')), 0, 4);
$chrono  = c_pairs($slot('chronologie'));
$analyses = c_pairs($slot('analyses'));
$awards  = c_pairs($slot('palmares'));
$has_vintage = c($slot('citation')) !== '' || $figures || c($slot('climat')) !== '' || c($slot('vigne')) !== '' || $chrono;
?>
<nav class="crumbs shell" aria-label="<?= e(t('Fil d’Ariane', 'Breadcrumb')) ?>">
  <a href="<?= e(url('home')) ?>"><?= e(t('Accueil', 'Home')) ?></a><span aria-hidden="true">/</span>
  <a href="<?= e(url($ch['route'])) ?>"><?= e($ch['name']) ?></a><span aria-hidden="true">/</span>
  <span aria-current="page"><?= e($wine['name']) ?></span>
</nav>

<section class="wine-hero" style="--hue:<?= e($hue) ?>;--tint:<?= e(wine_tint($wine)) ?>">
  <span class="ghost" aria-hidden="true">Labuzan</span>
  <div class="shell wine-hero-in">
    <div class="wine-copy">
      <p class="eyebrow reveal"><span><?= e(t('Famille vigneronne depuis 1847', 'Winegrowing family since 1847')) ?></span></p>
      <h1 class="reveal"><?= $h1 ?></h1>
      <p class="wine-line reveal">
        <span><?= e(wine_color_label($wine['color'])) ?></span>
        <?php if ($wine['appellation'] !== ''): ?><b><?= e($wine['appellation']) ?></b><?php endif ?>
        <?php if ($wine['vintage'] !== ''): ?><span><?= e($wine['vintage']) ?></span><?php endif ?>
      </p>
      <?= cx('p', $slot('signature'), ['class' => 'wine-sig reveal']) ?>
      <?= cx('p', $slot('accroche'), ['class' => 'wine-hook reveal']) ?>
      <div class="ctas reveal">
        <?php if ($wine['available']): ?><a class="btn btn-solid" href="<?= e(url('acheter')) ?>?vin=<?= e($s) ?>#commande"><?= e(t('Demander ce vin', 'Request this wine')) ?></a><?php endif ?>
        <?php if ($pdf): ?><a class="btn" href="<?= e($pdf) ?>" target="_blank" rel="noopener"><?= e(t('Fiche technique (PDF)', 'Technical sheet (PDF)')) ?></a><?php endif ?>
        <?php if (!$wine['available'] || !$pdf): ?><a class="btn" href="<?= e(url($ch['route'])) ?>"><?= e($ch['name']) ?></a><?php endif ?>
      </div>
      <?php if ($wine['direct_only']): ?><p class="wine-note reveal"><?= e(t('Disponible exclusivement en vente directe, auprès de notre famille, à Portets.', 'Available only through direct sales, from our family in Portets.')) ?></p><?php endif ?>
    </div>
    <div class="wine-media reveal">
      <?php if ($wine['vintage'] !== ''): ?><span class="wine-year" aria-hidden="true"><?php foreach (str_split($wine['vintage']) as $d): ?><span><?= e($d) ?></span><?php endforeach ?></span><?php endif ?>
      <?php partial('photo', ['slot' => 'vin-' . $s, 'alt' => $wine['name'] . ' ' . $wine['vintage'], 'label' => t('Bouteille, millésime exact', 'Bottle, exact vintage'), 'ratio' => '1/2', 'eager' => true]); ?>
    </div>
  </div>
</section>

<?php if ($essentials): ?>
<section class="essentials" style="--hue:<?= e($hue) ?>">
  <div class="shell">
    <p class="kicker reveal"><?= e(t('L’essentiel', 'At a glance')) ?></p>
    <dl class="ess reveal">
      <?php foreach ($essentials as $label => $lines): ?>
      <div<?= isset($essential_slots[$label]) ? c_wrap_attrs($essential_slots[$label]) : '' ?>><dt><?= e($label) ?></dt><dd><?= implode('<br>', array_map('e', $lines)) ?></dd></div>
      <?php endforeach ?>
    </dl>
  </div>
</section>
<?php endif ?>

<?php if (c($slot('histoire')) !== '' || c($slot('terroir')) !== ''): ?>
<section class="text-block">
  <div class="shell narrow">
    <p class="kicker reveal"><?= e(t('La cuvée', 'The wine')) ?></p>
    <?= cp($slot('histoire'), ['class' => 'prose prose-lg reveal']) ?>
    <?php if (c($slot('terroir')) !== ''): ?>
    <h2 class="h-sub reveal"><?= e(t('Le terroir', 'The terroir')) ?></h2>
    <?= cp($slot('terroir'), ['class' => 'prose reveal']) ?>
    <?php endif ?>
  </div>
</section>
<?php endif ?>

<?php if ($has_vintage): ?>
<section class="vintage" style="--hue:<?= e($hue) ?>">
  <div class="shell">
    <header class="vintage-head reveal">
      <p class="kicker"><?= e(t('Le millésime', 'The vintage')) ?></p>
      <h2><span class="vintage-y"><?= e($wine['vintage']) ?></span><?php if (c($slot('citation')) !== ''): ?><span class="vintage-sep" aria-hidden="true"></span><q<?= c_wrap_attrs($slot('citation'), 'vintage-q') ?> lang="fr"><?= e(c($slot('citation'))) ?></q><?php endif ?></h2>
      <?php if (c($slot('citation')) !== ''): ?>
      <p class="vintage-src"><?= e(c($slot('citation_auteur'))) ?><?php if (c($slot('citation_intro')) !== ''): ?> — <?= e(c($slot('citation_intro'))) ?><?php endif ?></p>
      <?php endif ?>
    </header>
    <?php if ($figures): ?>
    <dl <?= c_wrap_attrs($slot('chiffres'), 'figures reveal') ?>>
      <?php foreach ($figures as [$v, $l]): ?><div><dt><?= e($v) ?></dt><dd><?= e($l) ?></dd></div><?php endforeach ?>
    </dl>
    <?php endif ?>
    <div class="vintage-cols">
      <?php if (c($slot('climat')) !== ''): ?><div class="reveal"><h3><?= e(t('Le climat', 'The weather')) ?></h3><?= cp($slot('climat')) ?></div><?php endif ?>
      <?php if (c($slot('vigne')) !== ''): ?><div class="reveal"><h3><?= e(t('La vigne', 'The vine')) ?></h3><?= cp($slot('vigne')) ?></div><?php endif ?>
    </div>
    <?php if ($chrono): ?>
    <ol class="pheno reveal" aria-label="<?= e(t('Frise du millésime', 'Vintage timeline')) ?>">
      <?php foreach ($chrono as [$when, $what]): ?><li><b><?= e($when) ?></b><span><?= e($what) ?></span></li><?php endforeach ?>
    </ol>
    <?php endif ?>
  </div>
</section>
<?php endif ?>

<?php if ($tasting || c($slot('degustation')) !== '' || $service): ?>
<section class="sheet" style="--hue:<?= e($hue) ?>">
  <div class="shell sheet-in">
    <?php if ($tasting || c($slot('degustation')) !== ''): ?>
    <div class="sheet-block reveal">
      <h2><?= t('<strong>Dégustation</strong>', '<strong>Tasting</strong> notes') ?></h2>
      <?php if ($tasting): ?><dl class="rows"><?php foreach ($tasting as $label => $sl): ?><div<?= c_wrap_attrs($sl) ?>><dt><?= e($label) ?></dt><dd><?= c_inline(c($sl)) ?></dd></div><?php endforeach ?></dl><?php endif ?>
      <?= cp($slot('degustation')) ?>
    </div>
    <?php endif ?>
    <?php if ($service): ?>
    <div class="sheet-block reveal">
      <h2><?= t('<strong>Service</strong> & accords', '<strong>Serving</strong> & pairing') ?></h2>
      <dl class="rows"><?php foreach ($service as $label => $sl): ?><div<?= c_wrap_attrs($sl) ?>><dt><?= e($label) ?></dt><dd><?= c_inline(c($sl)) ?></dd></div><?php endforeach ?></dl>
    </div>
    <?php endif ?>
  </div>
</section>
<?php endif ?>

<?php if ($making || $analyses || $pdf): ?>
<section class="tech" style="--hue:<?= e($hue) ?>">
  <div class="shell">
    <details class="tech-box reveal">
      <summary><span><span class="kicker"><?= e(t('Pour aller plus loin', 'Going further')) ?></span><span class="tech-t"><?= t('Fiche <em>technique</em>', 'Technical <em>sheet</em>') ?></span></span><span class="faq-plus" aria-hidden="true"></span></summary>
      <div class="tech-in">
        <?php if ($making): ?>
        <div>
          <h3><?= e(t('Vinification & élevage', 'Winemaking & ageing')) ?></h3>
          <dl class="rows"><?php foreach ($making as $label => $sl): ?><div<?= c_wrap_attrs($sl) ?>><dt><?= e($label) ?></dt><dd><?= nl2br(c_inline(c($sl)), false) ?></dd></div><?php endforeach ?></dl>
        </div>
        <?php endif ?>
        <?php if ($analyses): ?>
        <div <?= c_wrap_attrs($slot('analyses')) ?>>
          <h3><?= e(t('Analyses', 'Analyses')) ?></h3>
          <dl class="analyses"><?php foreach ($analyses as [$v, $l]): ?><div><dt><?= e($v) ?></dt><dd><?= e($l) ?></dd></div><?php endforeach ?></dl>
        </div>
        <?php endif ?>
        <?php if ($pdf): ?><p><a class="btn" href="<?= e($pdf) ?>" target="_blank" rel="noopener"><?= e(t('Télécharger la fiche (PDF)', 'Download the sheet (PDF)')) ?></a></p><?php endif ?>
      </div>
    </details>
  </div>
</section>
<?php endif ?>

<?php if (c($slot('temoignage')) !== ''): ?>
<section class="witness">
  <div class="shell narrow"><?= cx('blockquote', $slot('temoignage'), ['class' => 'quote quote-lg reveal']) ?></div>
</section>
<?php endif ?>

<?php if ($awards): ?>
<section class="lab" style="--hue:<?= e($hue) ?>">
  <div class="shell">
    <div <?= c_wrap_attrs($slot('palmares'), 'reveal') ?>>
      <p class="kicker"><?= e(t('Palmarès', 'Awards')) ?></p>
      <ul class="awards"><?php foreach ($awards as [$a, $b]): ?><li><b><?= e($a) ?></b><span><?= e($b) ?></span></li><?php endforeach ?></ul>
    </div>
  </div>
</section>
<?php endif ?>

<?php partial('cta_band', [
    'title' => t('Déguster ce vin <em>à la propriété.</em>', 'Taste this wine <em>at the estate.</em>'),
    'text'  => t('Visite et dégustation gratuites à Portets, sur réservation. Nos vins sont disponibles au caveau et sur demande de commande.', 'Free visit and tasting in Portets, by reservation. Our wines are available at the cellar door and by order request.'),
    'ctas'  => [[t('Réserver une visite gratuite', 'Book a free visit'), url('visites') . '#reserver'], [t('Commander en ligne', 'Order online'), url('acheter')]],
]); ?>

<?php $others = array_filter(wines_of($wine['chateau']), fn($o) => $o['slug'] !== $s); if ($others): ?>
<section class="estates">
  <div class="shell">
    <?php partial('sec_head', ['eyebrow' => $ch['name'], 'title' => t('Les autres cuvées <em>de la propriété.</em>', 'The estate’s <em>other wines.</em>'), 'center' => true]); ?>
    <div class="wgrid wgrid-<?= count($others) ?>"><?php foreach ($others as $o) partial('wine_card', ['w' => $o]); ?></div>
  </div>
</section>
<?php endif ?>

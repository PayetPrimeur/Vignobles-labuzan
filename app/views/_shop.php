<?php /** @var ?string $chateau */
$chateau = $chateau ?? null;
$all = $chateau !== null ? wines_of($chateau) : array_map(fn($s) => wine($s), array_keys(wines()));
$cats = ['rouge' => t('Vins rouges', 'Red wines'), 'blanc' => t('Vins blancs', 'White wines')];
$groups = [];
foreach ($cats as $ck => $cl) {
    $items = array_filter($all, fn($w) => $w['color'] === $ck);
    if ($items) $groups[$ck] = ['label' => $cl, 'items' => $items];
}
$active = isset($groups[(string)($_GET['cat'] ?? '')]) ? (string)$_GET['cat'] : null;
$base = url($chateau !== null ? chateaux()[$chateau]['route'] : 'acheter');
$hue = $chateau !== null ? chateaux()[$chateau]['hue'] : 'var(--vert)';
?>
<section class="shop" id="cuvees" style="--hue:<?= e($hue) ?>">
  <div class="shell">
    <div class="shop-head">
      <div>
        <p class="eyebrow reveal"><span><?= e(t('Nos cuvées', 'Our wines')) ?></span></p>
        <h2 class="reveal"><?= $chateau !== null ? t('<strong>Les vins</strong> <em>de la propriété.</em>', 'The estate’s <strong>wines.</strong>') : t('<strong>Les vins</strong> <em>de la famille.</em>', 'The family’s <strong>wines.</strong>') ?></h2>
      </div>
      <div class="shop-cta reveal">
        <p><?= e(t('Tarifs, disponibilités et livraison : demandez-nous, nous vous répondons rapidement.', 'Prices, availability and delivery: ask us and we will reply quickly.')) ?></p>
        <a class="lnk" href="<?= $chateau !== null ? e(url('acheter')) : '' ?>#commande"><?= e(t('Faire une demande de commande', 'Send an order request')) ?> →</a>
      </div>
    </div>
    <?php if (count($groups) > 1): ?>
    <nav class="cfilter reveal" aria-label="<?= e(t('Catégories', 'Categories')) ?>">
      <a href="<?= e($base) ?>#cuvees"<?= $active === null ? ' aria-current="true"' : '' ?>><?= e(t('Toutes', 'All')) ?></a>
      <?php foreach ($groups as $ck => $g): ?><a href="<?= e($base) ?>?cat=<?= e($ck) ?>#cuvees"<?= $active === $ck ? ' aria-current="true"' : '' ?>><?= e($g['label']) ?></a><?php endforeach ?>
    </nav>
    <?php endif ?>
    <?php if (!$groups): ?><p class="pempty"><?= e(t('Les cuvées de cette propriété arrivent bientôt.', 'This estate’s wines are coming soon.')) ?></p><?php endif ?>
    <?php foreach ($groups as $ck => $g): if ($active !== null && $active !== $ck) continue; ?>
    <section class="crow">
      <?php if (count($groups) > 1): ?><h3 class="crow-title"><?= e($g['label']) ?> <small><?= count($g['items']) ?></small></h3><?php endif ?>
      <div class="cslider" data-cslider>
        <button type="button" class="cs-btn cs-prev" aria-label="<?= e(t('Cuvées précédentes', 'Previous wines')) ?>" hidden><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="m15 5-7 7 7 7"/></svg></button>
        <div class="pgrid">
          <?php foreach ($g['items'] as $w): partial('pcard', ['w' => $w]); endforeach ?>
        </div>
        <button type="button" class="cs-btn cs-next" aria-label="<?= e(t('Cuvées suivantes', 'Next wines')) ?>" hidden><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="m9 5 7 7-7 7"/></svg></button>
      </div>
    </section>
    <?php endforeach ?>
  </div>
</section>

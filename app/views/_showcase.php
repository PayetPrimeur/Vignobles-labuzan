<?php /** @var string $chateau */
$list = array_values(array_map(fn($w) => wine($w['slug']), wines_of($chateau)));
$ch = chateaux()[$chateau];
$n = count($list);
if (!$n): ?>
<section class="wshow-empty" id="cuvees"><div class="shell"><p class="pempty"><?= e(t('Les cuvées de cette propriété arrivent bientôt.', 'This estate’s wines are coming soon.')) ?></p></div></section>
<?php return; endif;
$bg = media_url($chateau . '-hero');
?>
<section class="wshow" id="cuvees" data-wshow style="--n:<?= $n ?>;--panel:<?= e(wine_panel($list[0])) ?>" aria-label="<?= e(t('Les cuvées', 'The wines') . ' — ' . $ch['name']) ?>">
  <div class="ws-pin">
    <div class="ws-left" aria-hidden="true"><?php if ($bg !== null): ?><img class="ws-fond" src="<?= e($bg) ?>" alt="" loading="lazy" decoding="async"><?php endif ?></div>
    <div class="ws-panel" aria-hidden="true"></div>
    <p class="ws-head"><span><?= e(t('Nos cuvées', 'Our wines')) ?></span><b><?= e($ch['name']) ?></b></p>
    <div class="ws-stage">
      <?php foreach ($list as $i => $w):
        $sl = fn(string $f): string => 'vin.' . $w['slug'] . '.' . $f;
        $u = url('vin', ['slug' => $w['slug']]);
        $blend = c_lines($sl('assemblage'));
        $notes = array_filter([t('Service', 'Serving') => c($sl('service')), t('Garde', 'Cellaring') => c($sl('garde'))], fn($v) => $v !== '');
      ?>
      <article class="ws-item<?= $i === 0 ? ' on' : '' ?>" data-ws-item data-panel="<?= e(wine_panel($w)) ?>" style="--hue:<?= e(wine_hue($w)) ?>">
        <div class="ws-copy">
          <p class="ws-k"><span class="dot dot-<?= e($w['color']) ?>" aria-hidden="true"></span><?= e(trim(($w['appellation'] !== '' ? $w['appellation'] . ' · ' : '') . wine_color_label($w['color']) . ($w['vintage'] !== '' ? ' · ' . $w['vintage'] : ''))) ?></p>
          <h3 class="ws-t"><span><a href="<?= e($u) ?>"><?= e($w['short']) ?></a></span></h3>
          <?php if ($w['signature'] !== ''): ?><p class="ws-sig"><?= e($w['signature']) ?></p><?php endif ?>
          <?= cx('p', $sl('accroche'), ['class' => 'ws-txt']) ?>
          <?php if ($blend): ?><ul class="ws-blend"><?php foreach ($blend as $b): ?><li><?= e($b) ?></li><?php endforeach ?></ul><?php endif ?>
          <div class="ws-ctas">
            <a class="btn btn-solid" href="<?= e($u) ?>"><?= e(t('Découvrir ce vin', 'Discover this wine')) ?></a>
            <?php if ($w['available']): ?><a class="lnk" href="<?= e(url('acheter')) ?>?vin=<?= e($w['slug']) ?>#commande"><?= e(t('Demander ce vin', 'Request this wine')) ?> →</a><?php endif ?>
          </div>
        </div>
        <div class="ws-bottle"><?php partial('bottle', ['w' => $w, 'eager' => $i === 0]); ?></div>
        <?php if ($notes): ?>
        <dl class="ws-note">
          <?php foreach ($notes as $lbl => $v): ?><div><dt><?= e($lbl) ?></dt><dd><?= e($v) ?></dd></div><?php endforeach ?>
        </dl>
        <?php endif ?>
        <p class="ws-meta"><span><?= e(wine_color_label($w['color'])) ?></span><b><?= e($w['vintage']) ?></b></p>
      </article>
      <?php endforeach ?>
    </div>
    <?php if ($n > 1): ?>
    <nav class="ws-nav" aria-label="<?= e(t('Choisir une cuvée', 'Choose a wine')) ?>">
      <p class="ws-count"><b data-ws-num>01</b><span>/ <?= sprintf('%02d', $n) ?></span></p>
      <ol>
        <?php foreach ($list as $i => $w): ?><li><button type="button" data-ws-go="<?= $i ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>><?= e($w['short']) ?></button></li><?php endforeach ?>
      </ol>
      <span class="ws-bar"><i data-ws-bar></i></span>
    </nav>
    <?php endif ?>
  </div>
</section>

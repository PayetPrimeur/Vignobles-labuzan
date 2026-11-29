<?php
$c   = chateaux()[$wine['chateau']];
$hue = $wine['chateau'] === 'martignac' ? 'var(--ardoise)' : ($wine['color'] === 'rouge' ? 'var(--bordeaux)' : 'var(--vert)');
$h1  = e($wine['name']);
if (str_starts_with($wine['name'], $c['name'] . ' ')) $h1 = e($c['name']) . ' <em>' . e(substr($wine['name'], strlen($c['name']) + 1)) . '</em>';
?>
<section class="wine-hero" style="--hue:<?= e($hue) ?>">
  <div class="shell wine-hero-in">
    <div class="wine-copy">
      <p class="eyebrow reveal"><span><?= e(t('Famille vigneronne depuis 1847', 'Winegrowing family since 1847')) ?></span></p>
      <h1 class="reveal"><?= $h1 ?></h1>
      <p class="wine-line reveal">
        <span><?= e(wine_color_label($wine['color'])) ?></span>
        <?php if ($wine['appellation'] !== ''): ?><b><?= e($wine['appellation']) ?></b><?php endif ?>
        <span><?= (int)$wine['vintage'] ?></span>
      </p>
      <p class="wine-sig reveal"><?= e($wine['signature']) ?></p>
      <div class="ctas reveal">
        <a class="btn btn-solid" href="<?= e(url('acheter')) ?>"><?= e(t('Commander ce vin', 'Order this wine')) ?></a>
        <a class="btn" href="<?= e(url($c['route'])) ?>"><?= e($c['name']) ?></a>
      </div>
    </div>
    <div class="wine-media reveal">
      <span class="wine-year" aria-hidden="true"><?php foreach (str_split((string)$wine['vintage']) as $d): ?><span><?= e($d) ?></span><?php endforeach ?></span>
      <?php partial('photo', ['src' => null, 'alt' => $wine['name'] . ' ' . $wine['vintage'], 'label' => t('Bouteille, millésime exact', 'Bottle, exact vintage'), 'ratio' => '1/2', 'eager' => true]); ?>
    </div>
  </div>
</section>
<?php partial('todo', ['step' => 'étape 5', 'items' => array_values(array_filter([
    $wine['approved'] ? null : 'Signature « ' . $wine['signature'] . ' » proposée : à valider par le client',
    $wine['appellation'] === '' ? 'Appellation à confirmer sur l’étiquette' : null,
    'Gabarit complet : l’essentiel, le millésime et sa citation, frise des saisons, vinification, dégustation, service, analyses, palmarès, FAQ',
]))]); ?>

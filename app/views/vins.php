<?php partial('page_head', [
    'eyebrow' => t('Nos vins', 'Our wines'),
    'h1'      => t('Deux propriétés, <em>six cuvées.</em>', 'Two estates, <em>six wines.</em>'),
    'lead'    => t('Graves rouges et blancs secs, Bordeaux Supérieur rouge : le Château des Gravières et le Château Martignac.', 'Red and dry white Graves, red Bordeaux Supérieur: Château des Gravières and Château Martignac.'),
]); ?>
<section class="shell wine-list">
  <?php foreach (chateaux() as $key => $c): ?>
  <div class="wl-group reveal" style="--hue:<?= e($c['hue']) ?>">
    <h2><a href="<?= e(url($c['route'])) ?>"><?= e($c['name']) ?></a></h2>
    <ul>
      <?php foreach (wines_of($key) as $w): ?>
      <li><a href="<?= e(url('vin', ['slug' => $w['slug']])) ?>"><span class="dot dot-<?= e($w['color']) ?>" aria-hidden="true"></span><span class="wl-name"><?= e($w['short']) ?></span><span class="wl-meta"><?= e(trim(($w['appellation'] !== '' ? $w['appellation'] . ' · ' : '') . wine_color_label($w['color']))) ?></span></a></li>
      <?php endforeach ?>
    </ul>
  </div>
  <?php endforeach ?>
</section>
<?php partial('todo', ['step' => 'étape 6', 'items' => ['Cartes bouteilles (packshots des millésimes exacts à fournir)', 'Lien vers la demande de commande']]); ?>

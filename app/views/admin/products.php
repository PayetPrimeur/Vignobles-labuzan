<div class="bar"><h1>Produits</h1><a class="btn" href="/admin/produit.php">+ Nouveau produit</a></div>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<p class="hint">Chaque produit apparaît sur la page de son château, classé par couleur, et possède sa propre fiche. Pour les textes de la fiche (millésime, dégustation, analyses…), cliquez sur « Fiche » ; pour les photos de la bouteille, sur « Photos ».</p>
<?php foreach (chateaux() as $ck => $c): ?>
<section class="adm-sec">
  <h2><?= e($c['name']) ?></h2>
  <table class="tbl">
    <thead><tr><th>Ordre</th><th>Produit</th><th>Couleur</th><th>État</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): if ($r['chateau'] !== $ck) continue; ?>
      <tr>
        <td><form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-line btn-xs" name="do" value="up" type="submit" aria-label="Monter">↑</button><button class="btn btn-line btn-xs" name="do" value="down" type="submit" aria-label="Descendre">↓</button></form></td>
        <td><strong><?= e($r['name']) ?></strong><br><small class="muted"><?= e(url('vin', ['slug' => $r['slug']], 'fr')) ?></small></td>
        <td><?= $r['color'] === 'blanc' ? 'Blanc' : 'Rouge' ?></td>
        <td><span class="rtag <?= $r['status'] === 'published' ? 'rtag-new' : '' ?>"><?= $r['status'] === 'published' ? 'Publié' : 'Masqué' ?></span></td>
        <td class="acts">
          <a class="btn btn-line btn-xs" href="/admin/produit.php?id=<?= (int)$r['id'] ?>">Modifier</a>
          <a class="btn btn-line btn-xs" href="/admin/editeur.php?page=vin-<?= e(rawurlencode($r['slug'])) ?>">Fiche</a>
          <a class="btn btn-line btn-xs" href="/admin/editeur.php?page=vin-<?= e(rawurlencode($r['slug'])) ?>&amp;onglet=images">Photos</a>
          <form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <button class="btn btn-line btn-xs" name="do" value="toggle" type="submit"><?= $r['status'] === 'published' ? 'Masquer' : 'Publier' ?></button>
            <button class="btn del btn-xs" name="do" value="delete" type="submit" data-confirm="Supprimer définitivement « <?= e($r['name']) ?> », ses textes et ses photos ?">Supprimer</button>
          </form>
        </td>
      </tr>
    <?php endforeach ?>
    </tbody>
  </table>
</section>
<?php endforeach ?>

<div class="bar"><h1><?= $p ? 'Modifier le produit' : 'Nouveau produit' ?></h1><a class="btn btn-line" href="/admin/produits.php">← Tous les produits</a></div>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<?php if ($p): ?>
<p class="hint">Étapes suivantes : <a class="lnk" href="/admin/editeur.php?page=vin-<?= e(rawurlencode($p['slug'])) ?>">compléter la fiche (millésime, textes, dégustation…)</a> · <a class="lnk" href="/admin/editeur.php?page=vin-<?= e(rawurlencode($p['slug'])) ?>&amp;onglet=images">ajouter les photos de la bouteille</a> · <a class="lnk" href="<?= e(url('vin', ['slug' => $p['slug']], 'fr')) ?>" target="_blank" rel="noopener">voir la fiche sur le site</a></p>
<?php endif ?>
<form method="post" class="adm-card adm-form">
  <?= csrf_field() ?><?php if ($p): ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><?php endif ?>
  <label>Nom complet de la cuvée *
    <input type="text" name="name" maxlength="160" required value="<?= e($form['name']) ?>" placeholder="Château des Gravières Grand Vin Rouge"></label>
  <?php if (isset($errors['name'])): ?><p class="err"><?= e($errors['name']) ?></p><?php endif ?>
  <div class="two">
    <label>Nom court (carte, menu)
      <input type="text" name="short" maxlength="80" value="<?= e($form['short']) ?>" placeholder="Grand Vin Rouge"></label>
    <label>Nom court en anglais
      <input type="text" name="short_en" maxlength="80" value="<?= e($form['short_en']) ?>" placeholder="Grand Vin Red"></label>
  </div>
  <?php if (isset($errors['short'])): ?><p class="err"><?= e($errors['short']) ?></p><?php endif ?>
  <div class="two">
    <label>Château *
      <select name="chateau"><?php foreach (chateaux() as $k => $c): ?><option value="<?= e($k) ?>"<?= $form['chateau'] === $k ? ' selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach ?></select></label>
    <label>Couleur (catégorie) *
      <select name="color"><option value="rouge"<?= $form['color'] === 'rouge' ? ' selected' : '' ?>>Rouge</option><option value="blanc"<?= $form['color'] === 'blanc' ? ' selected' : '' ?>>Blanc</option></select></label>
  </div>
  <label>Adresse de la fiche (laisser vide pour la créer automatiquement)
    <input type="text" name="path" maxlength="80" value="<?= e($form['path']) ?>" placeholder="grand-vin-rouge"></label>
  <?php if (isset($errors['path'])): ?><p class="err"><?= e($errors['path']) ?></p><?php endif ?>
  <label class="inline"><input type="checkbox" name="direct_only" value="1"<?= (int)$form['direct_only'] === 1 ? ' checked' : '' ?>> Vendu exclusivement en vente directe (mention sur la fiche)</label>
  <label class="inline"><input type="checkbox" name="status" value="hidden"<?= $form['status'] === 'hidden' ? ' checked' : '' ?>> Masquer du site</label>
  <button class="btn btn-save" type="submit"><?= $p ? 'Enregistrer' : 'Créer le produit' ?></button>
</form>

<?php
require_admin();
$pdo = db();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$p = null;
if ($id > 0) {
    $st = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $st->execute([$id]);
    $p = $st->fetch() ?: null;
    if (!$p) redirect('/admin/produits.php');
}
$form = $p ?? ['name' => '', 'short' => '', 'short_en' => '', 'chateau' => 'gravieres', 'color' => 'rouge', 'direct_only' => 0, 'status' => 'published', 'path' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach (['name', 'short', 'short_en', 'chateau', 'color', 'path'] as $k) $form[$k] = trim((string)($_POST[$k] ?? ''));
    $form['direct_only'] = !empty($_POST['direct_only']) ? 1 : 0;
    $form['status'] = ($_POST['status'] ?? '') === 'hidden' ? 'hidden' : 'published';
    if (mb_strlen($form['name']) < 2 || mb_strlen($form['name']) > 160) $errors['name'] = 'Indiquez le nom complet de la cuvée (2 à 160 caractères).';
    if (mb_strlen($form['short']) > 80 || mb_strlen($form['short_en']) > 80) $errors['short'] = '80 caractères maximum.';
    if (!isset(chateaux()[$form['chateau']])) $errors['chateau'] = 'Choisissez le château.';
    if (!in_array($form['color'], ['rouge', 'blanc'], true)) $errors['color'] = 'Choisissez la couleur.';
    $form['path'] = slugify($form['path'] !== '' ? $form['path'] : ($form['short'] !== '' ? $form['short'] : $form['name']));
    $dup = $pdo->prepare('SELECT COUNT(*) FROM products WHERE chateau = ? AND path = ? AND id <> ?');
    $dup->execute([$form['chateau'], $form['path'], $id]);
    if ((int)$dup->fetchColumn() > 0) $errors['path'] = 'Cette adresse est déjà utilisée par une autre cuvée de ce château.';
    if (!$errors) {
        if ($p) {
            $pdo->prepare('UPDATE products SET name = ?, short = ?, short_en = ?, chateau = ?, color = ?, path = ?, direct_only = ?, status = ? WHERE id = ?')
                ->execute([$form['name'], $form['short'], $form['short_en'], $form['chateau'], $form['color'], $form['path'], $form['direct_only'], $form['status'], $id]);
            flash('Produit enregistré.');
            redirect('/admin/produit.php?id=' . $id);
        }
        $slug = $base = slugify($form['chateau'] . '-' . $form['path']);
        $n = 2;
        $chk = $pdo->prepare('SELECT COUNT(*) FROM products WHERE slug = ?');
        while (true) { $chk->execute([$slug]); if ((int)$chk->fetchColumn() === 0) break; $slug = $base . '-' . $n++; }
        $pos = $pdo->prepare('SELECT COALESCE(MAX(position), 0) + 1 FROM products WHERE chateau = ?');
        $pos->execute([$form['chateau']]);
        $pdo->prepare('INSERT INTO products (slug, chateau, path, name, short, short_en, color, direct_only, position, status, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?)')
            ->execute([$slug, $form['chateau'], $form['path'], $form['name'], $form['short'], $form['short_en'], $form['color'], $form['direct_only'], (int)$pos->fetchColumn(), $form['status'], now()]);
        flash('Produit créé. Complétez maintenant sa fiche (textes) et ses photos.');
        redirect('/admin/produit.php?id=' . (int)$pdo->lastInsertId());
    }
}
admin_render('product_edit', ['p' => $p, 'form' => $form, 'errors' => $errors, 'flash' => flash_pull()], $p ? 'Modifier · ' . $p['name'] : 'Nouveau produit');

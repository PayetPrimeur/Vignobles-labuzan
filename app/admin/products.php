<?php
require_admin();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $do = (string)($_POST['do'] ?? '');
    $st = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $st->execute([$id]);
    $p = $st->fetch();
    if ($p) {
        if ($do === 'up' || $do === 'down') {
            $sibs = $pdo->prepare('SELECT id FROM products WHERE chateau = ? ORDER BY position, id');
            $sibs->execute([$p['chateau']]);
            $ids = array_map('intval', array_column($sibs->fetchAll(), 'id'));
            $i = array_search($id, $ids, true);
            $j = $do === 'up' ? $i - 1 : $i + 1;
            if ($i !== false && isset($ids[$j])) { [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]]; }
            $upd = $pdo->prepare('UPDATE products SET position = ? WHERE id = ?');
            foreach ($ids as $pos => $pid) $upd->execute([$pos + 1, $pid]);
        } elseif ($do === 'toggle') {
            $pdo->prepare('UPDATE products SET status = ? WHERE id = ?')->execute([$p['status'] === 'published' ? 'hidden' : 'published', $id]);
            flash($p['status'] === 'published' ? 'Produit masqué du site.' : 'Produit publié.');
        } elseif ($do === 'delete') {
            product_delete($p);
            flash('Produit supprimé.');
        }
    }
    redirect('/admin/produits.php');
}

admin_render('products', ['rows' => products_all(true), 'flash' => flash_pull()], 'Produits');

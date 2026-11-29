<?php
require_admin();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $do = (string)($_POST['do'] ?? '');
    if ($do === 'done' || $do === 'new') {
        $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$do, $id]);
    } elseif ($do === 'delete') {
        $pdo->prepare('DELETE FROM orders WHERE id = ?')->execute([$id]);
        flash('Demande supprimée.');
    }
    redirect('/admin/demandes.php' . (($_POST['f'] ?? '') === 'new' ? '?status=new' : ''));
}

$only = ($_GET['status'] ?? '') === 'new';
$rows = $pdo->query('SELECT * FROM orders' . ($only ? " WHERE status = 'new'" : '') . ' ORDER BY created_at DESC, id DESC LIMIT 300')->fetchAll();
admin_render('orders', ['rows' => $rows, 'only' => $only, 'flash' => flash_pull()], 'Demandes de commande');

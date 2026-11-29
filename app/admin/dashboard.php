<?php
$pdo = db();
$counts = [
    'messages' => (int)$pdo->query("SELECT COUNT(*) FROM contacts WHERE status = 'new'")->fetchColumn(),
    'orders'   => (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'new'")->fetchColumn(),
    'pending'  => content_pending_count(),
];
admin_render('dashboard', ['counts' => $counts, 'flash' => flash_pull()], 'Tableau de bord');

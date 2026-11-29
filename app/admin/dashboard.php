<?php
$pdo = db();
$counts = [
    'messages' => (int)$pdo->query("SELECT COUNT(*) FROM contacts WHERE status = 'new'")->fetchColumn(),
];
admin_render('dashboard', ['counts' => $counts, 'flash' => flash_pull()], 'Tableau de bord');

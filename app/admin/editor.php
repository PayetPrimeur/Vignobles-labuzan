<?php
require_admin();
$pages = editor_pages();
$key = (string)($_GET['page'] ?? 'home');
if (!isset($pages[$key])) $key = 'home';
$lang = ($_GET['lang'] ?? '') === 'en' ? 'en' : 'fr';
$boot = [
    'page' => $key, 'lang' => $lang,
    'field' => (string)($_GET['champ'] ?? ''), 'image' => (string)($_GET['image'] ?? ''),
    'tab' => (string)($_GET['onglet'] ?? '') === 'images' ? 'images' : 'textes',
    'pending' => isset($_GET['a-valider']),
    'csrf' => csrf_token(), 'count' => drafts_count(),
];
$sectionLabels = [];
foreach (content_sections() as $k => $sec) $sectionLabels[$k] = $sec['label'];
$groups = [];
foreach ($pages as $k => $p) $groups[$p['g']][$k] = $p['l'];
require APP_DIR . '/views/admin/editor.php';

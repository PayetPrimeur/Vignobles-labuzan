<?php
header('Content-Type: application/json; charset=utf-8');

$reply = static function (array $data, int $code = 200): never {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
};

if (!is_logged_in()) $reply(['ok' => false, 'error' => 'Session expirée : reconnectez-vous.', 'login' => true], 401);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') $reply(['ok' => false, 'error' => 'Méthode non autorisée.'], 405);
$token = (string)($_SERVER['HTTP_X_CSRF'] ?? '');
if ($token === '' || !hash_equals(csrf_token(), $token)) $reply(['ok' => false, 'error' => 'Page expirée : rechargez l’éditeur.'], 403);

$in = $_POST;
if (str_starts_with((string)($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json')) {
    $in = json_decode((string)file_get_contents('php://input'), true);
    if (!is_array($in)) $reply(['ok' => false, 'error' => 'Requête invalide.'], 400);
}
$action = (string)($in['action'] ?? '');
$slot = (string)($in['slot'] ?? '');

switch ($action) {
    case 'text':
        $r = editor_text_save($slot, (string)($in['fr'] ?? ''), (string)($in['en'] ?? ''), !empty($in['v']));
        $reply($r + ['count' => drafts_count()], $r['ok'] ? 200 : 422);

    case 'file':
        if (!isset(media_slots()[$slot])) $reply(['ok' => false, 'error' => 'Emplacement inconnu.'], 422);
        $kind = media_slots()[$slot][2];
        $f = $_FILES['file'] ?? null;
        if (!$f || !is_array($f) || is_array($f['tmp_name'])) $reply(['ok' => false, 'error' => 'Aucun fichier reçu.'], 422);
        [$name, $err] = $kind === 'pdf'
            ? pdf_process((string)$f['tmp_name'], (int)$f['error'])
            : image_process((string)$f['tmp_name'], (int)$f['error'], (string)$f['name'], $kind === 'cutout');
        if ($name === null) $reply(['ok' => false, 'error' => (string)$err], 422);
        draft_file_drop($slot);
        draft_put('file', $slot, '', '', false, $name, false);
        $reply(['ok' => true, 'media' => editor_media_state($slot), 'count' => drafts_count()]);

    case 'file_remove':
        if (!isset(media_slots()[$slot])) $reply(['ok' => false, 'error' => 'Emplacement inconnu.'], 422);
        draft_file_drop($slot);
        if (isset(media_map(true)[$slot])) draft_put('file', $slot, '', '', false, '', true);
        $reply(['ok' => true, 'media' => editor_media_state($slot), 'count' => drafts_count()]);

    case 'file_undo':
        if (!isset(media_slots()[$slot])) $reply(['ok' => false, 'error' => 'Emplacement inconnu.'], 422);
        draft_file_drop($slot);
        $reply(['ok' => true, 'media' => editor_media_state($slot), 'count' => drafts_count()]);

    case 'publish':
        $n = drafts_publish();
        $reply(['ok' => true, 'published' => $n, 'count' => 0]);

    case 'discard':
        drafts_discard();
        $reply(['ok' => true, 'count' => 0]);
}
$reply(['ok' => false, 'error' => 'Action inconnue.'], 400);

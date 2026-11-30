<?php
declare(strict_types=1);

function preview_gate(): void
{
    $pass = (string)config('preprod_password', '');
    if ($pass === '' || is_production() || PHP_SAPI === 'cli') return;
    $token = hash_hmac('sha256', 'apercu', $pass . '|' . (string)config('install_key', ''));
    if (hash_equals($token, (string)($_COOKIE['labuzan_apercu'] ?? ''))) return;

    $error = false;
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['apercu_mdp'])) {
        if (hash_equals($pass, (string)$_POST['apercu_mdp'])) {
            $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
            setcookie('labuzan_apercu', $token, ['expires' => time() + 30 * 86400, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
            $to = (string)($_SERVER['REQUEST_URI'] ?? '/');
            header('Location: ' . (str_starts_with($to, '/') && !str_starts_with($to, '//') ? $to : '/'), true, 303);
            exit;
        }
        sleep(1);
        $error = true;
    }

    http_response_code(401);
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-store');
    echo '<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Site en préparation – Vignobles Labuzan</title>'
        . '<style>body{margin:0;min-height:100vh;display:grid;place-items:center;background:#F7F4ED;color:#1F2622;font:16px/1.5 system-ui,sans-serif}'
        . 'form{width:min(360px,90vw);display:grid;gap:14px;padding:32px;background:#fff;border:1px solid #E2DACB;border-top:3px solid #A18B60}'
        . 'h1{margin:0;font:400 1.6rem/1.2 Georgia,serif}p{margin:0;color:#4a524d;font-size:.92rem}input{font:inherit;padding:11px 12px;border:1px solid #cfc6b5}'
        . 'button{font:inherit;padding:11px;border:0;background:#2B3D2F;color:#F7F4ED;cursor:pointer}.err{color:#8E2A2A}</style></head><body>'
        . '<form method="post"><h1>Site en préparation</h1><p>Cette version de test des Vignobles Labuzan est privée.</p>'
        . ($error ? '<p class="err">Mot de passe incorrect.</p>' : '')
        . '<input type="password" name="apercu_mdp" placeholder="Mot de passe" autocomplete="current-password" required autofocus>'
        . '<button type="submit">Entrer</button></form></body></html>';
    exit;
}

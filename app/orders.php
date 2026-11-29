<?php
declare(strict_types=1);

function order_wines(): array
{
    $out = [];
    foreach (array_keys(wines()) as $slug) {
        $w = wine($slug);
        if ($w['available']) $out[$slug] = $w;
    }
    return $out;
}

function order_modes(): array
{
    return [
        'retrait'   => t('Retrait à la propriété, à Portets', 'Collection at the estate in Portets'),
        'livraison' => t('Livraison (selon conditions, à nous préciser)', 'Delivery (terms to be agreed)'),
    ];
}

function order_blank(): array
{
    return ['name' => '', 'email' => '', 'phone' => '', 'mode' => 'retrait', 'postcode' => '', 'message' => '', 'consent' => '', 'qty' => []];
}

function order_handle(): array
{
    $form = form_post(order_blank());
    $wines = order_wines();
    $qty = [];
    foreach ((array)($_POST['qty'] ?? []) as $slug => $q) {
        $slug = (string)$slug;
        $q = trim((string)$q);
        if (!isset($wines[$slug]) || $q === '' || $q === '0') continue;
        $qty[$slug] = $q;
    }
    $form['qty'] = $qty;
    if (form_is_bot()) return ['ok' => true, 'errors' => [], 'form' => order_blank()];
    if (($e = form_timing_error()) !== null) return ['ok' => false, 'errors' => ['_' => $e], 'form' => $form];

    $errors = form_identity_errors($form);
    if (!$qty) $errors['qty'] = t('Indiquez au moins une cuvée et une quantité.', 'Please choose at least one wine and a quantity.');
    foreach ($qty as $q) {
        if (!ctype_digit($q) || (int)$q < 1 || (int)$q > 999) { $errors['qty'] = t('Quantités invalides (nombre de bouteilles, de 1 à 999).', 'Invalid quantities (number of bottles, 1 to 999).'); break; }
    }
    if (!array_key_exists($form['mode'], order_modes())) $form['mode'] = 'retrait';
    if ($form['mode'] === 'livraison' && !preg_match('/^[A-Za-z0-9 -]{3,12}$/', $form['postcode'])) $errors['postcode'] = t('Indiquez le code postal de livraison.', 'Please enter the delivery postcode.');
    if ($form['mode'] !== 'livraison') $form['postcode'] = '';
    if (mb_strlen($form['message']) > 2000) $errors['message'] = t('Message trop long (2 000 caractères maximum).', 'Message too long (2,000 characters maximum).');
    if ($errors) return ['ok' => false, 'errors' => $errors, 'form' => $form];

    if (($e = form_rate_error('orders', 5, 200)) !== null) return ['ok' => false, 'errors' => ['_' => $e], 'form' => $form];

    $lines = [];
    foreach ($qty as $slug => $q) $lines[] = ['slug' => $slug, 'name' => $wines[$slug]['name'], 'vintage' => $wines[$slug]['vintage'], 'qty' => (int)$q];

    $pdo = db();
    $pdo->prepare('INSERT INTO orders (name, email, phone, items, mode, postcode, message, status, email_sent, created_at, ip_hash) VALUES (?,?,?,?,?,?,?,?,0,?,?)')
        ->execute([$form['name'], $form['email'], $form['phone'], json_encode($lines, JSON_UNESCAPED_UNICODE), $form['mode'], $form['postcode'], $form['message'], 'new', now(), form_ip_hash()]);
    $id = (int)$pdo->lastInsertId();

    $list = '';
    foreach ($lines as $l) $list .= "  - {$l['qty']} × {$l['name']} {$l['vintage']}\n";
    $mode = $form['mode'] === 'livraison' ? 'Livraison — code postal ' . $form['postcode'] : 'Retrait à la propriété';
    $base = rtrim((string)config('site_url', ''), '/');
    $body = "Nouvelle demande de commande (n° $id)\n\nCuvées demandées :\n$list\nMode : $mode\nLangue du visiteur : " . strtoupper(lang()) . "\n\n"
          . "Nom : {$form['name']}\nE-mail : {$form['email']}\nTéléphone : " . ($form['phone'] !== '' ? $form['phone'] : 'non précisé') . "\n\n"
          . "Message :\n" . ($form['message'] !== '' ? $form['message'] : '(aucun)') . "\n\n"
          . "Cette demande n'est pas une commande ferme : répondez au client avec les tarifs et les disponibilités.\n"
          . "Vous pouvez répondre directement à cet e-mail : la réponse ira au client.\n"
          . ($base !== '' ? "Voir dans l'administration : $base/admin/demandes.php\n" : '');
    $to = (string)config('order_to', config('contact_email', site('email')));
    $sent = send_mail($to, 'Demande de commande — ' . $form['name'], $body, $form['email']);
    if ($sent) $pdo->prepare('UPDATE orders SET email_sent = 1 WHERE id = ?')->execute([$id]);
    else error_log("Demande de commande $id enregistrée mais e-mail non envoyé (vérifiez la section « mail » de app/config.php)");
    return ['ok' => true, 'errors' => [], 'form' => order_blank()];
}

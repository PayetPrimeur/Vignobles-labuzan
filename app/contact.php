<?php
declare(strict_types=1);

function contact_topics(): array
{
    return [
        ''        => t('Question générale', 'General question'),
        'visite'  => t('Visite et dégustation', 'Visit and tasting'),
        'achat'   => t('Achat de vins, tarifs et livraison', 'Buying wine, prices and delivery'),
        'pro'     => t('Demande professionnelle', 'Trade enquiry'),
        'presse'  => t('Presse et partenariats', 'Press and partnerships'),
    ];
}

function pro_activities(): array
{
    return [
        'caviste'      => t('Caviste', 'Wine shop'),
        'restaurant'   => t('Restaurant, hôtel', 'Restaurant, hotel'),
        'importateur'  => t('Importateur, distributeur', 'Importer, distributor'),
        'entreprise'   => t('Entreprise, cadeaux d’affaires', 'Company, corporate gifts'),
        'autre'        => t('Autre', 'Other'),
    ];
}

function contact_blank(): array
{
    return ['name' => '', 'email' => '', 'phone' => '', 'topic' => '', 'message' => '', 'consent' => '', 'company' => '', 'country' => '', 'activity' => ''];
}

function contact_handle(bool $pro = false): array
{
    $form = form_post(contact_blank());
    if (form_is_bot()) return ['ok' => true, 'errors' => [], 'form' => contact_blank()];
    if (($e = form_timing_error()) !== null) return ['ok' => false, 'errors' => ['_' => $e], 'form' => $form];

    if ($pro) $form['topic'] = 'pro';
    elseif (!array_key_exists($form['topic'], contact_topics())) $form['topic'] = '';
    if (!$pro) { $form['company'] = ''; $form['country'] = ''; $form['activity'] = ''; }

    $errors = form_identity_errors($form);
    if ($pro) {
        if (mb_strlen($form['company']) < 2 || mb_strlen($form['company']) > 120) $errors['company'] = t('Indiquez le nom de votre société.', 'Please enter your company name.');
        if (mb_strlen($form['country']) < 2 || mb_strlen($form['country']) > 80) $errors['country'] = t('Indiquez votre pays.', 'Please enter your country.');
        if (!array_key_exists($form['activity'], pro_activities())) $errors['activity'] = t('Choisissez votre activité.', 'Please choose your line of business.');
    }
    if (mb_strlen($form['message']) < 10) $errors['message'] = t('Écrivez votre message (10 caractères minimum).', 'Please write your message (10 characters minimum).');
    elseif (mb_strlen($form['message']) > 3000) $errors['message'] = t('Message trop long (3 000 caractères maximum).', 'Message too long (3,000 characters maximum).');
    if ($errors) return ['ok' => false, 'errors' => $errors, 'form' => $form];

    if (($e = form_rate_error('contacts', 5, 100)) !== null) return ['ok' => false, 'errors' => ['_' => $e], 'form' => $form];

    $pdo = db();
    $pdo->prepare('INSERT INTO contacts (name, email, phone, topic, message, status, email_sent, created_at, ip_hash, company, country, activity) VALUES (?,?,?,?,?,?,0,?,?,?,?,?)')
        ->execute([$form['name'], $form['email'], $form['phone'], $form['topic'], $form['message'], 'new', now(), form_ip_hash(), $form['company'], $form['country'], $form['activity']]);
    $id = (int)$pdo->lastInsertId();

    $prev = lang();
    lang('fr');
    $label = contact_topics()[$form['topic']];
    $pro_lines = $pro ? "Société : {$form['company']}\nPays : {$form['country']}\nActivité : " . pro_activities()[$form['activity']] . "\n" : '';
    lang($prev);

    $base = rtrim((string)config('site_url', ''), '/');
    $body = "Nouveau message depuis le site (n° $id)\n\nSujet : $label\nLangue du visiteur : " . strtoupper($prev) . "\n" . $pro_lines
          . "Nom : {$form['name']}\nE-mail : {$form['email']}\nTéléphone : " . ($form['phone'] !== '' ? $form['phone'] : 'non précisé') . "\n\n"
          . "Message :\n{$form['message']}\n\n"
          . "Vous pouvez répondre directement à cet e-mail : la réponse ira à l'expéditeur.\n"
          . ($base !== '' ? "Voir dans l'administration : $base/admin/messages.php\n" : '');
    $to = (string)config('contact_to', config('contact_email', site('email')));
    $sent = send_mail($to, 'Message du site : ' . $label . ' — ' . $form['name'], $body, $form['email']);
    if ($sent) $pdo->prepare('UPDATE contacts SET email_sent = 1 WHERE id = ?')->execute([$id]);
    else error_log("Message de contact $id enregistré mais e-mail non envoyé (vérifiez la section « mail » de app/config.php)");
    return ['ok' => true, 'errors' => [], 'form' => contact_blank()];
}

<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . ltrim(preg_replace('#/+#', '/', $path) ?? '/', '/');

if ($path === '/sitemap.xml') { require APP_DIR . '/sitemap.php'; exit; }
if ($path === '/robots.txt')  { require APP_DIR . '/robots.php'; exit; }

if ($path !== '/' && !str_ends_with($path, '/') && route_match($path . '/') !== null) {
    $qs = (string)($_SERVER['QUERY_STRING'] ?? '');
    header('Location: ' . $path . '/' . ($qs !== '' ? '?' . $qs : ''), true, 301);
    exit;
}

$match = route_match($path);
if ($match === null) not_found();
[$page, $params, $lang] = $match;
lang($lang);

$meta = ['current' => $page, 'route' => $page, 'params' => $params];

switch ($page) {
    case 'vin':
        $wine = wine($params['slug']);
        render('wine', ['wine' => $wine], seo_for_wine($wine) + $meta + ['current' => 'vins']);
        break;

    case 'contact':
        $contact = ['ok' => false, 'errors' => [], 'form' => contact_blank()];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $contact = contact_handle();
            if ($contact['ok']) { header('Location: ' . url('contact') . '?merci=1#formulaire', true, 303); exit; }
        }
        render('contact', ['contact' => $contact, 'thanks' => isset($_GET['merci']) && $_SERVER['REQUEST_METHOD'] === 'GET'], seo_for('contact') + $meta);
        break;

    default:
        render($page, [], seo_for($page) + $meta);
}

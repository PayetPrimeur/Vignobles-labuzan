<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . ltrim(preg_replace('#/+#', '/', $path) ?? '/', '/');

if ($path === '/sitemap.xml') { require APP_DIR . '/sitemap.php'; exit; }
if ($path === '/robots.txt')  { require APP_DIR . '/robots.php'; exit; }

legacy_redirect($path);

if ($path !== '/' && !str_ends_with($path, '/') && route_match($path . '/') !== null) {
    $qs = (string)($_SERVER['QUERY_STRING'] ?? '');
    header('Location: ' . $path . '/' . ($qs !== '' ? '?' . $qs : ''), true, 301);
    exit;
}

$match = route_match($path);
if ($match === null) not_found();
[$page, $params, $lang] = $match;
lang($lang);

$meta  = ['current' => $page, 'route' => $page, 'params' => $params];
$post  = $_SERVER['REQUEST_METHOD'] === 'POST';
$thanks = isset($_GET['merci']) && !$post;

switch ($page) {
    case 'vin':
        $wine = wine($params['slug']);
        render('wine', ['wine' => $wine], seo_for_wine($wine) + $meta + ['current' => $wine['chateau'], 'jsonld' => wine_jsonld($wine)]);
        break;

    case 'contact':
    case 'pros':
        $contact = ['ok' => false, 'errors' => [], 'form' => contact_blank()];
        if ($post) {
            $contact = contact_handle($page === 'pros');
            if ($contact['ok']) { header('Location: ' . url($page) . '?merci=1#formulaire', true, 303); exit; }
        }
        render($page, ['contact' => $contact, 'thanks' => $thanks], seo_for($page) + $meta);
        break;

    case 'acheter':
        $order = ['ok' => false, 'errors' => [], 'form' => order_blank()];
        if ($post) {
            $order = order_handle();
            if ($order['ok']) { header('Location: ' . url('acheter') . '?merci=1#commande', true, 303); exit; }
        }
        render('acheter', ['order' => $order, 'thanks' => $thanks], seo_for('acheter') + $meta);
        break;

    default:
        render($page, [], seo_for($page) + $meta);
}

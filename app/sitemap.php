<?php
declare(strict_types=1);

$base = rtrim((string)config('site_url', ''), '/');
$urls = [];
foreach (['home', 'histoire', 'gravieres', 'martignac', 'vins'] as $r) $urls[] = url($r, [], 'fr');
foreach (array_keys(wines()) as $slug) $urls[] = url('vin', ['slug' => $slug], 'fr');
foreach (['visites', 'acheter', 'pros', 'contact', 'mentions', 'confidentialite'] as $r) $urls[] = url($r, [], 'fr');

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) echo '  <url><loc>' . e($base . $u) . '</loc></url>' . "\n";
echo '</urlset>' . "\n";

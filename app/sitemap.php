<?php
declare(strict_types=1);

$base = rtrim((string)config('site_url', ''), '/');
$pages = [];
foreach (['home', 'histoire', 'gravieres', 'martignac', 'vins'] as $r) $pages[] = [$r, []];
foreach (array_keys(wines()) as $slug) $pages[] = ['vin', ['slug' => $slug]];
foreach (['visites', 'acheter', 'pros', 'contact', 'mentions', 'confidentialite'] as $r) $pages[] = [$r, []];
$langs = english_enabled() ? ['fr', 'en'] : ['fr'];

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
foreach ($pages as [$r, $p]) {
    foreach ($langs as $l) {
        echo '  <url><loc>' . e($base . url($r, $p, $l)) . '</loc>';
        if (count($langs) > 1) {
            foreach ($langs as $alt) echo '<xhtml:link rel="alternate" hreflang="' . $alt . '" href="' . e($base . url($r, $p, $alt)) . '"/>';
            echo '<xhtml:link rel="alternate" hreflang="x-default" href="' . e($base . url($r, $p, 'fr')) . '"/>';
        }
        echo '</url>' . "\n";
    }
}
echo '</urlset>' . "\n";

<?php
declare(strict_types=1);

function legacy_redirects(): array
{
    return [
        '/lesprit-labuzan/'              => '/notre-histoire/',
        '/les-origines/'                 => '/notre-histoire/',
        '/la-consecration/'              => '/notre-histoire/',
        '/la-naissance/'                 => '/notre-histoire/',
        '/le-terroir/'                   => '/chateau-des-gravieres/',
        '/le-savoir-faire/'              => '/chateau-des-gravieres/',
        '/chateau-du-barrailh/'          => '/notre-histoire/',
        '/chateau-pontet-la-graviere/'   => '/chateau-des-gravieres/',
        '/nos-vins/'                     => '/chateau-des-gravieres/',
        '/acheter-nos-vins/'             => '/commander-en-ligne/',
        '/en/buy-our-wines/'             => '/en/order-online/',
        '/en/our-wines/'                 => '/en/chateau-des-gravieres/',
        '/contact-visites/'              => '/visites-degustations/',
        '/credits-et-mentions-legales/'  => '/mentions-legales/',
        '/politique-de-confidentialite/' => '/confidentialite/',
    ];
}

function legacy_redirect(string $path): void
{
    $key = rtrim($path, '/') . '/';
    $to = legacy_redirects()[$key] ?? null;
    if ($to === null && preg_match('#^/(en/our-wines|nos-vins)/([a-z0-9-]+)/$#', $key, $m) && isset(products_all()[$m[2]])) {
        $to = url('vin', ['slug' => $m[2]], $m[1] === 'nos-vins' ? 'fr' : 'en');
    }
    if ($to === null) return;
    header('Location: ' . $to, true, 301);
    exit;
}

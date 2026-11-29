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
        '/chateau-pontet-la-graviere/'   => '/nos-vins/',
        '/contact-visites/'              => '/visites-degustations/',
        '/credits-et-mentions-legales/'  => '/mentions-legales/',
        '/politique-de-confidentialite/' => '/confidentialite/',
    ];
}

function legacy_redirect(string $path): void
{
    $key = rtrim($path, '/') . '/';
    $to = legacy_redirects()[$key] ?? null;
    if ($to === null) return;
    header('Location: ' . $to, true, 301);
    exit;
}

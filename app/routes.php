<?php
declare(strict_types=1);

function routes(): array
{
    return [
        'home'            => ['fr' => '/',                       'en' => '/en/'],
        'histoire'        => ['fr' => '/notre-histoire/',        'en' => '/en/our-history/'],
        'gravieres'       => ['fr' => '/chateau-des-gravieres/', 'en' => '/en/chateau-des-gravieres/'],
        'martignac'       => ['fr' => '/chateau-martignac/',     'en' => '/en/chateau-martignac/'],
        'vins'            => ['fr' => '/nos-vins/',              'en' => '/en/our-wines/'],
        'visites'         => ['fr' => '/visites-degustations/',  'en' => '/en/visits-tastings/'],
        'acheter'         => ['fr' => '/acheter-nos-vins/',      'en' => '/en/buy-our-wines/'],
        'pros'            => ['fr' => '/professionnels/',        'en' => '/en/trade/'],
        'contact'         => ['fr' => '/contact/',               'en' => '/en/contact/'],
        'mentions'        => ['fr' => '/mentions-legales/',      'en' => '/en/legal-notice/'],
        'confidentialite' => ['fr' => '/confidentialite/',       'en' => '/en/privacy/'],
    ];
}

function url(string $route, array $params = [], ?string $lang = null): string
{
    $lang ??= lang();
    if ($route === 'vin') return routes()['vins'][$lang] . rawurlencode((string)$params['slug']) . '/';
    return routes()[$route][$lang] ?? '/';
}

function route_match(string $path): ?array
{
    $langs = english_enabled() ? ['fr', 'en'] : ['fr'];
    foreach ($langs as $lang) {
        foreach (routes() as $name => $paths) {
            if ($paths[$lang] === $path) return [$name, [], $lang];
        }
        $base = preg_quote(routes()['vins'][$lang], '#');
        if (preg_match('#^' . $base . '([a-z0-9-]+)/$#', $path, $m) && isset(wines()[$m[1]])) {
            return ['vin', ['slug' => $m[1]], $lang];
        }
    }
    return null;
}

function nav_current(string $current, string ...$keys): string
{
    return in_array($current, $keys, true) ? ' aria-current="page"' : '';
}

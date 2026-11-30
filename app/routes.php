<?php
declare(strict_types=1);

function routes(): array
{
    return [
        'home'            => ['fr' => '/',                       'en' => '/en/'],
        'histoire'        => ['fr' => '/notre-histoire/',        'en' => '/en/our-history/'],
        'gravieres'       => ['fr' => '/chateau-des-gravieres/', 'en' => '/en/chateau-des-gravieres/'],
        'martignac'       => ['fr' => '/chateau-martignac/',     'en' => '/en/chateau-martignac/'],
        'visites'         => ['fr' => '/visites-degustations/',  'en' => '/en/visits-tastings/'],
        'acheter'         => ['fr' => '/commander-en-ligne/',    'en' => '/en/order-online/'],
        'pros'            => ['fr' => '/professionnels/',        'en' => '/en/trade/'],
        'contact'         => ['fr' => '/contact/',               'en' => '/en/contact/'],
        'mentions'        => ['fr' => '/mentions-legales/',      'en' => '/en/legal-notice/'],
        'confidentialite' => ['fr' => '/confidentialite/',       'en' => '/en/privacy/'],
    ];
}

function url(string $route, array $params = [], ?string $lang = null): string
{
    $lang ??= lang();
    if ($route === 'vin') {
        $p = products_all()[(string)$params['slug']] ?? null;
        if ($p === null) return routes()['home'][$lang];
        return routes()[chateaux()[$p['chateau']]['route']][$lang] . rawurlencode((string)$p['path']) . '/';
    }
    return routes()[$route][$lang] ?? '/';
}

function route_match(string $path): ?array
{
    $langs = english_enabled() || edit_mode() ? ['fr', 'en'] : ['fr'];
    foreach ($langs as $lang) {
        foreach (routes() as $name => $paths) {
            if ($paths[$lang] === $path) return [$name, [], $lang];
        }
        foreach (chateaux() as $key => $c) {
            $base = preg_quote(routes()[$c['route']][$lang], '#');
            if (preg_match('#^' . $base . '([a-z0-9-]+)/$#', $path, $m) && ($slug = product_by_path($key, $m[1])) !== null) {
                return ['vin', ['slug' => $slug], $lang];
            }
        }
    }
    return null;
}

function nav_current(string $current, string ...$keys): string
{
    return in_array($current, $keys, true) ? ' aria-current="page"' : '';
}

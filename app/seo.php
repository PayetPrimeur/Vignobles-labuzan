<?php
declare(strict_types=1);

function seo_pages(): array
{
    return [
        'home' => [
            t('Vignobles Labuzan – Vignerons dans les Graves depuis 1847', 'Vignobles Labuzan – Winegrowers in the Graves since 1847'),
            t('Domaine viticole familial à Portets depuis 1847. Découvrez le Château des Gravières, le Château Martignac et nos visites et dégustations privatives gratuites.',
              'Family wine estate in Portets since 1847. Discover Château des Gravières, Château Martignac and our free private visits and tastings.'),
        ],
        'histoire' => [
            t('Notre histoire – Famille Labuzan, vignerons depuis 1847', 'Our history – The Labuzan family, winegrowers since 1847'),
            t("Découvrez l'histoire des Vignobles Labuzan, propriété viticole familiale à Portets dans les Graves depuis 1847. Huit générations de vignerons et un savoir-faire transmis au fil du temps.",
              'Discover the history of Vignobles Labuzan, a family wine estate in Portets in the Graves since 1847. Eight generations of winegrowers and know-how handed down over time.'),
        ],
        'gravieres' => [
            t('Château des Gravières – Vins de Graves à Portets', 'Château des Gravières – Graves wines in Portets'),
            t('Découvrez le Château des Gravières, propriété viticole familiale à Portets. Vins rouges et blancs, cuvée Gravéa, visites et dégustations gratuites.',
              'Discover Château des Gravières, a family wine estate in Portets. Red and white wines, the Gravéa cuvée, free visits and tastings.'),
        ],
        'martignac' => [
            t("Château Martignac – Terroir d'argile bleue et Ambassadeur de Graves", 'Château Martignac – Blue clay terroir and Ambassadeur de Graves'),
            t("Découvrez le Château Martignac, propriété de la famille Labuzan dans les Graves, son terroir d'argile bleue et ses vins rouges et blancs distingués Ambassadeurs de Graves.",
              'Discover Château Martignac, owned by the Labuzan family in the Graves, its blue clay terroir and its red and white wines selected as Ambassadeurs de Graves.'),
        ],
        'vins' => [
            t('Nos vins – Graves et Bordeaux Supérieur | Vignobles Labuzan', 'Our wines – Graves and Bordeaux Supérieur | Vignobles Labuzan'),
            t('Les six cuvées des Vignobles Labuzan : Château des Gravières, Château Martignac, La Grave Singalier et Gravéa, vins de Graves rouges et blancs secs.',
              'The six cuvées of Vignobles Labuzan: Château des Gravières, Château Martignac, La Grave Singalier and Gravéa, red and dry white Graves wines.'),
        ],
        'visites' => [
            t('Visite et dégustation gratuites à Portets – Vignobles Labuzan', 'Free visit and tasting in Portets – Vignobles Labuzan'),
            t('Visite privative et dégustation gratuites de notre propriété familiale à Portets, dans les Graves. De 1 à 20 personnes, en français ou en anglais, sur réservation.',
              'Free private visit and tasting of our family estate in Portets, in the Graves. From 1 to 20 people, in French or English, by reservation.'),
        ],
        'acheter' => [
            t('Acheter nos vins à la propriété – Vignobles Labuzan', 'Buy our wines at the estate – Vignobles Labuzan'),
            t('Achetez les vins des Vignobles Labuzan directement à la propriété, à Portets. Caveau ouvert du lundi au vendredi ; tarifs et livraison sur demande.',
              'Buy Vignobles Labuzan wines directly at the estate in Portets. Cellar door open Monday to Friday; prices and delivery on request.'),
        ],
        'pros' => [
            t('Professionnels – Vignobles Labuzan, vins de Graves', 'Trade – Vignobles Labuzan, Graves wines'),
            t('Cavistes, restaurateurs, importateurs : contactez les Vignobles Labuzan pour nos fiches techniques, tarifs et échantillons. Graves et Bordeaux Supérieur.',
              'Wine shops, restaurants, importers: contact Vignobles Labuzan for technical sheets, prices and samples. Graves and Bordeaux Supérieur.'),
        ],
        'contact' => [
            t('Contact – Vignobles Labuzan à Portets (Gironde)', 'Contact – Vignobles Labuzan in Portets (Gironde)'),
            t('Contactez les Vignobles Labuzan : 6C rue du Mirail, 33640 Portets. Téléphone, e-mail, horaires du caveau et formulaire de contact.',
              'Contact Vignobles Labuzan: 6C rue du Mirail, 33640 Portets. Phone, email, cellar door hours and contact form.'),
        ],
        'mentions' => [
            t('Mentions légales – Vignobles Labuzan', 'Legal notice – Vignobles Labuzan'),
            t('Mentions légales du site des Vignobles Labuzan : éditeur, directeur de la publication, hébergeur et propriété intellectuelle.',
              'Legal notice for the Vignobles Labuzan website: publisher, publication director, host and intellectual property.'),
        ],
        'confidentialite' => [
            t('Politique de confidentialité – Vignobles Labuzan', 'Privacy policy – Vignobles Labuzan'),
            t('Comment les Vignobles Labuzan collectent, utilisent et protègent vos données personnelles, et comment exercer vos droits.',
              'How Vignobles Labuzan collects, uses and protects your personal data, and how to exercise your rights.'),
        ],
    ];
}

function seo_for(string $key): array
{
    [$title, $desc] = seo_pages()[$key];
    return ['title' => $title, 'description' => $desc];
}

function seo_for_wine(array $w): array
{
    $app = $w['appellation'] !== '' ? ' – ' . $w['appellation'] : '';
    return [
        'title'       => trim($w['name'] . ' ' . $w['vintage']) . $app,
        'description' => trim($w['name'] . ' ' . $w['vintage']) . ($w['appellation'] !== '' ? ', ' . $w['appellation'] : '') . ($w['signature'] !== '' ? ' : ' . $w['signature'] : '') . '. '
                       . t('Présentation de la cuvée, dégustation et achat à la propriété, à Portets.', 'About the cuvée, tasting notes and buying at the estate in Portets.'),
    ];
}

function winery_jsonld(): string
{
    $base = rtrim((string)config('site_url', ''), '/');
    $d = [
        '@context'  => 'https://schema.org',
        '@type'     => 'Winery',
        'name'      => site('name'),
        'url'       => $base . '/',
        'email'     => site('email'),
        'telephone' => '+33 ' . ltrim(site('phone'), '0'),
        'address'   => [
            '@type' => 'PostalAddress', 'streetAddress' => site('street'), 'postalCode' => site('zip'),
            'addressLocality' => site('city'), 'addressCountry' => 'FR',
        ],
        'openingHours' => cellar_hours()['schema'],
        'foundingDate' => '1847',
    ];
    $same = array_values(social_links());
    if ($same) $d['sameAs'] = $same;
    return jsonld($d);
}

function jsonld(array $d): string
{
    return '<script type="application/ld+json">' . json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) . '</script>';
}

function wine_jsonld(array $w): string
{
    $base = rtrim((string)config('site_url', ''), '/');
    $p = [
        '@context' => 'https://schema.org',
        '@type'    => 'Product',
        'name'     => trim($w['name'] . ' ' . $w['vintage']),
        'brand'    => ['@type' => 'Brand', 'name' => chateaux()[$w['chateau']]['name']],
        'manufacturer' => ['@type' => 'Organization', 'name' => site('name')],
        'category' => trim(t('Vin', 'Wine') . ' ' . mb_strtolower(wine_color_label($w['color'])) . ($w['appellation'] !== '' ? ' – ' . $w['appellation'] : '')),
        'url'      => $base . url('vin', ['slug' => $w['slug']]),
    ];
    if ($w['signature'] !== '') $p['description'] = $w['signature'];
    if ($img = media_url('vin-' . $w['slug'])) $p['image'] = $base . $img;
    $crumbs = [
        '@context' => 'https://schema.org',
        '@type'    => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => t('Accueil', 'Home'), 'item' => $base . url('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => t('Nos vins', 'Our wines'), 'item' => $base . url('vins')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $w['name'], 'item' => $p['url']],
        ],
    ];
    return jsonld($p) . "\n" . jsonld($crumbs);
}

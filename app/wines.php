<?php
declare(strict_types=1);

function wines(): array
{
    return [
        'gravieres-grand-vin-rouge' => ['name' => 'Château des Gravières Grand Vin Rouge', 'short' => t('Grand Vin Rouge', 'Grand Vin Red'),   'chateau' => 'gravieres', 'color' => 'rouge'],
        'gravieres-grand-vin-blanc' => ['name' => 'Château des Gravières Grand Vin Blanc', 'short' => t('Grand Vin Blanc', 'Grand Vin White'), 'chateau' => 'gravieres', 'color' => 'blanc'],
        'la-grave-singalier'        => ['name' => 'La Grave Singalier',                    'short' => 'La Grave Singalier',                   'chateau' => 'gravieres', 'color' => 'rouge'],
        'gravea'                    => ['name' => 'Gravéa',                                'short' => 'Gravéa',                               'chateau' => 'gravieres', 'color' => 'rouge', 'direct_only' => true],
        'martignac-rouge'           => ['name' => 'Château Martignac Rouge',               'short' => t('Martignac Rouge', 'Martignac Red'),  'chateau' => 'martignac', 'color' => 'rouge'],
        'martignac-blanc'           => ['name' => 'Château Martignac Blanc',               'short' => t('Martignac Blanc', 'Martignac White'),'chateau' => 'martignac', 'color' => 'blanc'],
    ];
}

function wine_fields(): array
{
    return [
        'disponible'      => ['Millésime disponible à la vente', 'bool'],
        'millesime'       => ['Millésime commercialisé (année)', 'line', 4],
        'appellation'     => ['Appellation', 'line', 60],
        'signature'       => ['Signature de la cuvée', 'line', 80],
        'accroche'        => ['Accroche', 'text', 260],
        'histoire'        => ['Présentation permanente de la cuvée', 'text', 3000],
        'terroir'         => ['Terroir', 'text', 1200],
        'assemblage'      => ['Assemblage (une ligne par cépage)', 'list', 200],
        'vignoble'        => ['Vignoble (une ligne par information)', 'list', 200],
        'production'      => ['Production (une ligne par format)', 'list', 200],
        'certification'   => ['Certification', 'line', 120],
        'citation'        => ['Citation littéraire du millésime', 'line', 160],
        'citation_auteur' => ['Auteur et œuvre de la citation', 'line', 120],
        'citation_intro'  => ['Phrase d’introduction de la citation', 'text', 300],
        'chiffres'        => ['Chiffres du millésime (« valeur | libellé », un par ligne, 4 maximum)', 'pairs', 600],
        'climat'          => ['Le climat', 'text', 1500],
        'vigne'           => ['La vigne', 'text', 1500],
        'chronologie'     => ['Frise du millésime (« période | événement », un par ligne)', 'pairs', 800],
        'vinification'    => ['Vinification', 'text', 1200],
        'elevage'         => ['Élevage', 'text', 800],
        'robe'            => ['Robe', 'text', 300],
        'nez'             => ['Nez', 'text', 500],
        'bouche'          => ['Bouche', 'text', 500],
        'degustation'     => ['Dégustation (texte libre, si pas de robe / nez / bouche)', 'text', 1200],
        'service'         => ['Service', 'line', 120],
        'garde'           => ['Garde', 'line', 200],
        'accords'         => ['Accords mets et vins', 'text', 400],
        'analyses'        => ['Analyses (« valeur | libellé », une par ligne)', 'pairs', 400],
        'palmares'        => ['Palmarès (« distinction | concours et année », un par ligne)', 'pairs', 600],
        'temoignage'      => ['Parole de vigneron (« citation — auteur »)', 'line', 200],
        'faq'             => ['Questions fréquentes (question sur une ligne, réponse dessous, une ligne vide entre deux questions)', 'faq', 3000],
    ];
}

function wine_content_sections(): array
{
    $data = require APP_DIR . '/data/wines.php';
    $out = [];
    foreach (wines() as $slug => $w) {
        $fields = [];
        foreach (wine_fields() as $f => [$label, $type]) {
            $d = $data[$slug][$f] ?? [];
            $max = wine_fields()[$f][2] ?? ($type === 'bool' ? 1 : 2000);
            $fields['vin.' . $slug . '.' . $f] = [
                'label' => $label, 'type' => $type, 'max' => $max,
                'fr' => (string)($d['fr'] ?? ($type === 'bool' ? '0' : '')), 'en' => (string)($d['en'] ?? ''),
                'check' => $d['check'] ?? null,
                'lang' => in_array($f, ['disponible', 'millesime'], true) ? 'fr' : 'both',
            ];
        }
        $out['vin-' . $slug] = ['label' => $w['name'], 'group' => 'Vins', 'fields' => $fields];
    }
    return $out;
}

function wv(string $slug, string $field): string
{
    return c('vin.' . $slug . '.' . $field);
}

function wine(string $slug): ?array
{
    $w = wines()[$slug] ?? null;
    if (!$w) return null;
    return $w + [
        'slug'        => $slug,
        'vintage'     => wv($slug, 'millesime'),
        'appellation' => wv($slug, 'appellation'),
        'signature'   => wv($slug, 'signature'),
        'available'   => wv($slug, 'disponible') === '1',
        'direct_only' => !empty($w['direct_only']),
    ];
}

function wines_of(string $chateau): array
{
    $out = [];
    foreach (array_keys(wines()) as $slug) {
        $w = wine($slug);
        if ($w['chateau'] === $chateau) $out[$slug] = $w;
    }
    return $out;
}

function wine_color_label(string $color): string
{
    return $color === 'blanc' ? t('Blanc', 'White') : t('Rouge', 'Red');
}

function wine_hue(array $w): string
{
    if ($w['chateau'] === 'martignac') return 'var(--ardoise)';
    return $w['color'] === 'rouge' ? 'var(--bordeaux)' : 'var(--vert)';
}

function wine_tint(array $w): string
{
    if ($w['chateau'] === 'martignac') return $w['color'] === 'rouge' ? '#E8ECEE' : '#ECEEEA';
    return $w['color'] === 'rouge' ? '#F4E6E3' : '#F1EDDC';
}

function bottle_json(array $w): string
{
    $ch = chateaux()[$w['chateau']]['name'];
    $cuvee = str_starts_with($w['name'], $ch . ' ') ? substr($w['name'], strlen($ch) + 1) : $w['name'];
    $red = $w['color'] === 'rouge';
    return json_encode([
        'color'       => $w['color'],
        'glass'       => $red ? '#0E1712' : '#C9B65A',
        'capsule'     => $w['chateau'] === 'martignac' ? '#354C5B' : ($red ? '#7E1B2D' : '#A18B60'),
        'accent'      => $red ? '#9D2338' : '#293D32',
        'chateau'     => $cuvee !== $w['name'] ? $ch : '',
        'cuvee'       => $cuvee,
        'appellation' => $w['appellation'] !== '' ? $w['appellation'] : wine_color_label($w['color']),
        'vintage'     => $w['vintage'],
        'label'       => media_url('etiquette-' . $w['slug']) ?? '',
        'photos'      => array_filter([
            'face'   => media_url('vin-' . $w['slug']),
            'gauche' => media_url('vin-' . $w['slug'] . '-gauche'),
            'droite' => media_url('vin-' . $w['slug'] . '-droite'),
            'dos'    => media_url('vin-' . $w['slug'] . '-dos'),
            'profil' => media_url('vin-' . $w['slug'] . '-profil'),
        ]),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

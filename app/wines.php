<?php
declare(strict_types=1);

function products_all(bool $reload = false): array
{
    static $rows = null;
    if ($rows === null || $reload) {
        $rows = [];
        try {
            foreach (db()->query('SELECT * FROM products ORDER BY chateau, position, id') as $r) $rows[$r['slug']] = $r;
        } catch (Throwable) {
            $rows = [];
        }
    }
    return $rows;
}

function wines(bool $all = false): array
{
    $out = [];
    foreach (products_all() as $slug => $r) {
        if (!$all && $r['status'] !== 'published') continue;
        $out[$slug] = [
            'id'          => (int)$r['id'],
            'name'        => (string)$r['name'],
            'short'       => t((string)($r['short'] !== '' ? $r['short'] : $r['name']), (string)($r['short_en'] !== '' ? $r['short_en'] : ($r['short'] !== '' ? $r['short'] : $r['name']))),
            'chateau'     => (string)$r['chateau'],
            'path'        => (string)$r['path'],
            'color'       => (string)$r['color'],
            'direct_only' => (int)$r['direct_only'] === 1,
            'status'      => (string)$r['status'],
        ];
    }
    return $out;
}

function product_by_path(string $chateau, string $path): ?string
{
    foreach (wines(edit_mode()) as $slug => $w) if ($w['chateau'] === $chateau && $w['path'] === $path) return $slug;
    return null;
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
    ];
}

function wine_content_sections(): array
{
    $data = require APP_DIR . '/data/wines.php';
    $out = [];
    foreach (wines(true) as $slug => $w) {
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
        $out['vin-' . $slug] = ['label' => $w['name'] . ($w['status'] !== 'published' ? ' (masqué)' : ''), 'group' => 'Vins', 'fields' => $fields];
    }
    return $out;
}

function wv(string $slug, string $field): string
{
    return c('vin.' . $slug . '.' . $field);
}

function wine(string $slug, bool $all = false): ?array
{
    $w = wines($all || edit_mode())[$slug] ?? null;
    if (!$w) return null;
    return $w + [
        'slug'        => $slug,
        'vintage'     => wv($slug, 'millesime'),
        'appellation' => wv($slug, 'appellation'),
        'signature'   => wv($slug, 'signature'),
        'available'   => wv($slug, 'disponible') === '1',
    ];
}

function wines_of(string $chateau): array
{
    $out = [];
    foreach (wines() as $slug => $w) {
        if ($w['chateau'] === $chateau) $out[$slug] = wine($slug);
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
        'logo'        => asset('assets/img/logo-labuzan-480.webp'),
        'photos'      => bottle_photos($w['slug']),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function bottle_photos(string $slug): array
{
    $out = [];
    foreach (bottle_views() as $suffix => [$angle]) {
        $u = media_url('vin-' . $slug . $suffix);
        if ($u !== null) $out[] = ['url' => $u, 'angle' => $angle];
    }
    return $out;
}

function product_delete(array $p): void
{
    $pdo = db();
    $slug = (string)$p['slug'];
    foreach (array_keys(media_slots()) as $slot) {
        if ($slot === 'vin-' . $slug || str_starts_with($slot, 'vin-' . $slug . '-') || $slot === 'etiquette-' . $slug || str_starts_with($slot, 'pdf-' . $slug . '-')) media_reset($slot);
    }
    $pdo->prepare('DELETE FROM site_texts WHERE slot LIKE ?')->execute(['vin.' . $slug . '.%']);
    $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([(int)$p['id']]);
    products_all(true);
}

function wine_panel(array $w): string
{
    $own = [
        'gravieres' => ['grand-vin-rouge' => '#5E1A26', 'grand-vin-blanc' => '#8A7743', 'la-grave-singalier' => '#7A2A2E', 'gravea' => '#3E1820'],
        'martignac' => ['rouge' => '#2E4552', 'blanc' => '#6F8274'],
    ];
    if (isset($own[$w['chateau']][$w['path'] ?? ''])) return $own[$w['chateau']][$w['path']];
    if ($w['chateau'] === 'martignac') return $w['color'] === 'rouge' ? '#2E4552' : '#6F8274';
    return $w['color'] === 'rouge' ? '#5E1A26' : '#8A7743';
}

<?php
declare(strict_types=1);

function editor_pages(): array
{
    $sections = content_sections();
    $out = [];
    $fixed = ['mentions' => 'Mentions légales', 'confidentialite' => 'Confidentialité'];
    foreach (array_keys(routes()) as $k) {
        $out[$k] = ['l' => $sections[$k]['label'] ?? ($fixed[$k] ?? $k), 'g' => 'Pages', 'u' => ['fr' => url($k, [], 'fr'), 'en' => url($k, [], 'en')]];
    }
    foreach (wines(true) as $slug => $w) {
        $out['vin-' . $slug] = [
            'l' => $w['name'] . ($w['status'] !== 'published' ? ' (masqué)' : ''), 'g' => 'Vins',
            'u' => ['fr' => editor_wine_url($slug, 'fr'), 'en' => editor_wine_url($slug, 'en')],
        ];
    }
    return $out;
}

function editor_wine_url(string $slug, string $lang): string
{
    $p = products_all()[$slug] ?? null;
    if ($p === null) return '/';
    return routes()[chateaux()[$p['chateau']]['route']][$lang] . rawurlencode((string)$p['path']) . '/';
}

function editor_page_key(array $page): string
{
    $route = (string)($page['route'] ?? '');
    if ($route === 'vin') return 'vin-' . (string)($page['params']['slug'] ?? '');
    return $route;
}

function editor_page_media(string $key): array
{
    $slots = media_seen();
    $all = media_slots();
    $label = content_sections()[$key]['label'] ?? null;
    $groups = array_filter([$label, $key === 'histoire' ? 'Frise chronologique' : null]);
    foreach ($all as $slot => [$group]) if (in_array($group, $groups, true)) $slots[] = $slot;
    if (str_starts_with($key, 'vin-')) {
        $slug = substr($key, 4);
        foreach (array_keys(bottle_views()) as $suffix) $slots[] = 'vin-' . $slug . $suffix;
        array_push($slots, 'etiquette-' . $slug, 'pdf-' . $slug . '-fr', 'pdf-' . $slug . '-en');
    }
    return array_values(array_filter(array_unique($slots), fn($s) => isset($all[$s])));
}

function editor_page_json(array $page): string
{
    $key = editor_page_key($page);
    $other = lang() === 'fr' ? 'en' : 'fr';
    $urls = [lang() => (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH)];
    if (isset($page['route'])) {
        $urls[$other] = $page['route'] === 'vin' ? editor_wine_url((string)$page['params']['slug'], $other) : url($page['route'], $page['params'] ?? [], $other);
    }
    return editor_json(['key' => $key, 'lang' => lang(), 'urls' => $urls, 'media' => editor_page_media($key)]);
}

function editor_json(mixed $v): string
{
    return (string)json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
}

function editor_published(string $slot): array
{
    $d = content_defs()[$slot];
    $r = content_rows()[$slot] ?? null;
    if ($r === null) return [(string)$d['fr'], (string)$d['en'], false];
    return [(string)$r['fr'], (string)$r['en'], (int)$r['validated'] === 1];
}

function editor_fields(): array
{
    $drafts = drafts('text', true);
    content_rows(true);
    $out = [];
    foreach (content_sections() as $key => $sec) {
        foreach ($sec['fields'] as $slot => $d) {
            [$fr, $en, $ok] = editor_published($slot);
            $dr = $drafts[$slot] ?? null;
            if ($dr !== null) {
                if ((int)$dr['reset'] === 1) [$fr, $en, $ok] = [(string)$d['fr'], (string)$d['en'], false];
                else [$fr, $en, $ok] = [(string)$dr['fr'], (string)$dr['en'], (int)$dr['validated'] === 1];
            }
            $out[$slot] = [
                'l' => $d['label'], 's' => $key, 't' => $d['type'], 'm' => (int)$d['max'], 'c' => $d['check'] ?? null,
                'g' => $d['lang'] ?? 'both', 'fr' => $fr, 'en' => $en, 'v' => $ok, 'd' => $dr !== null,
                'o' => [(string)$d['fr'], (string)$d['en']],
            ];
        }
    }
    return $out;
}

function editor_media_state(string $slot): array
{
    [$group, $label, $kind] = media_slots()[$slot];
    $pub = media_map(true)[$slot] ?? null;
    $dr = drafts('file')[$slot] ?? null;
    $f = $pub;
    if ($dr !== null) $f = (int)$dr['reset'] === 1 ? null : ((string)$dr['file'] !== '' ? (string)$dr['file'] : $pub);
    return [
        'g' => $group, 'l' => $label, 'k' => $kind, 'f' => $f !== null,
        'u' => media_file_url($f, $slot, $kind !== 'pdf', true), 'w' => media_file_url($f, $slot, false, true), 'd' => $dr !== null,
    ];
}

function editor_media(): array
{
    drafts('file', true);
    $out = [];
    foreach (array_keys(media_slots()) as $slot) $out[$slot] = editor_media_state($slot);
    return $out;
}

function editor_clean(array $d, string $v): string
{
    $v = trim(str_replace(["\r\n", "\r", "\u{00A0}"], ["\n", "\n", ' '], $v));
    if ($d['type'] === 'line') $v = (string)preg_replace('/\s+/u', ' ', $v);
    if ($d['type'] === 'text') $v = (string)preg_replace("/\n{3,}/", "\n\n", $v);
    return $v;
}

function editor_text_save(string $slot, string $fr, string $en, bool $validated): array
{
    $d = content_defs()[$slot] ?? null;
    if ($d === null) return ['ok' => false, 'error' => 'Champ inconnu.'];
    if ($d['type'] === 'bool') {
        $fr = $fr === '1' ? '1' : '0';
        $en = '';
    } else {
        $fr = editor_clean($d, $fr);
        $en = ($d['lang'] ?? 'both') === 'both' ? editor_clean($d, $en) : '';
        foreach (['FR' => $fr, 'EN' => $en] as $l => $v) {
            $n = mb_strlen($v);
            if ($n > $d['max']) return ['ok' => false, 'error' => 'Texte trop long (' . $n . ' caractères pour ' . $d['max'] . ' au maximum, ' . $l . ').'];
        }
    }
    $validated = $validated && !empty($d['check']);
    content_rows(true);
    $hasRow = isset(content_rows()[$slot]);
    [$pfr, $pen, $pok] = editor_published($slot);
    $defEn = $d['type'] === 'bool' ? '' : (string)$d['en'];
    if ($fr === $pfr && $en === $pen && $validated === $pok) {
        draft_del('text', $slot);
        return ['ok' => true, 'draft' => false, 'fr' => $fr, 'en' => $en];
    }
    if ($hasRow && $fr === (string)$d['fr'] && $en === $defEn && !$validated) {
        draft_put('text', $slot, '', '', false, '', true);
    } else {
        draft_put('text', $slot, $fr, $en, $validated, '', false);
    }
    return ['ok' => true, 'draft' => true, 'fr' => $fr, 'en' => $en];
}

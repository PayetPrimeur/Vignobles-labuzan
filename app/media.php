<?php
declare(strict_types=1);

const PDF_MAX_BYTES = 10 * 1024 * 1024;

function media_slots(): array
{
    $s = [
        'home-hero'         => ['Accueil', 'Grande photo de la bannière (panorama du domaine)', 'image'],
        'home-famille'      => ['Accueil', 'Les quatre vignerons', 'image'],
        'home-visite'       => ['Accueil', 'Visite et dégustation (grand fond du bloc visite)', 'image'],
        'bandeau-fond'      => ['Toutes les pages', 'Grand fond des bandeaux « Réserver une visite » (paysage, vignes)', 'image'],
        'histoire-hero'     => ['Notre histoire', 'Grande photo d’en-tête de page', 'image'],
        'histoire-famille'  => ['Notre histoire', 'Les quatre vignerons', 'image'],
        'histoire-archive'  => ['Notre histoire', 'Archive familiale (fond du manifeste)', 'image'],
        'histoire-raphael'  => ['Notre histoire', 'Raphaël au chai à barriques', 'image'],
        'histoire-mathis'   => ['Notre histoire', 'Mathis dans les vignes', 'image'],
        'frise-fond'        => ['Frise chronologique', 'Photo de fond par défaut (vignoble, archive)', 'image'],
        'gravieres-hero'    => ['Château des Gravières', 'Photo de la propriété (en-tête de page et carte de l’accueil)', 'image'],
        'gravieres-chai'    => ['Château des Gravières', 'Chai et barriques', 'image'],
        'martignac-hero'    => ['Château Martignac', 'Photo de la propriété (en-tête de page et carte de l’accueil)', 'image'],
        'martignac-sol'     => ['Château Martignac', 'Fosse pédologique / argile bleue', 'image'],
        'visites-hero'      => ['Visites', 'Grande photo d’en-tête de page', 'image'],
        'acheter-hero'      => ['Commander en ligne', 'Grande photo d’en-tête de page', 'image'],
        'pros-hero'         => ['Professionnels', 'Grande photo d’en-tête de page', 'image'],
        'contact-hero'      => ['Contact', 'Grande photo d’en-tête de page', 'image'],
        'visites-photo'     => ['Visites', 'Dégustation au domaine', 'image'],
        'logo-ambassadeur'  => ['Château Martignac', 'Macaron Ambassadeur de Graves (si droit d’usage confirmé)', 'image'],
    ];
    for ($i = 1; $i <= 12; $i++) {
        $s['frise-' . $i]      = ['Frise chronologique', 'Étape ' . $i . ' — photo de la carte', 'image'];
        $s['frise-' . $i . '-fond'] = ['Frise chronologique', 'Étape ' . $i . ' — grande photo de fond (archive, paysage)', 'image'];
    }
    foreach (wines(true) as $slug => $w) {
        foreach (bottle_views() as $suffix => [$angle, $label]) {
            $s['vin-' . $slug . $suffix] = ['Bouteilles (PNG détouré, fond transparent, même cadrage pour toutes les vues)', $w['name'] . ' — ' . $label, 'cutout'];
        }
        $s['etiquette-' . $slug]    = ['Étiquettes (bouteilles 3D de l’accueil)', $w['name'] . ' — étiquette à plat, scan ou export du fichier d’impression', 'image'];
        $s['pdf-' . $slug . '-fr']  = ['Fiches techniques', $w['name'] . ' — fiche PDF en français', 'pdf'];
        $s['pdf-' . $slug . '-en']  = ['Fiches techniques', $w['name'] . ' — fiche PDF en anglais', 'pdf'];
    }
    return $s;
}

function media_map(bool $reload = false): array
{
    static $map = null;
    if ($map === null || $reload) {
        $map = [];
        try {
            foreach (db()->query('SELECT slot, file FROM site_files') as $r) {
                if (image_name_ok((string)$r['file']) || pdf_name_ok((string)$r['file'])) $map[$r['slot']] = (string)$r['file'];
            }
        } catch (Throwable) {
            $map = [];
        }
    }
    if (!edit_mode()) return $map;
    $view = $map;
    foreach (drafts('file') as $slot => $d) {
        if ((int)$d['reset'] === 1) unset($view[$slot]);
        elseif ((string)$d['file'] !== '') $view[$slot] = (string)$d['file'];
    }
    return $view;
}

function media_seen(?string $slot = null): array
{
    static $seen = [];
    if ($slot !== null) $seen[$slot] = true;
    return array_keys($seen);
}

function media_file_url(?string $f, string $slot, bool $thumb = false, bool $any = false): ?string
{
    if ($f === null || $f === '') return media_defaults()[$slot] ?? media_placeholder($slot, $any);
    return image_name_ok($f) ? image_url($f, $thumb) : '/uploads/' . $f;
}

function bottle_views(): array
{
    return [
        ''            => [0,    'de face, étiquette bien centrée'],
        '-droite'     => [42,   'tournée vers la droite (étiquette décalée vers la gauche)'],
        '-dos-droite' => [110,  'de trois-quarts dos, contre-étiquette à droite'],
        '-dos'        => [180,  'de dos, contre-étiquette centrée'],
        '-dos-gauche' => [-113, 'de trois-quarts dos, contre-étiquette à gauche'],
        '-gauche'     => [-56,  'tournée vers la gauche (étiquette décalée vers la droite)'],
    ];
}

function media_defaults(): array
{
    $out = [];
    $names = ['' => 'face', '-droite' => 'droite', '-dos-droite' => 'dos-droite', '-dos' => 'dos', '-dos-gauche' => 'dos-gauche', '-gauche' => 'gauche'];
    foreach ($names as $suffix => $file) $out['vin-gravieres-grand-vin-rouge' . $suffix] = '/assets/bouteilles/gravieres-grand-vin-rouge-' . $file . '.webp';
    return $out;
}

function media_placeholder(string $slot, bool $any = false): ?string
{
    if ((is_production() && !$any && !edit_mode()) || in_array($slot, ['logo-ambassadeur'], true)) return null;
    $kind = media_slots()[$slot][2] ?? null;
    return $kind === 'image' && !str_starts_with($slot, 'etiquette-') ? '/assets/img/vignes.webp' : null;
}

function media_url(string $slot, bool $thumb = false): ?string
{
    $u = media_file_url(media_map()[$slot] ?? null, $slot, $thumb);
    if (!edit_mode()) return $u;
    media_seen($slot);
    return $u === null ? null : $u . '#ed=' . $slot;
}

function media_set(string $slot, string $file): void
{
    $old = media_map(true)[$slot] ?? null;
    $pdo = db();
    $pdo->prepare('DELETE FROM site_files WHERE slot = ?')->execute([$slot]);
    $pdo->prepare('INSERT INTO site_files (slot, file, updated_at) VALUES (?, ?, ?)')->execute([$slot, $file, now()]);
    if ($old !== null) media_delete_file($old);
    media_map(true);
}

function media_reset(string $slot): void
{
    $old = media_map(true)[$slot] ?? null;
    db()->prepare('DELETE FROM site_files WHERE slot = ?')->execute([$slot]);
    if ($old !== null) media_delete_file($old);
    media_map(true);
}

function media_delete_file(string $f): void
{
    if (image_name_ok($f)) { image_delete_files($f); return; }
    if (pdf_name_ok($f)) @unlink(uploads_dir() . '/' . $f);
}

function pdf_name_ok(string $f): bool
{
    return (bool)preg_match('/^[a-f0-9]{24}\.pdf$/', $f);
}

function pdf_process(string $tmp, int $err): array
{
    if ($err !== UPLOAD_ERR_OK) return [null, upload_error_message($err)];
    if (!is_uploaded_file($tmp)) return [null, 'Fichier invalide.'];
    $size = (int)@filesize($tmp);
    if ($size <= 0) return [null, 'Fichier vide.'];
    if ($size > PDF_MAX_BYTES) return [null, 'Fichier trop lourd (10 Mo maximum).'];
    $head = (string)@file_get_contents($tmp, false, null, 0, 5);
    if ($head !== '%PDF-') return [null, 'Ce fichier n’est pas un PDF.'];
    $name = bin2hex(random_bytes(12)) . '.pdf';
    if (!@move_uploaded_file($tmp, uploads_dir() . '/' . $name)) return [null, 'Enregistrement impossible.'];
    @chmod(uploads_dir() . '/' . $name, 0644);
    return [$name, null];
}

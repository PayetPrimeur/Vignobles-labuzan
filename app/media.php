<?php
declare(strict_types=1);

const PDF_MAX_BYTES = 10 * 1024 * 1024;

function media_slots(): array
{
    $s = [
        'home-hero'         => ['Accueil', 'Grande photo de la bannière (panorama du domaine)', 'image'],
        'home-famille'      => ['Accueil', 'Les quatre vignerons', 'image'],
        'home-terroir'      => ['Accueil', 'Terroir (graves, sols)', 'image'],
        'home-visite'       => ['Accueil', 'Visite et dégustation', 'image'],
        'home-saison-1'     => ['Accueil', 'Au fil des saisons — photo 1', 'image'],
        'home-saison-2'     => ['Accueil', 'Au fil des saisons — photo 2', 'image'],
        'home-saison-3'     => ['Accueil', 'Au fil des saisons — photo 3', 'image'],
        'histoire-famille'  => ['Notre histoire', 'Les quatre vignerons', 'image'],
        'histoire-archive'  => ['Notre histoire', 'Archive familiale', 'image'],
        'histoire-raphael'  => ['Notre histoire', 'Raphaël au chai à barriques', 'image'],
        'histoire-mathis'   => ['Notre histoire', 'Mathis dans les vignes', 'image'],
        'gravieres-hero'    => ['Château des Gravières', 'Photo de la propriété', 'image'],
        'gravieres-chai'    => ['Château des Gravières', 'Chai et barriques', 'image'],
        'martignac-hero'    => ['Château Martignac', 'Photo de la propriété', 'image'],
        'martignac-sol'     => ['Château Martignac', 'Fosse pédologique / argile bleue', 'image'],
        'visites-photo'     => ['Visites', 'Dégustation au domaine', 'image'],
        'logo-ambassadeur'  => ['Château Martignac', 'Macaron Ambassadeur de Graves (si droit d’usage confirmé)', 'image'],
    ];
    foreach (wines() as $slug => $w) {
        $s['vin-' . $slug]          = ['Bouteilles (PNG détouré, fond transparent)', $w['name'] . ' — de face', 'cutout'];
        $s['vin-' . $slug . '-gauche'] = ['Bouteilles (PNG détouré, fond transparent)', $w['name'] . ' — côté gauche de l’étiquette (bouteille tournée d’un quart de tour vers la droite)', 'cutout'];
        $s['vin-' . $slug . '-droite'] = ['Bouteilles (PNG détouré, fond transparent)', $w['name'] . ' — côté droit de l’étiquette (bouteille tournée d’un quart de tour vers la gauche)', 'cutout'];
        $s['vin-' . $slug . '-dos'] = ['Bouteilles (PNG détouré, fond transparent)', $w['name'] . ' — de dos', 'cutout'];
        $s['vin-' . $slug . '-profil'] = ['Bouteilles (PNG détouré, fond transparent)', $w['name'] . ' — de profil (même cadrage que l’exemple du Grand Vin Rouge)', 'cutout'];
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
    return $map;
}

function media_defaults(): array
{
    return [
        'vin-gravieres-grand-vin-rouge'        => '/assets/bouteilles/gravieres-grand-vin-rouge-face.webp',
        'vin-gravieres-grand-vin-rouge-dos'    => '/assets/bouteilles/gravieres-grand-vin-rouge-dos.webp',
        'vin-gravieres-grand-vin-rouge-profil' => '/assets/bouteilles/gravieres-grand-vin-rouge-profil.webp',
    ];
}

function media_url(string $slot, bool $thumb = false): ?string
{
    $f = media_map()[$slot] ?? null;
    if ($f === null) return media_defaults()[$slot] ?? null;
    return image_name_ok($f) ? image_url($f, $thumb) : '/uploads/' . $f;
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

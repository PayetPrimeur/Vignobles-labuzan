<?php
declare(strict_types=1);

function edit_mode(): bool
{
    static $on = null;
    if ($on === null) $on = PHP_SAPI !== 'cli' && isset($_GET['edition']) && isset($_COOKIE['labuzan_admin']) && is_logged_in();
    return $on;
}

function drafts(string $kind, bool $reload = false): array
{
    static $cache = [];
    if (!isset($cache[$kind]) || $reload) {
        $cache[$kind] = [];
        try {
            $st = db()->prepare('SELECT * FROM site_drafts WHERE kind = ?');
            $st->execute([$kind]);
            foreach ($st as $r) $cache[$kind][$r['slot']] = $r;
        } catch (Throwable) {
            $cache[$kind] = [];
        }
    }
    return $cache[$kind];
}

function draft_put(string $kind, string $slot, string $fr, string $en, bool $validated, string $file, bool $reset): void
{
    $pdo = db();
    $pdo->prepare('DELETE FROM site_drafts WHERE kind = ? AND slot = ?')->execute([$kind, $slot]);
    $pdo->prepare('INSERT INTO site_drafts (kind, slot, fr, en, validated, file, reset, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
        ->execute([$kind, $slot, $fr, $en, $validated ? 1 : 0, $file, $reset ? 1 : 0, now()]);
    drafts($kind, true);
}

function draft_del(string $kind, string $slot): void
{
    db()->prepare('DELETE FROM site_drafts WHERE kind = ? AND slot = ?')->execute([$kind, $slot]);
    drafts($kind, true);
}

function drafts_count(): int
{
    return count(drafts('text', true)) + count(drafts('file', true));
}

function draft_file_drop(string $slot): void
{
    $d = drafts('file')[$slot] ?? null;
    if ($d === null) return;
    $f = (string)$d['file'];
    if ($f !== '' && $f !== (media_map(true)[$slot] ?? null)) media_delete_file($f);
    draft_del('file', $slot);
}

function drafts_publish(): int
{
    $texts = drafts('text', true);
    $files = drafts('file', true);
    foreach ($texts as $slot => $d) {
        if (!isset(content_defs()[$slot])) continue;
        if ((int)$d['reset'] === 1) content_reset($slot);
        else content_save($slot, (string)$d['fr'], (string)$d['en'], (int)$d['validated'] === 1);
    }
    foreach ($files as $slot => $d) {
        if (!isset(media_slots()[$slot])) continue;
        if ((int)$d['reset'] === 1) media_reset($slot);
        elseif ((string)$d['file'] !== '') media_set($slot, (string)$d['file']);
    }
    db()->exec('DELETE FROM site_drafts');
    drafts('text', true);
    drafts('file', true);
    content_rows(true);
    return count($texts) + count($files);
}

function drafts_discard(): void
{
    foreach (array_keys(drafts('file', true)) as $slot) draft_file_drop($slot);
    db()->exec('DELETE FROM site_drafts');
    drafts('text', true);
    drafts('file', true);
}

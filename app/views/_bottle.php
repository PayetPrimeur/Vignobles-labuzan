<?php /** @var array $w */
$src = media_url('vin-' . $w['slug']);
if ($src !== null): ?>
<img class="bottle-img" src="<?= e($src) ?>" alt="<?= e(trim($w['name'] . ' ' . $w['vintage'])) ?>"<?= !empty($eager) ? ' fetchpriority="high"' : ' loading="lazy"' ?> decoding="async">
<?php else:
$red = $w['color'] === 'rouge';
$glass = $red ? '#2A3A2F' : '#D8CB93';
$glass2 = $red ? '#1A251E' : '#BFAE6C';
$cap = $w['chateau'] === 'martignac' ? '#354C5B' : ($red ? '#7E1B2D' : '#A18B60');
$ch = chateaux()[$w['chateau']]['name'];
$cuvee = str_starts_with($w['name'], $ch . ' ') ? substr($w['name'], strlen($ch) + 1) : $w['name'];
$id = 'g' . substr(md5($w['slug']), 0, 6);
?>
<svg class="bottle-svg" viewBox="0 0 140 440" role="img" aria-label="<?= e(trim($w['name'] . ' ' . $w['vintage'])) ?>">
  <defs>
    <linearGradient id="<?= $id ?>" x1="0" x2="1">
      <stop offset="0" stop-color="<?= $glass2 ?>"/><stop offset=".28" stop-color="<?= $glass ?>"/><stop offset=".42" stop-color="#ffffff" stop-opacity=".35"/><stop offset=".5" stop-color="<?= $glass ?>"/><stop offset="1" stop-color="<?= $glass2 ?>"/>
    </linearGradient>
  </defs>
  <path d="M56 6h28v104c0 22 40 34 40 74v236c0 9-7 14-16 14H32c-9 0-16-5-16-14V184c0-40 40-52 40-74z" fill="url(#<?= $id ?>)"/>
  <path d="M55 4h30v78H55z" fill="<?= $cap ?>"/>
  <path d="M55 70h30v4H55z" fill="#000" opacity=".18"/>
  <rect x="24" y="236" width="92" height="128" rx="2" fill="#FBF9F4"/>
  <rect x="29" y="241" width="82" height="118" rx="1" fill="none" stroke="#A18B60" stroke-width=".8"/>
  <text x="70" y="262" text-anchor="middle" font-family="Instrument Sans, sans-serif" font-size="5" letter-spacing="1" fill="#7A6744">VIGNOBLES LABUZAN</text>
  <text x="70" y="284" text-anchor="middle" font-family="Instrument Serif, serif" font-size="<?= mb_strlen($ch) > 18 ? '9.5' : '11' ?>" fill="#1F2622"><?= e($cuvee !== $w['name'] ? $ch : '') ?></text>
  <text x="70" y="304" text-anchor="middle" font-family="Instrument Serif, serif" font-style="italic" font-size="<?= mb_strlen($cuvee) > 14 ? '11' : '14' ?>" fill="<?= $red ? '#9D2338' : '#293D32' ?>"><?= e($cuvee) ?></text>
  <text x="70" y="326" text-anchor="middle" font-family="Instrument Sans, sans-serif" font-size="6" letter-spacing="2.4" fill="#1F2622"><?= e(mb_strtoupper($w['appellation'] !== '' ? $w['appellation'] : wine_color_label($w['color']))) ?></text>
  <text x="70" y="346" text-anchor="middle" font-family="Instrument Serif, serif" font-size="12" fill="#1F2622"><?= e($w['vintage']) ?></text>
</svg>
<?php endif ?>

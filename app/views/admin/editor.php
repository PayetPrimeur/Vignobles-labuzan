<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Modifier le site · Vignobles Labuzan</title>
<link rel="stylesheet" href="<?= e(asset('css/editeur.css')) ?>">
<link rel="icon" type="image/png" href="/assets/img/favicon.png">
</head>
<body class="edt">
<header class="edt-top">
  <a class="edt-back" href="/admin/" title="Retour au tableau de bord"><img src="/assets/img/logo-labuzan-240.webp" alt="" width="28" height="31"><span>Administration</span></a>
  <label class="edt-page">
    <span class="sr">Page à modifier</span>
    <select id="ed-page">
      <?php foreach ($groups as $g => $items): ?>
      <optgroup label="<?= e($g) ?>">
        <?php foreach ($items as $k => $l): ?><option value="<?= e($k) ?>"<?= $k === $key ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach ?>
      </optgroup>
      <?php endforeach ?>
    </select>
  </label>
  <div class="edt-seg" role="group" aria-label="Langue">
    <button type="button" data-lang="fr" aria-pressed="<?= $lang === 'fr' ? 'true' : 'false' ?>">FR</button>
    <button type="button" data-lang="en" aria-pressed="<?= $lang === 'en' ? 'true' : 'false' ?>">EN</button>
  </div>
  <div class="edt-seg" role="group" aria-label="Affichage">
    <button type="button" data-device="desktop" aria-pressed="true" title="Ordinateur"><svg viewBox="0 0 20 16" aria-hidden="true"><rect x="1" y="1" width="18" height="11" rx="1" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="M6 15h8" stroke="currentColor" stroke-width="1.5"/></svg><span class="sr">Ordinateur</span></button>
    <button type="button" data-device="mobile" aria-pressed="false" title="Téléphone"><svg viewBox="0 0 12 18" aria-hidden="true"><rect x="1" y="1" width="10" height="16" rx="2" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="M5 14h2" stroke="currentColor" stroke-width="1.5"/></svg><span class="sr">Téléphone</span></button>
  </div>
  <div class="edt-search">
    <input type="search" id="ed-search" placeholder="Rechercher un texte ou une photo…" autocomplete="off" aria-label="Rechercher un texte ou une photo">
    <div class="edt-results" id="ed-results" hidden></div>
  </div>
  <div class="edt-pub">
    <span class="edt-count" id="ed-count"></span>
    <button type="button" class="eb eb-line" id="ed-discard">Tout annuler</button>
    <button type="button" class="eb eb-solid" id="ed-publish">Publier</button>
  </div>
</header>
<div class="edt-body">
  <div class="edt-stage" id="ed-stage">
    <iframe id="ed-frame" title="Aperçu modifiable du site"></iframe>
    <p class="edt-loading" id="ed-loading">Chargement de la page…</p>
  </div>
  <aside class="edt-panel" id="ed-panel" aria-label="Contenus"></aside>
</div>
<p class="edt-toast" id="ed-toast" role="status" hidden></p>
<script type="application/json" id="ed-boot"><?= editor_json($boot) ?></script>
<script type="application/json" id="ed-pages"><?= editor_json($pages) ?></script>
<script type="application/json" id="ed-sections"><?= editor_json($sectionLabels) ?></script>
<script type="application/json" id="ed-fields"><?= editor_json(editor_fields()) ?></script>
<script type="application/json" id="ed-media"><?= editor_json(editor_media()) ?></script>
<script nonce="<?= CSP_NONCE ?>" src="<?= e(asset('js/editeur.js')) ?>"></script>
</body>
</html>

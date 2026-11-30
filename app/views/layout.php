<?php
$title   = $page['title'] ?? site('name');
$current = $page['current'] ?? '';
$base    = rtrim((string)config('site_url', ''), '/');
$path    = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$canon   = $base . $path;
$chx     = chateaux();
$hours   = cellar_hours();
$edit    = edit_mode();
if ($edit) header('Cache-Control: no-store');
?>
<!doctype html>
<html lang="<?= e(lang()) ?>"<?= $edit ? ' class="ed"' : '' ?>>
<head>
<meta charset="utf-8">
<?php if (!$edit): ?><script nonce="<?= CSP_NONCE ?>">(function(d){d.classList.add("js");try{var v=+localStorage.getItem("labuzan-age");if(!(v&&Date.now()-v<2592e6))d.classList.add("age-ask")}catch(e){d.classList.add("age-ask")}<?php if ($current === 'home'): ?>try{if(!matchMedia("(prefers-reduced-motion:reduce)").matches&&window.WebGLRenderingContext){d.classList.add("hs-wait");setTimeout(function(){d.classList.remove("hs-wait")},9000)}}catch(e){}<?php endif ?>})(document.documentElement)</script>
<?php endif ?>
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?= e($title) ?></title>
<?php if (!empty($page['description'])): ?><meta name="description" content="<?= e($page['description']) ?>">
<?php endif ?>
<?php if (!empty($page['noindex']) || !is_production()): ?><meta name="robots" content="noindex,nofollow">
<?php endif ?>
<?php if (empty($page['noindex'])): ?><link rel="canonical" href="<?= e($canon) ?>">
<?php endif ?>
<?php if (english_enabled() && isset($page['route'])): ?>
<link rel="alternate" hreflang="fr" href="<?= e($base . url($page['route'], $page['params'] ?? [], 'fr')) ?>">
<link rel="alternate" hreflang="en" href="<?= e($base . url($page['route'], $page['params'] ?? [], 'en')) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($base . url($page['route'], $page['params'] ?? [], 'fr')) ?>">
<?php endif ?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e(site('name')) ?>">
<meta property="og:locale" content="<?= lang() === 'en' ? 'en_GB' : 'fr_FR' ?>">
<meta property="og:title" content="<?= e($title) ?>">
<?php if (!empty($page['description'])): ?><meta property="og:description" content="<?= e($page['description']) ?>">
<?php endif ?>
<meta property="og:url" content="<?= e($canon) ?>">
<meta name="theme-color" content="#F7F4ED">
<link rel="icon" type="image/png" href="<?= e(asset('assets/img/favicon.png')) ?>">
<link rel="preload" href="/assets/fonts/instrument-serif-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/instrument-sans-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
<?php if ($edit): ?><link rel="stylesheet" href="<?= e(asset('css/editeur-page.css')) ?>">
<?php endif ?>
<?php if (in_array($current, ['home', 'contact'], true)): ?><?= winery_jsonld() ?>
<?php endif ?>
<?php if (!empty($page['jsonld'])): ?><?= $page['jsonld'] ?>
<?php endif ?>
</head>
<body>
<a class="skip" href="#contenu"><?= e(t('Aller au contenu', 'Skip to content')) ?></a>

<header class="nav">
  <div class="shell nav-in">
    <a class="brand" href="<?= e(url('home')) ?>" aria-label="<?= e(site('name') . ' – ' . t('accueil', 'home')) ?>">
      <img class="brand-logo" src="<?= e(asset('assets/img/logo-labuzan-240.webp')) ?>" alt="" width="120" height="134">
    </a>

    <nav class="nav-links" id="menu" aria-label="<?= e(t('Navigation principale', 'Main navigation')) ?>">
      <a href="<?= e(url('home')) ?>"<?= nav_current($current, 'home') ?>><?= e(t('Accueil', 'Home')) ?></a>
      <a href="<?= e(url('histoire')) ?>"<?= nav_current($current, 'histoire') ?>><?= e(t('Notre histoire', 'Our history')) ?></a>
      <div class="dd">
        <button type="button" class="dd-btn<?= in_array($current, ['gravieres', 'martignac'], true) ? ' is-current' : '' ?>" aria-expanded="false" aria-controls="dd-vins">
          <?= e(t('Nos vins', 'Our wines')) ?><svg class="chev" viewBox="0 0 12 8" aria-hidden="true"><path d="M1 1.5 6 6.5l5-5" fill="none" stroke="currentColor" stroke-width="1.4"/></svg>
        </button>
        <div class="dd-menu dd-menu-2" id="dd-vins">
          <?php foreach ($chx as $key => $c): ?>
          <a class="dd-chateau dd-col" href="<?= e(url($c['route'])) ?>" style="--hue:<?= e($c['hue']) ?>"<?= nav_current($current, $key) ?>>
            <small><?= e($c['kicker']) ?></small><?= e($c['name']) ?>
            <span class="dd-count"><?= count(wines_of($key)) ?> <?= e(t('cuvées', 'wines')) ?> →</span>
          </a>
          <?php endforeach ?>
        </div>
      </div>
      <a href="<?= e(url('visites')) ?>"<?= nav_current($current, 'visites') ?>><?= e(t('Visites & dégustations', 'Visits & tastings')) ?></a>
      <a href="<?= e(url('acheter')) ?>"<?= nav_current($current, 'acheter') ?>><?= e(t('Commander en ligne', 'Order online')) ?></a>
      <a href="<?= e(url('pros')) ?>"<?= nav_current($current, 'pros') ?>><?= e(t('Professionnels', 'Trade')) ?></a>
      <a href="<?= e(url('contact')) ?>"<?= nav_current($current, 'contact') ?>><?= e(t('Contact', 'Contact')) ?></a>
      <?php if (english_enabled() && isset($page['route'])): ?>
      <span class="lang">
        <a href="<?= e(url($page['route'], $page['params'] ?? [], 'fr')) ?>" hreflang="fr" lang="fr"<?= lang() === 'fr' ? ' aria-current="true"' : '' ?>>FR</a>
        <a href="<?= e(url($page['route'], $page['params'] ?? [], 'en')) ?>" hreflang="en" lang="en"<?= lang() === 'en' ? ' aria-current="true"' : '' ?>>EN</a>
      </span>
      <?php endif ?>
      <a class="btn btn-solid nav-cta" href="<?= e(url('visites')) ?>#reserver"><?= e(t('Réserver une visite gratuite', 'Book a free visit')) ?></a>
    </nav>

    <button type="button" class="burger" aria-label="<?= e(t('Ouvrir le menu', 'Open menu')) ?>" aria-expanded="false" aria-controls="menu"><span></span><span></span><span></span></button>
  </div>
</header>

<main id="contenu">
<?= $content ?>
</main>

<footer class="foot">
  <span class="ghost" aria-hidden="true">Labuzan</span>
  <div class="shell foot-grid">
    <div class="foot-id">
      <img class="foot-logo" src="<?= e(asset('assets/img/logo-labuzan-clair-480.webp')) ?>" alt="<?= e(site('name')) ?>" width="160" height="178" loading="lazy">
      <p class="foot-tag"><?= e(site('tagline')) ?> · Portets · Graves</p>
      <?= social_render('social-foot') ?>
    </div>
    <div>
      <h2 class="foot-h"><?= e(t('Nous trouver', 'Find us')) ?></h2>
      <address>
        <?= e(site('street')) ?><br><?= e(site('zip') . ' ' . site('city')) ?><br>
        <a href="<?= e(phone_href(site('phone'))) ?>"><?= e(site('phone')) ?></a><br>
        <a href="mailto:<?= e(site('email')) ?>"><?= e(site('email')) ?></a>
      </address>
    </div>
    <div>
      <h2 class="foot-h"><?= e(t('Caveau', 'Cellar door')) ?></h2>
      <p><?= e($hours['days']) ?><br><?= e($hours['slots']) ?><br><span class="muted"><?= e($hours['note']) ?></span></p>
      <p><a class="lnk" href="<?= e(url('visites')) ?>#reserver"><?= e(t('Réserver une visite gratuite', 'Book a free visit')) ?></a></p>
    </div>
    <nav aria-label="<?= e(t('Pied de page', 'Footer')) ?>">
      <h2 class="foot-h"><?= e(t('Le domaine', 'The estate')) ?></h2>
      <ul class="foot-links">
        <li><a href="<?= e(url('histoire')) ?>"><?= e(t('Notre histoire', 'Our history')) ?></a></li>
        <li><a href="<?= e(url('gravieres')) ?>">Château des Gravières</a></li>
        <li><a href="<?= e(url('martignac')) ?>">Château Martignac</a></li>
        <li><a href="<?= e(url('visites')) ?>"><?= e(t('Visites & dégustations', 'Visits & tastings')) ?></a></li>
        <li><a href="<?= e(url('acheter')) ?>"><?= e(t('Commander en ligne', 'Order online')) ?></a></li>
        <li><a href="<?= e(url('pros')) ?>"><?= e(t('Professionnels', 'Trade')) ?></a></li>
        <li><a href="<?= e(url('contact')) ?>"><?= e(t('Contact', 'Contact')) ?></a></li>
      </ul>
    </nav>
  </div>
  <div class="shell foot-base">
    <p>© <?= date('Y') ?> <?= e(site('name')) ?></p>
    <p class="foot-legal">
      <a href="<?= e(url('mentions')) ?>"><?= e(t('Mentions légales', 'Legal notice')) ?></a>
      <a href="<?= e(url('confidentialite')) ?>"><?= e(t('Confidentialité', 'Privacy')) ?></a>
      <button type="button" class="foot-ck" data-ck-open><?= e(t('Gestion des cookies', 'Cookie settings')) ?></button>
    </p>
  </div>
  <p class="health"><?= e(site('health')) ?></p>
</footer>

<div class="age" role="dialog" aria-modal="true" aria-labelledby="age-t" aria-describedby="age-d" hidden>
  <div class="age-box">
    <img class="age-logo" src="<?= e(asset('assets/img/logo-labuzan-480.webp')) ?>" alt="<?= e(site('name')) ?>" width="150" height="167">
    <h2 id="age-t"><?= e(t('Bienvenue au domaine', 'Welcome to the estate')) ?></h2>
    <p id="age-d"><?= e(t("Ce site présente des boissons alcoolisées. Pour le consulter, vous devez avoir l'âge légal de consommation d'alcool dans votre pays (18 ans en France).", 'This website presents alcoholic beverages. To visit it, you must be of legal drinking age in your country (18 in France).')) ?></p>
    <div class="age-act">
      <button type="button" class="btn btn-solid" data-age="yes"><?= e(t("J'ai 18 ans ou plus", 'I am 18 or older')) ?></button>
      <button type="button" class="btn" data-age="no"><?= e(t("Je n'ai pas 18 ans", 'I am under 18')) ?></button>
    </div>
    <p class="age-no" role="alert" hidden><?= e(t("Nous sommes désolés : l'accès à ce site est réservé aux personnes ayant l'âge légal de consommer de l'alcool.", 'We are sorry: access to this website is restricted to people of legal drinking age.')) ?></p>
    <p class="age-health"><?= e(site('health')) ?></p>
  </div>
</div>

<section class="ck" role="dialog" aria-labelledby="ck-t" data-ck hidden>
  <p class="ck-t" id="ck-t"><?= t('<b>Cookies</b> — Calendly (réservation) et Google Maps (carte) en déposent. Aucun cookie publicitaire.', '<b>Cookies</b> — Calendly (booking) and Google Maps (map) set some. No advertising cookies.') ?> <a class="lnk" href="<?= e(url('confidentialite')) ?>"><?= e(t('En savoir plus', 'Learn more')) ?></a></p>
  <div class="ck-opts" data-ck-opts hidden>
    <label class="ck-opt"><input type="checkbox" data-ck-key="cal"><span>Calendly <small><?= e(t('réservation', 'booking')) ?></small></span></label>
    <label class="ck-opt"><input type="checkbox" data-ck-key="map"><span>Google Maps <small><?= e(t('carte', 'map')) ?></small></span></label>
  </div>
  <div class="ck-act">
    <button type="button" class="ck-b ck-b-on" data-ck-all><?= e(t('Accepter', 'Accept')) ?></button>
    <button type="button" class="ck-b ck-b-on" data-ck-deny><?= e(t('Refuser', 'Decline')) ?></button>
    <button type="button" class="ck-b" data-ck-more><?= e(t('Personnaliser', 'Customise')) ?></button>
    <button type="button" class="ck-b" data-ck-save hidden><?= e(t('Enregistrer', 'Save')) ?></button>
  </div>
</section>

<?php if ($edit): ?><script type="application/json" id="ed-data"><?= editor_page_json($page) ?></script>
<?php else: ?>
<?php if (!is_production()): ?><p class="preprod" aria-hidden="true"><?= e(t('Préproduction · non indexée', 'Pre-production · not indexed')) ?></p>
<?php endif ?>
<script nonce="<?= CSP_NONCE ?>" src="<?= e(asset('js/site.js')) ?>"></script>
<?php if ($current === 'home'): ?><script type="module" nonce="<?= CSP_NONCE ?>" src="<?= e(asset('js/bottle3d.js')) ?>"></script>
<?php endif ?>
<?php endif ?>
</body>
</html>

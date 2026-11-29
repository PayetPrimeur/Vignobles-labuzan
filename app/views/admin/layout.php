<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= e($title) ?> · Administration · Vignobles Labuzan</title>
<link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
<link rel="icon" type="image/png" href="/assets/img/logo-labuzan-240.png">
</head>
<body class="adm">
<header class="adm-top">
  <div class="shell">
    <strong class="adm-brand"><img src="/assets/img/logo-labuzan-240.png" alt="" width="40" height="45">Vignobles Labuzan · Administration</strong>
    <?php if ($logged): ?>
    <nav aria-label="Administration">
      <a href="/admin/">Tableau de bord</a>
      <a href="/admin/produits.php">Produits</a>
      <a href="/admin/contenu.php">Textes et fiches</a>
      <a href="/admin/photos.php">Photos et fiches</a>
      <a href="/admin/demandes.php">Demandes<?= $newOrders > 0 ? ' (' . $newOrders . ')' : '' ?></a>
      <a href="/admin/messages.php">Messages<?= $newMsg > 0 ? ' (' . $newMsg . ')' : '' ?></a>
      <a href="/admin/reseaux.php">Réseaux</a>
      <a href="/admin/securite.php">Sécurité</a>
      <a href="/" target="_blank" rel="noopener">Voir le site</a>
      <form method="post" action="/admin/deconnexion.php"><?= csrf_field() ?><button class="btn" type="submit">Déconnexion</button></form>
    </nav>
    <?php endif ?>
  </div>
</header>
<main class="shell adm-in">
<?= $content ?>
</main>
<script nonce="<?= CSP_NONCE ?>">
document.addEventListener('submit',function(e){var m=e.target.getAttribute('data-confirm-form');if(m&&!confirm(m))e.preventDefault()});
document.addEventListener('click',function(e){var b=e.target.closest('[data-confirm]');if(b&&!confirm(b.getAttribute('data-confirm')))e.preventDefault()});
</script>
</body>
</html>

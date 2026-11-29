<h1>Tableau de bord</h1>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<div class="cards">
  <a class="card" href="/admin/messages.php?status=new"><b><?= (int)$counts['messages'] ?></b><span>Nouveaux messages de contact</span><span class="soon">Voir →</span></a>
  <a class="card" href="/admin/reseaux.php"><b>↗</b><span>Réseaux sociaux</span><span class="soon">Modifier →</span></a>
  <a class="card" href="/admin/securite.php"><b>✓</b><span>Mot de passe et e-mail</span><span class="soon">Gérer →</span></a>
</div>
<p class="hint">Utilisez « Sécurité » pour changer le mot de passe ou l’adresse e-mail de l’administration.</p>

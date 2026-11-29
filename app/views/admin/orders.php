<div class="bar"><h1>Demandes de commande</h1>
  <a class="btn btn-line" href="/admin/demandes.php<?= $only ? '' : '?status=new' ?>"><?= $only ? 'Voir toutes' : 'Seulement les nouvelles' ?></a></div>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<p class="hint">Chaque demande est aussi envoyée par e-mail. Ce ne sont pas des commandes fermes : répondez au client avec vos tarifs et disponibilités.</p>
<?php if (!$rows): ?><p class="hint">Aucune demande pour le moment.</p><?php endif ?>
<?php foreach ($rows as $r): $items = json_decode((string)$r['items'], true) ?: []; ?>
<article class="resa-row<?= $r['status'] === 'new' ? ' is-new' : '' ?>">
  <div class="resa-head">
    <strong>N° <?= (int)$r['id'] ?> — <?= e($r['name']) ?></strong>
    <span class="rtag <?= $r['status'] === 'new' ? 'rtag-new' : '' ?>"><?= $r['status'] === 'new' ? 'Nouvelle' : 'Traitée' ?></span>
    <?php if (!(int)$r['email_sent']): ?><span class="rtag rtag-warn">E-mail non envoyé</span><?php endif ?>
    <small><?= e(date('d/m/Y H:i', strtotime($r['created_at']))) ?></small>
  </div>
  <dl class="resa-dl">
    <dt>Cuvées</dt><dd><?php foreach ($items as $it): ?><?= (int)$it['qty'] ?> × <?= e($it['name'] . ' ' . $it['vintage']) ?><br><?php endforeach ?></dd>
    <dt>Mode</dt><dd><?= $r['mode'] === 'livraison' ? 'Livraison — ' . e($r['postcode']) : 'Retrait à la propriété' ?></dd>
    <dt>E-mail</dt><dd><a class="lnk" href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a></dd>
    <?php if ($r['phone'] !== ''): ?><dt>Téléphone</dt><dd><a class="lnk" href="tel:<?= e(preg_replace('/[^0-9+]/', '', $r['phone'])) ?>"><?= e($r['phone']) ?></a></dd><?php endif ?>
    <?php if ($r['message'] !== ''): ?><dt>Message</dt><dd><?= nl2br(e($r['message'])) ?></dd><?php endif ?>
  </dl>
  <form method="post" class="resa-act">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="f" value="<?= $only ? 'new' : '' ?>">
    <?php if ($r['status'] === 'new'): ?><button class="btn" name="do" value="done" type="submit">Marquer comme traitée</button>
    <?php else: ?><button class="btn btn-line" name="do" value="new" type="submit">Remettre en nouvelle</button><?php endif ?>
    <button class="btn del" name="do" value="delete" type="submit" data-confirm="Supprimer cette demande ?">Supprimer</button>
  </form>
</article>
<?php endforeach ?>

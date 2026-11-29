<?php $hours = cellar_hours(); $f = $order['form']; $er = $order['errors']; $pre = (string)($_GET['vin'] ?? ''); ?>
<?php partial('page_head', [
    'eyebrow'  => t('Acheter nos vins', 'Buy our wines'),
    'h1'       => t('<strong>Acheter nos vins</strong> <em>directement à la propriété.</em>', '<strong>Buy our wines</strong> <em>directly at the estate.</em>'),
    'sub_slot' => 'acheter.intro',
    'bg'       => 'acheter-hero',
    'short'    => true,
    'ghost'    => 'Graves',
    'ctas'     => [[t('Faire une demande de commande', 'Send an order request'), '#commande'], [t('Nous contacter', 'Contact us'), url('contact')]],
]); ?>

<section class="shell facts reveal">
  <dl>
    <div><dt><?= e(t('Caveau', 'Cellar door')) ?></dt><dd><?= e($hours['days']) ?></dd></div>
    <div><dt><?= e(t('Horaires', 'Opening hours')) ?></dt><dd><?= e($hours['slots']) ?></dd></div>
    <div><dt><?= e(t('Adresse', 'Address')) ?></dt><dd><?= e(site('street') . ', ' . site('city')) ?></dd></div>
    <div><dt><?= e(t('Téléphone', 'Phone')) ?></dt><dd><a href="<?= e(phone_href(site('phone'))) ?>"><?= e(site('phone')) ?></a></dd></div>
  </dl>
</section>

<section class="estates">
  <div class="shell">
    <?php partial('sec_head', ['eyebrow' => t('Nos cuvées', 'Our wines'), 'title' => t('<strong>Les vins</strong> <em>de la famille.</em>', 'The family’s <strong>wines.</strong>'), 'center' => true]); ?>
    <div class="wgrid wgrid-6"><?php foreach (array_keys(wines()) as $slug) partial('wine_card', ['w' => wine($slug)]); ?></div>
  </div>
</section>

<section class="order" id="commande">
  <div class="shell order-in">
    <div class="order-copy">
      <?php partial('sec_head', ['eyebrow' => t('Demande de commande', 'Order request'), 'title' => t('Dites-nous <em>ce qui vous ferait plaisir.</em>', 'Tell us <em>what you would like.</em>')]); ?>
      <?= cp('acheter.form_intro', ['class' => 'prose reveal']) ?>
      <?= cp('acheter.conditions', ['class' => 'prose reveal']) ?>
      <p class="reveal muted"><?= e(t('La vente d’alcool est interdite aux mineurs. En envoyant ce formulaire, vous attestez avoir l’âge légal.', 'The sale of alcohol to minors is prohibited. By sending this form, you confirm you are of legal drinking age.')) ?></p>
    </div>
    <div class="order-form reveal">
      <?php if ($thanks): ?>
      <p class="form-ok" role="status"><?= e(t('Merci ! Votre demande est bien envoyée. Nous revenons vers vous rapidement avec nos tarifs et nos disponibilités.', 'Thank you! Your request has been sent. We will get back to you shortly with our prices and availability.')) ?></p>
      <?php elseif (!order_wines()): ?>
      <p class="form-ok"><?= e(t('Contactez-nous pour connaître les vins disponibles.', 'Contact us to find out which wines are available.')) ?> <a class="lnk" href="<?= e(url('contact')) ?>"><?= e(t('Nous contacter', 'Contact us')) ?></a></p>
      <?php else: ?>
      <?php if (isset($er['_'])): ?><p class="form-err" role="alert"><?= e($er['_']) ?></p><?php endif ?>
      <form method="post" action="<?= e(url('acheter')) ?>#commande" class="form" novalidate>
        <input type="hidden" name="t" value="<?= e(form_token()) ?>">
        <div class="form-trap" aria-hidden="true"><label>Ne pas remplir <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <fieldset class="qty">
          <legend><?= e(t('Cuvées et nombre de bouteilles *', 'Wines and number of bottles *')) ?></legend>
          <?php foreach (order_wines() as $slug => $w): $val = $f['qty'][$slug] ?? ($pre === $slug && !$er ? '6' : ''); ?>
          <label class="qty-row">
            <span class="qty-name"><span class="dot dot-<?= e($w['color']) ?>" aria-hidden="true"></span><?= e($w['name']) ?> <small><?= e($w['vintage']) ?></small></span>
            <input type="number" name="qty[<?= e($slug) ?>]" min="0" max="999" step="1" inputmode="numeric" value="<?= e((string)$val) ?>" aria-label="<?= e(t('Nombre de bouteilles', 'Number of bottles') . ' – ' . $w['name']) ?>">
          </label>
          <?php endforeach ?>
          <?php if (isset($er['qty'])): ?><span class="form-err"><?= e($er['qty']) ?></span><?php endif ?>
        </fieldset>
        <fieldset class="mode">
          <legend><?= e(t('Retrait ou livraison', 'Collection or delivery')) ?></legend>
          <?php foreach (order_modes() as $k => $lbl): ?>
          <label class="radio"><input type="radio" name="mode" value="<?= e($k) ?>"<?= $f['mode'] === $k ? ' checked' : '' ?>><span><?= e($lbl) ?></span></label>
          <?php endforeach ?>
          <label class="postcode"><span><?= e(t('Code postal de livraison', 'Delivery postcode')) ?></span>
            <input type="text" name="postcode" maxlength="12" autocomplete="postal-code" value="<?= e($f['postcode']) ?>">
            <?php if (isset($er['postcode'])): ?><span class="form-err"><?= e($er['postcode']) ?></span><?php endif ?></label>
        </fieldset>
        <div class="form-two">
          <label><span><?= e(t('Nom *', 'Name *')) ?></span>
            <input type="text" name="name" required maxlength="120" autocomplete="name" value="<?= e($f['name']) ?>">
            <?php if (isset($er['name'])): ?><span class="form-err"><?= e($er['name']) ?></span><?php endif ?></label>
          <label><span><?= e(t('E-mail *', 'Email *')) ?></span>
            <input type="email" name="email" required maxlength="190" autocomplete="email" value="<?= e($f['email']) ?>">
            <?php if (isset($er['email'])): ?><span class="form-err"><?= e($er['email']) ?></span><?php endif ?></label>
        </div>
        <label><span><?= e(t('Téléphone', 'Phone')) ?></span>
          <input type="tel" name="phone" maxlength="40" autocomplete="tel" value="<?= e($f['phone']) ?>">
          <?php if (isset($er['phone'])): ?><span class="form-err"><?= e($er['phone']) ?></span><?php endif ?></label>
        <label><span><?= e(t('Message', 'Message')) ?></span>
          <textarea name="message" rows="4" maxlength="2000"><?= e($f['message']) ?></textarea>
          <?php if (isset($er['message'])): ?><span class="form-err"><?= e($er['message']) ?></span><?php endif ?></label>
        <?php require __DIR__ . '/_consent.php'; ?>
        <?php require __DIR__ . '/_captcha.php'; ?>
        <div><button class="btn btn-solid" type="submit"><?= e(t('Envoyer ma demande', 'Send my request')) ?></button></div>
      </form>
      <?php endif ?>
    </div>
  </div>
</section>

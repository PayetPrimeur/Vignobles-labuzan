<?php if ($thanks): ?>
<p class="form-ok" role="status"><?= e(t('Merci ! Votre message est bien envoyé. Nous vous répondons dans les meilleurs délais.', 'Thank you! Your message has been sent. We will get back to you as soon as possible.')) ?></p>
<?php else: $f = $contact['form']; $er = $contact['errors']; ?>
<?php if (isset($er['_'])): ?><p class="form-err" role="alert"><?= e($er['_']) ?></p><?php endif ?>
<form method="post" action="<?= e(url('contact')) ?>#formulaire" class="form" novalidate>
  <input type="hidden" name="t" value="<?= e(form_token()) ?>">
  <div class="form-trap" aria-hidden="true"><label>Ne pas remplir <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
  <div class="form-two">
    <label><span><?= e(t('Nom *', 'Name *')) ?></span>
      <input type="text" name="name" required maxlength="120" autocomplete="name" value="<?= e($f['name']) ?>">
      <?php if (isset($er['name'])): ?><span class="form-err"><?= e($er['name']) ?></span><?php endif ?></label>
    <label><span><?= e(t('E-mail *', 'Email *')) ?></span>
      <input type="email" name="email" required maxlength="190" autocomplete="email" value="<?= e($f['email']) ?>">
      <?php if (isset($er['email'])): ?><span class="form-err"><?= e($er['email']) ?></span><?php endif ?></label>
  </div>
  <div class="form-two">
    <label><span><?= e(t('Téléphone', 'Phone')) ?></span>
      <input type="tel" name="phone" maxlength="40" autocomplete="tel" value="<?= e($f['phone']) ?>">
      <?php if (isset($er['phone'])): ?><span class="form-err"><?= e($er['phone']) ?></span><?php endif ?></label>
    <label><span><?= e(t('Sujet', 'Topic')) ?></span>
      <select name="topic">
        <?php foreach (contact_topics() as $k => $lbl): ?><option value="<?= e((string)$k) ?>"<?= $f['topic'] === (string)$k ? ' selected' : '' ?>><?= e($lbl) ?></option><?php endforeach ?>
      </select></label>
  </div>
  <label><span><?= e(t('Message *', 'Message *')) ?></span>
    <textarea name="message" rows="6" required maxlength="3000"><?= e($f['message']) ?></textarea>
    <?php if (isset($er['message'])): ?><span class="form-err"><?= e($er['message']) ?></span><?php endif ?></label>
  <?php require __DIR__ . '/_consent.php'; ?>
  <?php require __DIR__ . '/_captcha.php'; ?>
  <div><button class="btn btn-solid" type="submit"><?= e(t('Envoyer le message', 'Send message')) ?></button></div>
</form>
<?php endif ?>

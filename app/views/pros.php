<?php $f = $contact['form']; $er = $contact['errors']; ?>
<?php partial('page_head', [
    'eyebrow'  => t('Professionnels', 'Trade'),
    'h1'       => t('<strong>Travailler avec</strong> <em>les Vignobles Labuzan.</em>', '<strong>Working with</strong> <em>Vignobles Labuzan.</em>'),
    'sub_slot' => 'pros.intro',
    'bg'       => 'pros-hero',
    'short'    => true,
    'ghost'    => 'Labuzan',
    'ctas'     => [[t('Contacter notre équipe commerciale', 'Contact our sales team'), '#formulaire']],
]); ?>

<section class="text-block">
  <div class="shell pros-in">
    <div>
      <?php partial('sec_head', ['eyebrow' => t('Notre gamme', 'Our range'), 'title' => t('<strong>Graves</strong> <em>et Bordeaux Supérieur.</em>', '<strong>Graves</strong> <em>and Bordeaux Supérieur.</em>')]); ?>
      <?php if ($offer = c_lines('pros.offre')): ?><ul <?= c_wrap_attrs('pros.offre', 'checks reveal') ?>><?php foreach ($offer as $o): ?><li><?= e($o) ?></li><?php endforeach ?></ul><?php endif ?>
    </div>
    <div class="reveal">
      <p class="kicker"><?= e(t('Fiches techniques', 'Technical sheets')) ?></p>
      <ul class="sheets">
        <?php foreach (array_keys(wines()) as $slug): $w = wine($slug); $pfr = media_url('pdf-' . $slug . '-fr'); $pen = media_url('pdf-' . $slug . '-en'); ?>
        <li>
          <a href="<?= e(url('vin', ['slug' => $slug])) ?>"><span class="dot dot-<?= e($w['color']) ?>" aria-hidden="true"></span><?= e($w['name']) ?> <small><?= e($w['vintage']) ?></small></a>
          <span class="sheet-dl">
            <?php if ($pfr): ?><a class="lnk" href="<?= e($pfr) ?>" target="_blank" rel="noopener">PDF FR</a><?php endif ?>
            <?php if ($pen): ?><a class="lnk" href="<?= e($pen) ?>" target="_blank" rel="noopener">PDF EN</a><?php endif ?>
            <?php if (!$pfr && !$pen): ?><span class="muted"><?= e(t('Sur demande', 'On request')) ?></span><?php endif ?>
          </span>
        </li>
        <?php endforeach ?>
      </ul>
    </div>
  </div>
</section>

<section class="order" id="formulaire">
  <div class="shell order-in">
    <div class="order-copy">
      <?php partial('sec_head', ['eyebrow' => t('Demande professionnelle', 'Trade enquiry'), 'title' => t('<strong>Tarifs</strong>, échantillons, <em>rendez-vous.</em>', '<strong>Prices</strong>, samples, <em>meetings.</em>')]); ?>
      <p class="reveal"><?= e(t('Présentez-nous votre activité : nous vous répondons avec les informations adaptées.', 'Tell us about your business: we will reply with the relevant information.')) ?></p>
    </div>
    <div class="order-form reveal">
      <?php if ($thanks): ?>
      <p class="form-ok" role="status"><?= e(t('Merci ! Votre demande est bien envoyée. Nous vous répondons dans les meilleurs délais.', 'Thank you! Your enquiry has been sent. We will reply as soon as possible.')) ?></p>
      <?php else: ?>
      <?php if (isset($er['_'])): ?><p class="form-err" role="alert"><?= e($er['_']) ?></p><?php endif ?>
      <form method="post" action="<?= e(url('pros')) ?>#formulaire" class="form" novalidate>
        <input type="hidden" name="t" value="<?= e(form_token()) ?>">
        <div class="form-trap" aria-hidden="true"><label>Ne pas remplir <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="form-two">
          <label><span><?= e(t('Société *', 'Company *')) ?></span>
            <input type="text" name="company" required maxlength="120" autocomplete="organization" value="<?= e($f['company']) ?>">
            <?php if (isset($er['company'])): ?><span class="form-err"><?= e($er['company']) ?></span><?php endif ?></label>
          <label><span><?= e(t('Pays *', 'Country *')) ?></span>
            <input type="text" name="country" required maxlength="80" autocomplete="country-name" value="<?= e($f['country']) ?>">
            <?php if (isset($er['country'])): ?><span class="form-err"><?= e($er['country']) ?></span><?php endif ?></label>
        </div>
        <label><span><?= e(t('Type d’activité *', 'Line of business *')) ?></span>
          <select name="activity" required>
            <option value=""><?= e(t('Choisir…', 'Choose…')) ?></option>
            <?php foreach (pro_activities() as $k => $lbl): ?><option value="<?= e($k) ?>"<?= $f['activity'] === $k ? ' selected' : '' ?>><?= e($lbl) ?></option><?php endforeach ?>
          </select>
          <?php if (isset($er['activity'])): ?><span class="form-err"><?= e($er['activity']) ?></span><?php endif ?></label>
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
        <label><span><?= e(t('Message *', 'Message *')) ?></span>
          <textarea name="message" rows="5" required maxlength="3000"><?= e($f['message']) ?></textarea>
          <?php if (isset($er['message'])): ?><span class="form-err"><?= e($er['message']) ?></span><?php endif ?></label>
        <?php require __DIR__ . '/_consent.php'; ?>
        <?php require __DIR__ . '/_captcha.php'; ?>
        <div><button class="btn btn-solid" type="submit"><?= e(t('Envoyer ma demande', 'Send my enquiry')) ?></button></div>
      </form>
      <?php endif ?>
    </div>
  </div>
</section>

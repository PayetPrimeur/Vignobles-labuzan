<?php $dpo = legal('dpo_email'); $mailto = '<a href="mailto:' . e($dpo) . '">' . e($dpo) . '</a>'; ?>
<?php partial('page_head', [
    'eyebrow' => t('Vos données', 'Your data'),
    'h1'      => t('Politique de <em>confidentialité.</em>', '<em>Privacy</em> policy.'),
]); ?>
<section class="shell legal">
  <p><?= e(t('Cette page explique simplement quelles données personnelles nous collectons, pourquoi, combien de temps nous les gardons et comment exercer vos droits, conformément au Règlement général sur la protection des données (RGPD).', 'This page explains in plain words which personal data we collect, why, how long we keep it and how to exercise your rights, in line with the General Data Protection Regulation (GDPR).')) ?></p>

  <h2><?= e(t('Responsable du traitement', 'Data controller')) ?></h2>
  <p><strong><?= legal_or_todo('company') ?></strong>, <?= legal_or_todo('address') ?> — <?= $mailto ?></p>

  <h2><?= e(t('Données collectées et finalités', 'Data collected and purposes')) ?></h2>
  <ul>
    <li><?= t('<strong>Formulaire de contact</strong> : nom, e-mail, téléphone (facultatif), sujet et message. Finalité : répondre à votre demande. Base légale : votre consentement et notre intérêt légitime à répondre aux sollicitations.', '<strong>Contact form</strong>: name, email, phone (optional), topic and message. Purpose: to answer your request. Legal basis: your consent and our legitimate interest in replying to enquiries.') ?></li>
    <li><?= t('<strong>Protection contre le spam</strong> : une empreinte chiffrée et irréversible de votre adresse IP (jamais l’adresse elle-même) sert à limiter le nombre d’envois. Base légale : intérêt légitime (sécurité du site).', '<strong>Spam protection</strong>: an encrypted, irreversible fingerprint of your IP address (never the address itself) is used to limit the number of submissions. Legal basis: legitimate interest (site security).') ?></li>
  </ul>

  <h2><?= e(t('Durée de conservation', 'Retention period')) ?></h2>
  <p><?= e(t('Vos messages sont conservés le temps de traiter votre demande, puis au maximum 3 ans après le dernier échange. Vous pouvez demander leur suppression à tout moment.', 'Your messages are kept while we handle your request, then for a maximum of 3 years after our last exchange. You can ask for them to be deleted at any time.')) ?></p>

  <h2><?= e(t('Destinataires', 'Recipients')) ?></h2>
  <p><?= e(t('Vos données sont réservées à la famille Labuzan et à son équipe. Elles sont hébergées en France par OVH SAS, notre sous-traitant technique. Nous ne vendons ni ne louons vos données.', 'Your data is reserved for the Labuzan family and its team. It is hosted in France by OVH SAS, our technical processor. We never sell or rent your data.')) ?></p>

  <h2><?= e(t('Cookies et traceurs', 'Cookies and trackers')) ?></h2>
  <p><?= e(t('Ce site n’utilise aucun cookie publicitaire ni outil de mesure d’audience. Votre confirmation d’âge est enregistrée dans votre navigateur pendant 30 jours afin de ne pas vous la redemander : elle est strictement nécessaire au fonctionnement du site. Les polices de caractères sont hébergées sur le site lui-même. Un cookie technique de session est utilisé uniquement dans l’espace d’administration.', 'This site uses no advertising cookies or audience-measurement tools. Your age confirmation is stored in your browser for 30 days so we do not ask again: it is strictly necessary for the site to work. Fonts are hosted on the site itself. A technical session cookie is used only in the administration area.')) ?></p>

  <h2><?= e(t('Vos droits', 'Your rights')) ?></h2>
  <p><?= t('Vous disposez d’un droit d’accès, de rectification, d’effacement, de limitation, d’opposition et de portabilité de vos données. Pour les exercer, écrivez-nous à ' . $mailto . ' : nous répondons dans un délai d’un mois. Vous pouvez aussi introduire une réclamation auprès de la CNIL (<a href="https://www.cnil.fr" rel="noopener" target="_blank">www.cnil.fr</a>).', 'You have the right to access, rectify, erase, restrict, object to and port your data. To exercise them, write to ' . $mailto . ': we reply within one month. You can also lodge a complaint with the CNIL (<a href="https://www.cnil.fr" rel="noopener" target="_blank">www.cnil.fr</a>).') ?></p>

  <h2><?= e(t('Sécurité', 'Security')) ?></h2>
  <p><?= e(t('Le site est servi en HTTPS, l’administration est protégée par mot de passe et les formulaires sont protégés contre les abus.', 'The site is served over HTTPS, the administration area is password-protected and the forms are protected against abuse.')) ?></p>
</section>

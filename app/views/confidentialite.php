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
    <li><?= t('<strong>Demande de commande</strong> : nom, e-mail, téléphone (facultatif), cuvées et quantités souhaitées, mode de retrait ou code postal de livraison, message. Finalité : vous répondre avec nos tarifs et disponibilités. Base légale : mesures précontractuelles prises à votre demande.', '<strong>Order request</strong>: name, email, phone (optional), wines and quantities, collection or delivery postcode, message. Purpose: to reply with our prices and availability. Legal basis: pre-contractual steps taken at your request.') ?></li>
    <li><?= t('<strong>Formulaire professionnel</strong> : en plus des informations du formulaire de contact, nom de la société, pays et type d’activité. Finalité : répondre à votre demande commerciale. Base légale : intérêt légitime.', '<strong>Trade form</strong>: in addition to the contact form details, company name, country and line of business. Purpose: to answer your trade enquiry. Legal basis: legitimate interest.') ?></li>
    <li><?= t('<strong>Réservation de visite</strong> : elle est gérée par Calendly (Calendly LLC, États-Unis), qui collecte les informations saisies dans son calendrier (nom, e-mail, téléphone, nombre de participants, langue). Le calendrier ne se charge que si vous cliquez pour l’afficher. Consultez la politique de confidentialité de Calendly sur <a href="https://calendly.com/privacy" rel="noopener" target="_blank">calendly.com/privacy</a>.', '<strong>Visit booking</strong>: handled by Calendly (Calendly LLC, United States), which collects the details entered in its calendar (name, email, phone, number of guests, language). The calendar only loads if you click to display it. See Calendly’s privacy policy at <a href="https://calendly.com/privacy" rel="noopener" target="_blank">calendly.com/privacy</a>.') ?></li>
    <li><?= t('<strong>Protection contre le spam</strong> : une empreinte chiffrée et irréversible de votre adresse IP (jamais l’adresse elle-même) sert à limiter le nombre d’envois. Base légale : intérêt légitime (sécurité du site).', '<strong>Spam protection</strong>: an encrypted, irreversible fingerprint of your IP address (never the address itself) is used to limit the number of submissions. Legal basis: legitimate interest (site security).') ?></li>
  </ul>

  <h2><?= e(t('Durée de conservation', 'Retention period')) ?></h2>
  <p><?= e(t('Vos messages et demandes sont conservés le temps de traiter votre demande, puis au maximum 3 ans après le dernier échange. Vous pouvez demander leur suppression à tout moment.', 'Your messages and requests are kept while we handle your request, then for a maximum of 3 years after our last exchange. You can ask for them to be deleted at any time.')) ?></p>

  <h2><?= e(t('Destinataires', 'Recipients')) ?></h2>
  <p><?= e(t('Vos données sont réservées à la famille Labuzan et à son équipe. Elles sont hébergées en France par OVH SAS, notre sous-traitant technique ; les réservations de visite sont traitées par Calendly. Nous ne vendons ni ne louons vos données.', 'Your data is reserved for the Labuzan family and its team. It is hosted in France by OVH SAS, our technical processor; visit bookings are handled by Calendly. We never sell or rent your data.')) ?></p>

  <h2><?= e(t('Cookies et traceurs', 'Cookies and trackers')) ?></h2>
  <p><?= e(t('Ce site n’utilise aucun cookie publicitaire ni outil de mesure d’audience. Si vous choisissez d’afficher le calendrier de réservation, Calendly dépose ses propres cookies. Votre confirmation d’âge est enregistrée dans votre navigateur pendant 30 jours afin de ne pas vous la redemander : elle est strictement nécessaire au fonctionnement du site. Les polices de caractères sont hébergées sur le site lui-même. Un cookie technique de session est utilisé uniquement dans l’espace d’administration.', 'This site uses no advertising cookies or audience-measurement tools. If you choose to display the booking calendar, Calendly sets its own cookies. Your age confirmation is stored in your browser for 30 days so we do not ask again: it is strictly necessary for the site to work. Fonts are hosted on the site itself. A technical session cookie is used only in the administration area.')) ?></p>

  <h2><?= e(t('Vos droits', 'Your rights')) ?></h2>
  <p><?= t('Vous disposez d’un droit d’accès, de rectification, d’effacement, de limitation, d’opposition et de portabilité de vos données. Pour les exercer, écrivez-nous à ' . $mailto . ' : nous répondons dans un délai d’un mois. Vous pouvez aussi introduire une réclamation auprès de la CNIL (<a href="https://www.cnil.fr" rel="noopener" target="_blank">www.cnil.fr</a>).', 'You have the right to access, rectify, erase, restrict, object to and port your data. To exercise them, write to ' . $mailto . ': we reply within one month. You can also lodge a complaint with the CNIL (<a href="https://www.cnil.fr" rel="noopener" target="_blank">www.cnil.fr</a>).') ?></p>

  <h2><?= e(t('Sécurité', 'Security')) ?></h2>
  <p><?= e(t('Le site est servi en HTTPS, l’administration est protégée par mot de passe et les formulaires sont protégés contre les abus.', 'The site is served over HTTPS, the administration area is password-protected and the forms are protected against abuse.')) ?></p>
</section>

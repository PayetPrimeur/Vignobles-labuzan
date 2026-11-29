<?php partial('page_head', [
    'eyebrow'   => t('Notre propriété historique', 'Our historic estate'),
    'h1'        => 'Château des Gravières',
    'lead_slot' => 'gravieres.signature',
    'sub_slot'  => 'gravieres.intro',
    'ctas'      => [[t('Découvrir nos cuvées', 'Discover our wines'), '#cuvees'], [t('Visiter la propriété', 'Visit the estate'), url('visites') . '#reserver']],
]); ?>

<section class="split">
  <div class="shell split-in">
    <div class="split-media reveal">
      <?php partial('photo', ['slot' => 'gravieres-hero', 'alt' => t('Le Château des Gravières à Portets', 'Château des Gravières in Portets'), 'label' => t('La propriété', 'The estate'), 'ratio' => '4/5', 'eager' => true]); ?>
    </div>
    <div class="split-copy">
      <?php partial('sec_head', ['eyebrow' => 'Portets', 'slot' => 'gravieres.origine_title']); ?>
      <?= cp('gravieres.origine', ['class' => 'prose reveal']) ?>
    </div>
  </div>
</section>

<section class="text-block text-alt" id="terroir">
  <div class="shell narrow">
    <?php partial('sec_head', ['eyebrow' => t('Terroir', 'Terroir'), 'slot' => 'gravieres.terroir_title']); ?>
    <?= cp('gravieres.terroir', ['class' => 'prose reveal']) ?>
  </div>
</section>

<section class="split split-rev">
  <div class="shell split-in">
    <div class="split-media reveal">
      <?php partial('photo', ['slot' => 'gravieres-chai', 'alt' => t('Le chai à barriques du Château des Gravières', 'The barrel cellar at Château des Gravières'), 'label' => t('Chai et barriques', 'Cellar and barrels'), 'ratio' => '4/5']); ?>
    </div>
    <div class="split-copy">
      <?php partial('sec_head', ['eyebrow' => t('Au chai', 'In the cellar'), 'slot' => 'gravieres.chai_title']); ?>
      <?= cp('gravieres.chai', ['class' => 'prose reveal']) ?>
    </div>
  </div>
</section>

<section class="estates" id="cuvees">
  <div class="shell">
    <?php partial('sec_head', ['eyebrow' => t('Les cuvées', 'The wines'), 'title' => t('Quatre expressions <em>d’une même propriété.</em>', 'Four expressions <em>of one estate.</em>'), 'center' => true]); ?>
    <?php $tags = c_lines('gravieres.cards'); $i = 0; ?>
    <div class="wgrid wgrid-4">
      <?php foreach (wines_of('gravieres') as $w): partial('wine_card', ['w' => $w, 'tagline' => $tags[$i++] ?? null]); endforeach ?>
    </div>
  </div>
</section>

<?php partial('cta_band', [
    'title' => t('Découvrez nos vins <em>là où ils prennent vie.</em>', 'Discover our wines <em>where they come to life.</em>'),
    'text'  => t('Visite et dégustation gratuites, privatives, en français ou en anglais.', 'Free private visit and tasting, in French or English.'),
    'ctas'  => [[t('Réserver une visite gratuite', 'Book a free visit'), url('visites') . '#reserver'], [t('Acheter nos vins', 'Buy our wines'), url('acheter')]],
]); ?>

<?php partial('faq', ['slot' => 'gravieres.faq']); ?>

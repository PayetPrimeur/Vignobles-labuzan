<section class="hero">
  <div class="shell hero-in">
    <div class="hero-copy">
      <p class="eyebrow reveal"><span>Portets · Graves · Bordeaux</span></p>
      <h1 class="reveal"><?= t('Huit générations de vignerons <em>au cœur des Graves.</em>', 'Eight generations of winegrowers <em>in the heart of the Graves.</em>') ?></h1>
      <p class="hero-lead reveal"><?= e(t('Depuis 1847, notre famille cultive la vigne et élabore ses vins à Portets, dans le vignoble bordelais. Aujourd’hui, deux générations travaillent ensemble pour perpétuer et faire évoluer ce savoir-faire familial.', 'Since 1847, our family has tended vines and made wine in Portets, in the Bordeaux vineyards. Today, two generations work side by side to carry this family know-how forward.')) ?></p>
      <div class="ctas reveal">
        <a class="btn btn-solid" href="<?= e(url('visites')) ?>#reserver"><?= e(t('Réserver une visite gratuite', 'Book a free visit')) ?></a>
        <a class="btn" href="<?= e(url('vins')) ?>"><?= e(t('Découvrir nos vins', 'Discover our wines')) ?></a>
      </div>
    </div>
    <div class="hero-media reveal">
      <?php partial('photo', ['src' => null, 'alt' => t('Le vignoble de la famille Labuzan à Portets', 'The Labuzan family vineyard in Portets'), 'label' => t('Panorama authentique du domaine', 'Authentic panorama of the estate'), 'ratio' => '4/5', 'eager' => true]); ?>
    </div>
  </div>
</section>

<section class="marks" aria-label="<?= e(t('Repères', 'Key figures')) ?>">
  <div class="shell marks-in">
    <div class="mark reveal"><b>1847</b><span><?= e(t('Une histoire familiale', 'A family story')) ?></span></div>
    <div class="mark reveal"><b>8</b><span><?= e(t('Générations de vignerons', 'Generations of winegrowers')) ?></span></div>
    <div class="mark reveal"><b>2</b><span><?= e(t('Générations réunies aujourd’hui', 'Generations working together today')) ?></span></div>
  </div>
</section>

<?php partial('todo', ['step' => 'étape 2', 'items' => [
    'Huit générations, une même passion (photo des quatre vignerons)',
    'Les deux châteaux et les six bouteilles',
    'Terroirs et savoir-faire, visites gratuites, achat à la propriété',
    'Au fil des saisons (3 photos, réseaux) et FAQ',
]]); ?>

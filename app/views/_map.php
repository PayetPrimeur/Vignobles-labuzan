<div class="map<?= !empty($class) ? ' ' . e($class) : '' ?>" data-map="<?= e(maps_embed_url()) ?>">
  <div class="map-ph">
    <svg class="map-pin" viewBox="0 0 32 44" aria-hidden="true"><path d="M16 1C7.7 1 1 7.6 1 15.8 1 27 16 43 16 43s15-16 15-27.2C31 7.6 24.3 1 16 1z" fill="currentColor"/><circle cx="16" cy="15.5" r="5.5" fill="#F7F4ED"/></svg>
    <p class="map-addr"><strong><?= e(site('name')) ?></strong><br><?= e(site('street')) ?>, <?= e(site('zip') . ' ' . site('city')) ?></p>
    <button type="button" class="btn btn-solid" data-map-load><?= e(t('Afficher la carte', 'Show the map')) ?></button>
    <p class="map-note"><?= e(t('Carte fournie par Google Maps : en l’affichant, vous acceptez les cookies de Google.', 'Map provided by Google Maps: displaying it means accepting Google’s cookies.')) ?></p>
  </div>
</div>

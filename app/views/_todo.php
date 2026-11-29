<?php /** @var string $step @var array $items */ if (is_production()) return; ?>
<aside class="shell todo-box" aria-label="Préproduction">
  <p><strong>Préproduction · <?= e($step) ?></strong></p>
  <ul><?php foreach ($items as $it): ?><li><?= e($it) ?></li><?php endforeach ?></ul>
</aside>

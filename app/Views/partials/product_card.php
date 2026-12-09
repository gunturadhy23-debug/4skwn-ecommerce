<?php
/**
 * @var array<string, mixed> $product
 * @var string $colClass
 */
$colClass   = $colClass ?? 'col-6 col-md-4 col-lg-3';
$productUrl = site_url('product/' . rawurlencode($product['id']));
?>
<div class="<?= esc($colClass) ?>">
  <article class="product-card h-100">
    <div class="product-card-media">
      <a href="<?= $productUrl ?>" class="d-flex align-items-center justify-content-center w-100 h-100" data-card-link data-base-href="<?= esc($productUrl) ?>">
        <img src="<?= base_url($product['image']) ?>" alt="<?= esc($product['name']) ?> — 4SKWN" loading="lazy" data-card-img>
      </a>
      <button type="button" class="product-card-quickadd" data-quick-add="<?= esc($product['id']) ?>">
        + Quick Add
      </button>
    </div>
    <a href="<?= $productUrl ?>" class="product-card-title" data-card-link data-base-href="<?= esc($productUrl) ?>"><?= esc($product['name']) ?></a>
    <div class="product-card-price"><?= format_idr($product['price']) ?></div>
    <div class="swatch-row" aria-label="Pilihan warna">
      <?php foreach (($product['colors'] ?? []) as $idx => $c): ?>
        <button
          type="button"
          class="swatch-dot <?= $idx === 0 ? 'active' : '' ?>"
          style="background-color:<?= esc($c['hex']) ?>;"
          title="<?= esc($c['name']) ?>"
          aria-label="Warna <?= esc($c['name']) ?>"
          data-swatch-color="<?= esc($c['name']) ?>"
          <?= ! empty($c['image']) ? 'data-swatch-img="' . esc(base_url($c['image'])) . '"' : '' ?>></button>
      <?php endforeach; ?>
    </div>
  </article>
</div>

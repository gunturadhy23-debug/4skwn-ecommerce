<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$initialGallery = $selectedColor['gallery']
    ?? (! empty($selectedColor['image']) ? [['label' => 'Depan', 'src' => $selectedColor['image']]] : $product['gallery']);
$initialImage = $initialGallery[0]['src'] ?? $product['image'];
$defaultSize  = $product['sizes'][0] ?? 'L';
?>
<section class="py-3 border-bottom">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 small text-uppercase" style="letter-spacing:0.08em; font-family:var(--font-display); font-size:0.7rem;">
        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-secondary">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('shop') ?>" class="text-secondary">Shop</a></li>
        <li class="breadcrumb-item active text-dark" id="pdp-breadcrumb-name" aria-current="page"><?= esc($product['name']) ?></li>
      </ol>
    </nav>
  </div>
</section>

<section class="section-py">
  <div class="container">
    <div class="row g-5">
      <!-- Gallery -->
      <div class="col-lg-7">
        <div class="pdp-main-media mb-3">
          <img id="pdp-main-image" src="<?= base_url($initialImage) ?>" alt="<?= esc($product['name']) ?> (<?= esc($selectedColor['name']) ?>) — 4SKWN">
        </div>
        <div class="d-flex flex-wrap gap-3 mt-3 <?= count($initialGallery) > 1 ? '' : 'd-none' ?>" id="pdp-thumbnails">
          <?php if (count($initialGallery) > 1): ?>
            <?php foreach ($initialGallery as $idx => $g): ?>
              <button
                type="button"
                class="pdp-thumb-btn <?= $idx === 0 ? 'active' : '' ?>"
                data-thumb-src="<?= esc(base_url($g['src'])) ?>"
                data-thumb-label="<?= esc($g['label']) ?>"
                aria-label="<?= esc($g['label']) ?>">
                <img src="<?= base_url($g['src']) ?>" alt="<?= esc($product['name']) ?> <?= esc($selectedColor['name']) ?> <?= esc($g['label']) ?>">
                <span class="pdp-thumb-label"><?= esc($g['label']) ?></span>
              </button>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- Info & Selectors -->
      <div class="col-lg-5">
        <div class="hero-eyebrow mb-2" id="pdp-category"><?= esc($product['categoryLabel']) ?></div>
        <h1 class="showcase-title mb-2" id="pdp-title"><?= esc($product['name']) ?></h1>
        <div class="fs-5 fw-semibold font-display mb-4" id="pdp-price"><?= format_idr($product['price']) ?></div>
        <p class="text-secondary small mb-4" id="pdp-description"><?= esc($product['description']) ?></p>

        <form action="<?= site_url('cart/add') ?>" method="post" id="pdp-cart-form">
          <?= csrf_field() ?>
          <input type="hidden" name="product_id" value="<?= esc($product['id']) ?>">
          <input type="hidden" name="color" id="pdp-color-input" value="<?= esc($selectedColor['name']) ?>">
          <input type="hidden" name="size" id="pdp-size-input" value="<?= esc($defaultSize) ?>">

          <!-- Color Selector -->
          <div class="mb-4">
            <div class="form-label d-flex justify-content-between">
              <span>Warna</span>
              <span class="text-muted" id="pdp-selected-color-label"><?= esc($selectedColor['name']) ?></span>
            </div>
            <div class="d-flex gap-3 pt-1" id="pdp-color-options">
              <?php foreach ($product['colors'] as $c): ?>
                <button
                  type="button"
                  class="color-option-btn <?= $c['name'] === $selectedColor['name'] ? 'active' : '' ?>"
                  style="background-color:<?= esc($c['hex']) ?>;"
                  data-color-name="<?= esc($c['name']) ?>"
                  aria-label="Pilih warna <?= esc($c['name']) ?>"
                  title="<?= esc($c['name']) ?>"></button>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Size Selector -->
          <div class="mb-4" id="size-guide">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="form-label mb-0">Ukuran</span>
              <button type="button" class="btn-4skwn-link py-0" data-bs-toggle="modal" data-bs-target="#sizeGuideModal">
                Size Guide
              </button>
            </div>
            <div class="d-flex flex-wrap gap-2" id="pdp-size-options">
              <?php foreach ($product['sizes'] as $idx => $s): ?>
                <button type="button" class="size-btn <?= $idx === 0 ? 'active' : '' ?>" data-size="<?= esc($s) ?>"><?= esc($s) ?></button>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Quantity & Actions -->
          <div class="mb-4">
            <div class="form-label">Jumlah</div>
            <div class="d-flex flex-wrap gap-3 align-items-stretch">
              <div class="qty-control">
                <button type="button" id="pdp-qty-minus" aria-label="Kurangi jumlah">−</button>
                <input type="number" name="qty" id="pdp-qty-input" value="1" min="1" max="20" aria-label="Jumlah produk">
                <button type="button" id="pdp-qty-plus" aria-label="Tambah jumlah">+</button>
              </div>
              <button type="submit" id="pdp-add-to-cart" class="btn-4skwn-primary flex-grow-1">ADD TO BAG</button>
            </div>
            <button type="submit" name="buy_now" value="1" id="pdp-buy-now" class="btn-4skwn-outline w-100 mt-2">BUY NOW (PROTOTYPE CHECKOUT)</button>
          </div>
        </form>

        <!-- Key Features -->
        <div class="border-top pt-4 mb-4">
          <div class="row g-3" id="pdp-features">
            <?php foreach ($product['features'] as $f): ?>
              <div class="col-4">
                <div class="d-flex flex-column align-items-start gap-2">
                  <span class="text-dark"><?= feature_icon_svg($f['icon']) ?></span>
                  <span class="showcase-feature-label"><?= $f['label'] ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Specs Accordion -->
        <div class="accordion accordion-4skwn" id="pdpSpecsAccordion">
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#specMaterial" aria-expanded="true">
                Material &amp; Fit
              </button>
            </h2>
            <div id="specMaterial" class="accordion-collapse collapse show" data-bs-parent="#pdpSpecsAccordion">
              <div class="accordion-body">
                <div><strong>Material:</strong> <?= esc($product['specs']['material']) ?></div>
                <div class="mt-1"><strong>Potongan:</strong> <?= esc($product['specs']['fit']) ?></div>
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#specCare">
                Perawatan &amp; Pengiriman
              </button>
            </h2>
            <div id="specCare" class="accordion-collapse collapse" data-bs-parent="#pdpSpecsAccordion">
              <div class="accordion-body">
                <div><strong>Perawatan:</strong> <?= esc($product['specs']['care']) ?></div>
                <div class="mt-1"><strong>Pengiriman:</strong> Gratis ongkir untuk pembelian di atas Rp 750.000 (simulasi prototype).</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Related Products -->
<section class="section-py border-top">
  <div class="container">
    <div class="section-header-bar">
      <h2 class="section-heading-sm">YOU MAY ALSO LIKE</h2>
      <a href="<?= site_url('shop') ?>" class="section-view-all">VIEW ALL</a>
    </div>
    <div class="row g-4" id="pdp-related-grid">
      <?php foreach ($relatedProducts as $rel): ?>
        <?= view('partials/product_card', ['product' => $rel, 'colClass' => 'col-6 col-md-4 col-lg-3']) ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Size Guide Modal -->
<div class="modal fade" id="sizeGuideModal" tabindex="-1" aria-labelledby="sizeGuideModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <div class="modal-header border-0">
        <h3 class="modal-title section-heading-sm" id="sizeGuideModalLabel">4SKWN SIZE GUIDE (CM)</h3>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
          <table class="table table-sm small mb-0">
            <thead>
              <tr class="text-uppercase" style="font-family:var(--font-display); font-size:0.7rem;">
                <th>Size</th>
                <th>Chest / Waist</th>
                <th>Length</th>
                <th>Shoulder</th>
              </tr>
            </thead>
            <tbody>
              <tr><td>S</td><td>56 cm</td><td>68 cm</td><td>50 cm</td></tr>
              <tr><td>M</td><td>59 cm</td><td>71 cm</td><td>52 cm</td></tr>
              <tr><td>L</td><td>62 cm</td><td>74 cm</td><td>54 cm</td></tr>
              <tr><td>XL</td><td>65 cm</td><td>77 cm</td><td>56 cm</td></tr>
            </tbody>
          </table>
        </div>
        <p class="small text-secondary mt-3 mb-0">Potongan 4SKWN menggunakan siluet boxy relaxed streetwear. Pilih ukuran normal Anda untuk tampilan oversized standar.</p>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php
$colorsPayload = [];
foreach ($product['colors'] as $c) {
    $rawGallery = $c['gallery'] ?? (! empty($c['image']) ? [['label' => 'Depan', 'src' => $c['image']]] : $product['gallery']);
    $gal        = array_map(static function (array $g): array {
        return ['label' => $g['label'], 'src' => base_url($g['src'])];
    }, $rawGallery);

    $colorsPayload[$c['name']] = [
        'name'    => $c['name'],
        'gallery' => $gal,
    ];
}
?>
<script>
  window.SKWN_PDP_DATA = {
    productName: <?= json_encode($product['name'], JSON_UNESCAPED_UNICODE) ?>,
    colors: <?= json_encode($colorsPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
  };
</script>
<script src="<?= base_url('assets/js/product.js?v=5') ?>"></script>
<?= $this->endSection() ?>

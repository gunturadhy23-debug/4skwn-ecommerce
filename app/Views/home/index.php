<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$firstSlide    = $heroSlides[0];
$firstShowcase = $showcaseProducts[0];
?>
<!-- 1. Hero Section -->
<section class="hero-section">
  <div class="container position-relative">
    <span class="hero-vertical-label d-none d-lg-inline-flex">4SKWN COLLECTION</span>
    <div class="row align-items-center g-4">
      <div class="col-lg-5 order-2 order-lg-1">
        <div class="hero-eyebrow" id="hero-eyebrow"><?= esc($firstSlide['eyebrow']) ?></div>
        <h1 class="hero-title" id="hero-title"><?= $firstSlide['title'] ?></h1>
        <p class="hero-desc" id="hero-desc"><?= esc($firstSlide['description']) ?></p>
        <div class="d-flex flex-wrap align-items-center gap-4">
          <a href="<?= esc($firstSlide['ctaPrimaryHref']) ?>" id="hero-cta-primary" class="btn-4skwn-primary"><?= esc($firstSlide['ctaPrimaryText']) ?></a>
          <a href="<?= esc($firstSlide['ctaSecondaryHref']) ?>" id="hero-cta-secondary" class="btn-4skwn-link">
            <span><?= esc($firstSlide['ctaSecondaryText']) ?></span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
              <path d="M5 12h14M13 6l6 6-6 6" />
            </svg>
          </a>
        </div>
      </div>

      <div class="col-lg-7 order-1 order-lg-2">
        <?php $isFirstVideo = ($firstSlide['mediaType'] ?? 'image') === 'video'; ?>
        <div class="hero-media-frame">
          <video
            id="hero-video"
            class="<?= $isFirstVideo ? '' : 'd-none' ?>"
            src="<?= $isFirstVideo ? base_url($firstSlide['video']) : '' ?>"
            poster="<?= base_url($firstSlide['poster'] ?? $firstSlide['image']) ?>"
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
            aria-label="<?= esc($firstSlide['imageAlt']) ?>">
          </video>
          <img
            id="hero-image"
            class="<?= $isFirstVideo ? 'd-none' : '' ?>"
            src="<?= base_url($firstSlide['image']) ?>"
            alt="<?= esc($firstSlide['imageAlt']) ?>">
        </div>
        <div class="hero-slider-controls">
          <div class="slide-counter" aria-label="Posisi slide hero">
            <span id="hero-counter-current">01</span>
            <span class="counter-line"></span>
            <span id="hero-counter-total"><?= str_pad((string) count($heroSlides), 2, '0', STR_PAD_LEFT) ?></span>
          </div>
          <div class="slider-square-group">
            <button type="button" class="slider-square-btn" id="hero-prev" aria-label="Slide sebelumnya">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M19 12H5M11 6l-6 6 6 6" />
              </svg>
            </button>
            <button type="button" class="slider-square-btn" id="hero-next" aria-label="Slide berikutnya">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M5 12h14M13 6l6 6-6 6" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 2. Featured Products -->
<section class="section-py">
  <div class="container">
    <div class="section-header-bar">
      <h2 class="section-heading-sm">FEATURED PRODUCTS</h2>
      <a href="<?= site_url('shop') ?>" class="section-view-all">VIEW ALL</a>
    </div>
    <div class="row g-4" id="featured-products-grid">
      <?php foreach ($featuredProducts as $product): ?>
        <?= view('partials/product_card', ['product' => $product, 'colClass' => 'col-6 col-md-6 col-lg-3']) ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 3. Product Showcase -->
<section class="showcase-section" id="showcase">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-4">
        <div class="hero-eyebrow mb-3">PRODUCT SHOWCASE</div>
        <h2 class="showcase-title" id="showcase-title"><?= esc($firstShowcase['name']) ?></h2>
        <div class="showcase-price" id="showcase-price"><?= format_idr($firstShowcase['price']) ?></div>
        <p class="showcase-desc" id="showcase-desc"><?= esc($firstShowcase['description']) ?></p>
        <div class="mb-4">
          <a href="<?= site_url('product/' . rawurlencode($firstShowcase['id'])) ?>" id="showcase-cta" class="btn-4skwn-primary">VIEW PRODUCT</a>
        </div>
        <div class="d-flex align-items-center gap-3 pt-2">
          <button type="button" class="showcase-arrow-btn" id="showcase-prev" aria-label="Produk showcase sebelumnya">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
              <path d="M19 12H5M11 6l-6 6 6 6" />
            </svg>
          </button>
          <div class="slide-counter">
            <span id="showcase-current">01</span>
            <span class="counter-line"></span>
            <span id="showcase-total"><?= str_pad((string) count($showcaseProducts), 2, '0', STR_PAD_LEFT) ?></span>
          </div>
          <button type="button" class="showcase-arrow-btn" id="showcase-next" aria-label="Produk showcase berikutnya">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
              <path d="M5 12h14M13 6l6 6-6 6" />
            </svg>
          </button>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="showcase-image-wrap">
          <img id="showcase-image" src="<?= base_url($firstShowcase['image']) ?>" alt="<?= esc($firstShowcase['name']) ?> — 4SKWN">
        </div>
      </div>

      <div class="col-lg-3">
        <div id="showcase-features" class="d-flex flex-column gap-2">
          <?php foreach ($firstShowcase['features'] as $f): ?>
            <div class="showcase-feature-item">
              <span class="showcase-feature-icon"><?= feature_icon_svg($f['icon']) ?></span>
              <span class="showcase-feature-label"><?= $f['label'] ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 4. Brand Editorial / Lookbook -->
<section class="section-py">
  <div class="container">
    <div class="section-header-bar">
      <h2 class="section-heading-sm">LOOKBOOK</h2>
      <a href="<?= site_url('lookbook') ?>" class="section-view-all">VIEW ALL</a>
    </div>
    <div class="row g-3" id="home-lookbook-grid">
      <?php foreach ($lookbooks as $look): ?>
        <div class="col-6 col-lg-3">
          <a href="<?= site_url('lookbook#' . rawurlencode($look['id'])) ?>" class="lookbook-card">
            <img src="<?= base_url($look['image']) ?>" alt="<?= esc($look['title']) ?>" loading="lazy">
            <div class="lookbook-caption">
              <div class="small fw-semibold text-uppercase" style="letter-spacing:0.12em;"><?= esc($look['title']) ?></div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5. Promotional Banner -->
<section class="promo-banner">
  <div class="container">
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-4">
      <div class="d-flex align-items-center gap-4">
        <div class="flex-shrink-0 text-white" aria-hidden="true">
          <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
            <circle cx="12" cy="12" r="9" />
            <path d="M3.6 9h16.8M3.6 15h16.8" />
            <ellipse cx="12" cy="12" rx="4.2" ry="9" />
          </svg>
        </div>
        <div>
          <h2 class="promo-banner-title">FREE SHIPPING ACROSS INDONESIA</h2>
          <p class="promo-banner-sub">Gratis ongkos kirim untuk seluruh pesanan di atas Rp 750.000</p>
        </div>
      </div>
      <a href="<?= site_url('shop') ?>" class="btn-4skwn-link text-white flex-shrink-0">
        <span>SHOP NOW</span>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
          <path d="M5 12h14M13 6l6 6-6 6" />
        </svg>
      </a>
    </div>
  </div>
</section>

<!-- 6. New Arrivals (5-Column Desktop Grid) -->
<section class="section-py">
  <div class="container">
    <div class="section-header-bar">
      <h2 class="section-heading-sm">NEW ARRIVALS</h2>
      <a href="<?= site_url('shop') ?>" class="section-view-all">VIEW ALL</a>
    </div>
    <div class="row g-4" id="new-arrivals-grid">
      <?php foreach ($newArrivals as $product): ?>
        <?= view('partials/product_card', ['product' => $product, 'colClass' => 'col-6 col-md-4 col-lg-5th']) ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php
$slidesPayload = array_map(static function (array $s): array {
    $s['image'] = base_url($s['image']);
    if (! empty($s['video'])) {
        $s['video'] = base_url($s['video']);
    }
    if (! empty($s['poster'])) {
        $s['poster'] = base_url($s['poster']);
    }

    return $s;
}, $heroSlides);

$showcasePayload = array_map(static function (array $p): array {
    return [
        'id'          => $p['id'],
        'name'        => $p['name'],
        'priceFormatted' => format_idr($p['price']),
        'description' => $p['description'],
        'url'         => site_url('product/' . rawurlencode($p['id'])),
        'image'       => base_url($p['image']),
        'features'    => array_map(static function (array $f): array {
            return [
                'svg'   => feature_icon_svg($f['icon']),
                'label' => $f['label'],
            ];
        }, $p['features']),
    ];
}, $showcaseProducts);
?>
<script>
  window.SKWN_HOME_DATA = <?= json_encode([
      'heroSlides'       => $slidesPayload,
      'showcaseProducts' => $showcasePayload,
  ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="<?= base_url('assets/js/home.js?v=6') ?>"></script>
<?= $this->endSection() ?>

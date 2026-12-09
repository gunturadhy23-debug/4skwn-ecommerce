<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="page-header-band">
  <div class="container">
    <div class="hero-eyebrow mb-2">UI/UX FOUNDATION</div>
    <h1 class="page-title-xl mb-0">4SKWN DESIGN SYSTEM</h1>
  </div>
</section>

<section class="section-py">
  <div class="container">
    <!-- 1. Brand Logo -->
    <div class="mb-5 pb-5 border-bottom">
      <h2 class="section-heading-sm mb-4">01. BRAND IDENTITY &amp; LOGO</h2>
      <div class="row g-4">
        <div class="col-md-6">
          <div class="border p-5 d-flex align-items-center justify-content-center bg-white">
            <div class="brand-lockup">
              <img src="<?= base_url('assets/img/logo-4skwn-dark.png') ?>" alt="4SKWN Dark Logo" style="height:48px;">
              <span class="brand-wordmark fs-3">4SKWN</span>
            </div>
          </div>
          <div class="small text-secondary mt-2">Primary Lockup — Light Background</div>
        </div>
        <div class="col-md-6">
          <div class="p-5 d-flex align-items-center justify-content-center bg-black text-white">
            <div class="brand-lockup">
              <img src="<?= base_url('assets/img/logo-4skwn-light.png') ?>" alt="4SKWN Light Logo" style="height:48px;">
              <span class="brand-wordmark fs-3 text-white">4SKWN</span>
            </div>
          </div>
          <div class="small text-secondary mt-2">Inverted Lockup — Dark Background</div>
        </div>
      </div>
    </div>

    <!-- 2. Color Palette -->
    <div class="mb-5 pb-5 border-bottom">
      <h2 class="section-heading-sm mb-4">02. MONOCHROME COLOR PALETTE</h2>
      <div class="row g-3">
        <div class="col-6 col-md-2">
          <div class="border p-3">
            <div style="height:72px; background:#000000;"></div>
            <div class="fw-semibold small mt-2 font-display">Pure Black</div>
            <div class="small text-secondary">#000000</div>
          </div>
        </div>
        <div class="col-6 col-md-2">
          <div class="border p-3">
            <div style="height:72px; background:#0A0A0A;"></div>
            <div class="fw-semibold small mt-2 font-display">Obsidian</div>
            <div class="small text-secondary">#0A0A0A</div>
          </div>
        </div>
        <div class="col-6 col-md-2">
          <div class="border p-3">
            <div style="height:72px; background:#6E6E6E;"></div>
            <div class="fw-semibold small mt-2 font-display">Muted Gray</div>
            <div class="small text-secondary">#6E6E6E</div>
          </div>
        </div>
        <div class="col-6 col-md-2">
          <div class="border p-3">
            <div style="height:72px; background:#E5E5E5;"></div>
            <div class="fw-semibold small mt-2 font-display">Hairline</div>
            <div class="small text-secondary">#E5E5E5</div>
          </div>
        </div>
        <div class="col-6 col-md-2">
          <div class="border p-3">
            <div style="height:72px; background:#F5F5F5;"></div>
            <div class="fw-semibold small mt-2 font-display">Surface Gray</div>
            <div class="small text-secondary">#F5F5F5</div>
          </div>
        </div>
        <div class="col-6 col-md-2">
          <div class="border p-3">
            <div style="height:72px; background:#FFFFFF; border:1px solid #eee;"></div>
            <div class="fw-semibold small mt-2 font-display">Pure White</div>
            <div class="small text-secondary">#FFFFFF</div>
          </div>
        </div>
      </div>
    </div>

    <!-- 3. Typography -->
    <div class="mb-5 pb-5 border-bottom">
      <h2 class="section-heading-sm mb-4">03. TYPOGRAPHY SYSTEM</h2>
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="hero-eyebrow mb-2">DISPLAY — SPACE GROTESK (BOLD / UPPERCASE)</div>
          <div class="hero-title" style="font-size:2.75rem;">DESIGNED FOR THE UNDEFINED.</div>
        </div>
        <div class="col-lg-6">
          <div class="hero-eyebrow mb-2">BODY &amp; UI — INTER (400 / 500 / 600)</div>
          <p class="text-secondary">
            Tipografi fungsional dengan kontras tinggi. Judul menggunakan huruf kapital tegas dengan tracking rapat, sedangkan label navigasi dan tombol menggunakan tracking lebar (0.12em–0.16em) untuk kesan editorial modern.
          </p>
        </div>
      </div>
    </div>

    <!-- 4. Reusable UI Components -->
    <div>
      <h2 class="section-heading-sm mb-4">04. REUSABLE UI COMPONENTS</h2>
      <div class="row g-5">
        <div class="col-lg-6">
          <div class="form-label mb-3">Buttons &amp; Filter Pills</div>
          <div class="d-flex flex-wrap gap-3 mb-4">
            <button type="button" class="btn-4skwn-primary">PRIMARY BUTTON</button>
            <button type="button" class="btn-4skwn-outline">SECONDARY BUTTON</button>
            <button type="button" class="btn-4skwn-link">LINK ACTION &rarr;</button>
          </div>
          <div class="d-flex flex-wrap gap-2 mb-4">
            <button type="button" class="filter-pill-btn active">All</button>
            <button type="button" class="filter-pill-btn">Outerwear</button>
            <button type="button" class="filter-pill-btn">Accessories</button>
          </div>

          <div class="form-label mb-2">Size, Color &amp; Quantity Selectors</div>
          <div class="d-flex flex-wrap align-items-center gap-4">
            <div class="d-flex gap-2">
              <button type="button" class="size-btn">S</button>
              <button type="button" class="size-btn active">M</button>
              <button type="button" class="size-btn">L</button>
            </div>
            <div class="d-flex gap-2">
              <button type="button" class="color-option-btn active" style="background:#0A0A0A;" aria-label="Black"></button>
              <button type="button" class="color-option-btn" style="background:#9CA3AF;" aria-label="Gray"></button>
            </div>
            <div class="qty-control">
              <button type="button">−</button>
              <input type="text" value="1" readonly aria-label="Quantity">
              <button type="button">+</button>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="form-label mb-3">Product Card Sample</div>
          <div class="row" id="ds-product-sample">
            <?= view('partials/product_card', ['product' => $sampleProduct, 'colClass' => 'col-8 col-sm-6']) ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

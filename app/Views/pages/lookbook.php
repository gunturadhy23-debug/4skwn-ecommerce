<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="page-header-band">
  <div class="container">
    <div class="row align-items-end g-4">
      <div class="col-lg-7">
        <div class="hero-eyebrow mb-2">EDITORIAL ARCHIVE / 2026</div>
        <h1 class="page-title-xl mb-0">4SKWN<br>LOOKBOOK.</h1>
      </div>
      <div class="col-lg-5">
        <p class="small text-secondary mb-0">
          Eksplorasi siluet boxy, material teknis tahan cuaca, dan komposisi warna hitam, putih, serta abu-abu untuk
          lanskap urban modern.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="section-py">
  <div class="container" id="lookbook-editorial-list">
    <?php foreach ($lookbooks as $index => $look): ?>
      <?php $isEven = $index % 2 === 1; ?>
      <article id="<?= esc($look['id']) ?>"
        class="row align-items-center g-5 <?= $index < count($lookbooks) - 1 ? 'mb-5 pb-5 border-bottom' : '' ?>">
        <div class="col-lg-6 <?= $isEven ? 'order-lg-2' : '' ?>">
          <div class="lookbook-card">
            <img src="<?= base_url($look['image']) ?>" alt="<?= esc($look['title']) ?>" loading="lazy">
          </div>
        </div>
        <div class="col-lg-6 <?= $isEven ? 'order-lg-1' : '' ?>">
          <div class="hero-eyebrow mb-2"><?= esc($look['season']) ?></div>
          <h2 class="showcase-title mb-3"><?= esc($look['title']) ?></h2>
          <p class="text-secondary mb-4"><?= esc($look['caption']) ?></p>
          <div class="form-label mb-3">Shop The Look</div>
          <div class="d-flex flex-column gap-2">
            <?php foreach ($look['products'] as $p): ?>
              <a href="<?= site_url('product/' . rawurlencode($p['id'])) ?>"
                class="d-flex align-items-center justify-content-between border p-3 text-decoration-none hover-bg-light">
                <div class="d-flex align-items-center gap-3">
                  <img src="<?= base_url($p['image']) ?>" alt="<?= esc($p['name']) ?>"
                    style="width:46px; height:52px; object-fit:contain; background:#f5f5f5; padding:4px;">
                  <div>
                    <div class="product-card-title mb-0"><?= esc($p['name']) ?></div>
                    <div class="small text-secondary"><?= format_idr($p['price']) ?></div>
                  </div>
                </div>
                <span class="small font-display fw-semibold text-uppercase" style="letter-spacing:0.1em;">View &rarr;</span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?= $this->endSection() ?>
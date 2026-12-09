<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="page-header-band">
  <div class="container">
    <div class="hero-eyebrow mb-2">BRAND MANIFESTO</div>
    <h1 class="page-title-xl mb-0">ABOUT 4SKWN.</h1>
  </div>
</section>

<section class="section-py">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <h2 class="showcase-title mb-4">MINIMAL FORM.<br>MAXIMUM PRESENCE.</h2>
        <p class="text-secondary mb-3">
          <strong>4SKWN</strong> lahir sebagai label streetwear modern untuk generasi muda yang bergerak cepat di ruang urban. Kami menyingkirkan ornamen berlebihan dan memusatkan perhatian pada proporsi siluet, ketahanan material, serta palet monokrom yang tegas.
        </p>
        <p class="text-secondary mb-4">
          Setiap rilis 4SKWN dirancang dengan pendekatan modular: outerwear tahan cuaca, kaus katun heavyweight, hingga celana kargo multi-saku yang mudah dipadupadankan dalam berbagai aktivitas harian.
        </p>
        <a href="<?= site_url('shop') ?>" class="btn-4skwn-primary">EXPLORE COLLECTION</a>
      </div>
      <div class="col-lg-6">
        <div class="lookbook-card" style="aspect-ratio: 4 / 4.2;">
          <img src="<?= base_url('assets/img/lookbook/lookbook-3.webp') ?>" alt="Editorial 4SKWN">
        </div>
      </div>
    </div>
  </div>
</section>

<section class="showcase-section">
  <div class="container">
    <div class="section-header-bar">
      <h2 class="section-heading-sm">OUR DESIGN PILLARS</h2>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="bg-white p-4 h-100 border">
          <div class="hero-eyebrow mb-2">01 / MONOCHROME</div>
          <h3 class="h5 font-display fw-bold text-uppercase mb-2">Estetika Tanpa Distraksi</h3>
          <p class="small text-secondary mb-0">Dominasi hitam, putih, dan spektrum abu-abu membuat setiap potongan relevan lintas musim tanpa terikat tren sesaat.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="bg-white p-4 h-100 border">
          <div class="hero-eyebrow mb-2">02 / UTILITY</div>
          <h3 class="h5 font-display fw-bold text-uppercase mb-2">Fungsi Urban Harian</h3>
          <p class="small text-secondary mb-0">Konstruksi multi-saku, bahan ripstop tahan cipratan air, serta jahitan bertulang untuk kenyamanan mobilitas tinggi.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="bg-white p-4 h-100 border">
          <div class="hero-eyebrow mb-2">03 / SILHOUETTE</div>
          <h3 class="h5 font-display fw-bold text-uppercase mb-2">Proporsi Modern</h3>
          <p class="small text-secondary mb-0">Potongan boxy drop-shoulder dan wide-straight yang dirancang untuk memberi ruang gerak sekaligus karakter visual kuat.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

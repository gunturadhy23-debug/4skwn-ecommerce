<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="section-py text-center">
  <div class="container py-5">
    <div class="hero-eyebrow mb-2">ERROR 404</div>
    <h1 class="page-title-xl mb-3">HALAMAN TIDAK DITEMUKAN</h1>
    <p class="small text-secondary mx-auto mb-4" style="max-width:420px;">
      Halaman yang Anda cari tidak tersedia atau telah dipindahkan. Kembali ke beranda atau jelajahi katalog koleksi 4SKWN.
    </p>
    <div class="d-flex justify-content-center gap-3">
      <a href="<?= site_url('/') ?>" class="btn-4skwn-primary">KEMBALI KE HOME</a>
      <a href="<?= site_url('shop') ?>" class="btn-4skwn-outline">BUKA SHOP</a>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

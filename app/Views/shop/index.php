<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$categories = [
    'all'         => 'All',
    'outerwear'   => 'Outerwear',
    'tops'        => 'Tops',
    'bottoms'     => 'Bottoms',
    'accessories' => 'Accessories',
];
?>
<section class="page-header-band">
  <div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end gap-3">
      <div>
        <div class="hero-eyebrow mb-2">COLLECTION 2026</div>
        <h1 class="page-title-xl mb-0">SHOP ALL</h1>
      </div>
      <p class="small text-secondary mb-0" id="shop-result-count">Menampilkan <?= count($products) ?> produk</p>
    </div>
  </div>
</section>

<section class="py-4 border-bottom">
  <div class="container">
    <form action="<?= site_url('shop') ?>" method="get" id="shop-filter-form" class="row g-3 align-items-center justify-content-between">
      <input type="hidden" name="category" value="<?= esc($activeCategory) ?>">
      <div class="col-lg-6">
        <div class="d-flex flex-wrap gap-2" id="shop-category-filters" role="group" aria-label="Filter kategori">
          <?php foreach ($categories as $key => $label): ?>
            <?php
            $pillParams = ['category' => $key];
            if ($searchQuery !== '') {
                $pillParams['q'] = $searchQuery;
            }
            if ($sortBy !== 'featured') {
                $pillParams['sort'] = $sortBy;
            }
            $pillUrl = site_url('shop') . '?' . http_build_query($pillParams);
            ?>
            <a href="<?= esc($pillUrl) ?>" class="filter-pill-btn <?= $activeCategory === $key ? 'active' : '' ?>">
              <?= esc($label) ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="row g-2 justify-content-lg-end">
          <div class="col-sm-7 col-lg-6">
            <div class="input-group">
              <input type="search" name="q" id="shop-search-input" class="form-control" value="<?= esc($searchQuery) ?>" placeholder="Cari nama produk..." aria-label="Filter pencarian produk">
              <button type="submit" class="btn-4skwn-primary px-3 py-2">Cari</button>
            </div>
          </div>
          <div class="col-sm-5 col-lg-5">
            <select name="sort" id="shop-sort-select" class="form-select" aria-label="Urutkan produk" onchange="this.form.submit()">
              <option value="featured" <?= $sortBy === 'featured' ? 'selected' : '' ?>>Urutkan: Featured</option>
              <option value="price-asc" <?= $sortBy === 'price-asc' ? 'selected' : '' ?>>Harga: Terendah</option>
              <option value="price-desc" <?= $sortBy === 'price-desc' ? 'selected' : '' ?>>Harga: Tertinggi</option>
              <option value="name-asc" <?= $sortBy === 'name-asc' ? 'selected' : '' ?>>Nama: A - Z</option>
            </select>
          </div>
        </div>
      </div>
    </form>
  </div>
</section>

<section class="section-py">
  <div class="container">
    <?php if ($products === []): ?>
      <div id="shop-empty-state" class="text-center py-5">
        <p class="text-secondary mb-3">Tidak ada produk yang sesuai dengan filter atau pencarian Anda.</p>
        <a href="<?= site_url('shop') ?>" class="btn-4skwn-outline">Reset Filter</a>
      </div>
    <?php else: ?>
      <div class="row g-4" id="shop-products-grid">
        <?php foreach ($products as $product): ?>
          <?= view('partials/product_card', ['product' => $product, 'colClass' => 'col-6 col-md-4 col-lg-3']) ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?= $this->endSection() ?>

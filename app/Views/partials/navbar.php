<?php
$navItems = [
    ['key' => 'home', 'label' => 'Home', 'href' => site_url('/')],
    ['key' => 'shop', 'label' => 'Shop', 'href' => site_url('shop')],
    ['key' => 'lookbook', 'label' => 'Lookbook', 'href' => site_url('lookbook')],
    ['key' => 'about', 'label' => 'About', 'href' => site_url('about')],
    ['key' => 'contact', 'label' => 'Contact', 'href' => site_url('contact')],
];
$badgeClass = ($cartCount ?? 0) > 0 ? '' : 'd-none';
?>
<header class="sticky-top">
  <nav class="navbar navbar-expand-lg navbar-4skwn" aria-label="Navigasi utama">
    <div class="container">
      <a class="navbar-brand brand-lockup me-0" href="<?= site_url('/') ?>" aria-label="4SKWN Home">
        <img src="<?= base_url('assets/img/logo-4skwn-dark.png') ?>" alt="Logo 4SKWN" width="34" height="34">
        <span class="brand-wordmark">4SKWN</span>
      </a>

      <div class="d-flex align-items-center gap-2 d-lg-none">
        <button type="button" class="nav-icon-btn" data-open-search aria-label="Cari produk">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        </button>
        <a href="<?= site_url('cart') ?>" class="nav-icon-btn" aria-label="Keranjang belanja">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 7h12l1 13H5L6 7z"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/></svg>
          <span class="cart-badge-count <?= $badgeClass ?>" data-cart-count><?= (int) ($cartCount ?? 0) ?></span>
        </a>
        <button class="navbar-toggler border-0 p-1 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain4SKWN" aria-controls="navbarMain4SKWN" aria-expanded="false" aria-label="Toggle navigation">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
        </button>
      </div>

      <div class="collapse navbar-collapse justify-content-center" id="navbarMain4SKWN">
        <ul class="navbar-nav nav-links-4skwn mt-3 mt-lg-0">
          <?php foreach ($navItems as $item): ?>
            <li class="nav-item">
              <a class="nav-link <?= ($activePage ?? '') === $item['key'] ? 'active' : '' ?>" href="<?= $item['href'] ?>"><?= esc($item['label']) ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="d-none d-lg-flex align-items-center gap-3">
        <button type="button" class="nav-icon-btn" data-open-search aria-label="Cari produk">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        </button>
        <a href="<?= site_url('cart') ?>" class="nav-icon-btn" aria-label="Shopping Bag">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 7h12l1 13H5L6 7z"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/></svg>
          <span class="cart-badge-count <?= $badgeClass ?>" data-cart-count><?= (int) ($cartCount ?? 0) ?></span>
        </a>
      </div>
    </div>
  </nav>
</header>

<div id="skwn-search-bar" class="search-overlay-bar" aria-hidden="true">
  <div class="container">
    <form id="skwn-global-search-form" action="<?= site_url('shop') ?>" method="get" class="d-flex align-items-center gap-3">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
      <input type="search" name="q" id="skwn-global-search-input" class="search-overlay-input" placeholder="Cari hoodie, cargo pants, t-shirt, aksesori..." aria-label="Kata kunci pencarian">
      <button type="submit" class="btn-4skwn-primary py-2 px-3">Cari</button>
      <button type="button" id="skwn-close-search" class="nav-icon-btn" aria-label="Tutup pencarian">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M18 6L6 18M6 6l12 12"/></svg>
      </button>
    </form>
  </div>
</div>

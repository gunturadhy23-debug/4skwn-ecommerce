<footer class="footer-4skwn">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <a href="<?= site_url('/') ?>" class="brand-lockup mb-3">
          <img src="<?= base_url('assets/img/logo-4skwn-dark.png') ?>" alt="Logo 4SKWN" width="28" height="28">
          <span class="brand-wordmark">4SKWN</span>
        </a>
        <p class="small text-secondary mb-4" style="max-width: 280px;">
          4SKWN adalah label streetwear kontemporer yang berfokus pada desain fungsional, siluet modern, dan estetika
          monokrom yang tahan waktu.
        </p>
        <div class="d-flex gap-2">
          <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="footer-social-link"
            aria-label="Instagram 4SKWN">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
              <rect x="3" y="3" width="18" height="18" rx="4" />
              <circle cx="12" cy="12" r="4" />
              <circle cx="17.5" cy="6.5" r="1" />
            </svg>
          </a>
          <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="footer-social-link"
            aria-label="TikTok 4SKWN">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
              <path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5" />
            </svg>
          </a>
          <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" class="footer-social-link"
            aria-label="YouTube 4SKWN">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
              <rect x="2" y="5" width="20" height="14" rx="3" />
              <polygon points="10,9 16,12 10,15" />
            </svg>
          </a>
        </div>
      </div>

      <div class="col-6 col-md-4 col-lg-2">
        <h3 class="footer-heading">SHOP</h3>
        <ul class="footer-links">
          <li><a href="<?= site_url('shop') ?>">All Products</a></li>
          <li><a href="<?= site_url('shop?category=outerwear') ?>">Outerwear</a></li>
          <li><a href="<?= site_url('shop?category=tops') ?>">Tops &amp; Tees</a></li>
          <li><a href="<?= site_url('shop?category=bottoms') ?>">Bottoms</a></li>
          <li><a href="<?= site_url('shop?category=accessories') ?>">Accessories</a></li>
        </ul>
      </div>

      <div class="col-6 col-md-4 col-lg-2">
        <h3 class="footer-heading">BRAND</h3>
        <ul class="footer-links">
          <li><a href="<?= site_url('about') ?>">About Us</a></li>
          <li><a href="<?= site_url('lookbook') ?>">Lookbook</a></li>
          <li><a href="<?= site_url('design-system') ?>">Design System</a></li>
          <li><a href="<?= site_url('contact') ?>">Contact</a></li>
        </ul>
      </div>

      <div class="col-6 col-md-4 col-lg-2">
        <h3 class="footer-heading">CUSTOMER CARE</h3>
        <ul class="footer-links">
          <li><a href="<?= site_url('contact#faq') ?>">Shipping &amp; Returns</a></li>
          <li><a href="<?= site_url('product/utility-hoodie#size-guide') ?>">Size Guide</a></li>
          <li><a href="<?= site_url('contact#faq') ?>">FAQ</a></li>
          <li><a href="<?= site_url('cart') ?>">Shopping Bag</a></li>
        </ul>
      </div>

      <div class="col-lg-2">
        <h3 class="footer-heading">NEWSLETTER</h3>
        <p class="small text-secondary mb-3">Dapatkan info rilis drop terbaru dan koleksi eksklusif 4SKWN.</p>
        <form id="skwn-newsletter-form" action="<?= site_url('newsletter') ?>" method="post"
          class="newsletter-form d-flex">
          <?= csrf_field() ?>
          <input type="email" name="email" class="form-control" placeholder="Email Anda"
            aria-label="Alamat email newsletter" required>
          <button type="submit" class="newsletter-submit-btn" aria-label="Berlangganan">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
              <path d="M5 12h14M13 6l6 6-6 6" />
            </svg>
          </button>
        </form>
      </div>
    </div>

    <div
      class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
      <div>
        &copy; 2026 4SKWN. All rights reserved. <span class="text-muted ms-md-2"></span>
      </div>
      <div class="d-flex gap-4">
        <a href="<?= site_url('about') ?>">Brand Ethos</a>
        <a href="<?= site_url('design-system') ?>">UI Components</a>
        <a href="<?= site_url('contact') ?>">Customer Support</a>
      </div>
    </div>
  </div>
</footer>
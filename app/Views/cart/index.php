<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="page-header-band">
  <div class="container">
    <div class="hero-eyebrow mb-2">4SKWN STORE</div>
    <h1 class="page-title-xl mb-0">SHOPPING BAG</h1>
  </div>
</section>

<section class="section-py">
  <div class="container">
    <?php if ($items === []): ?>
      <div id="cart-empty-state" class="text-center py-5">
        <p class="fs-5 font-display text-uppercase mb-2">Shopping Bag Anda Masih Kosong</p>
        <p class="small text-secondary mb-4">Jelajahi koleksi outerwear, atasan oversized, cargo pants, dan aksesori
          teknis 4SKWN.</p>
        <a href="<?= site_url('shop') ?>" class="btn-4skwn-primary">EXPLORE SHOP</a>
      </div>
    <?php else: ?>
      <div id="cart-filled-state" class="row g-5">
        <div class="col-lg-8">
          <div class="demo-notice mb-4">
            <strong>Informasi Belanja:</strong> Nikmati gratis ongkos kirim ke seluruh Indonesia untuk pembelian di atas
            Rp 750.000. Gunakan kode promo 4SKWN10 untuk potongan 10%.
          </div>

          <div id="cart-shipping-progress" class="mb-4 pb-3 border-bottom small">
            <?php if ($summary['remainingForFreeShip'] === 0): ?>
              <div class="fw-semibold mb-2">Selamat! Pesanan Anda memenuhi syarat GRATIS ONGKIR ke seluruh Indonesia.</div>
              <div class="bg-light" style="height:4px;">
                <div class="bg-black" style="height:4px; width:100%;"></div>
              </div>
            <?php else: ?>
              <div class="mb-2">Tambah belanja <strong><?= format_idr($summary['remainingForFreeShip']) ?></strong> lagi
                untuk mendapatkan Gratis Ongkir.</div>
              <div class="bg-light" style="height:4px;">
                <div class="bg-black" style="height:4px; width:<?= (int) $summary['freeShipProgressPct'] ?>%;"></div>
              </div>
            <?php endif; ?>
          </div>

          <div id="cart-items-list">
            <?php foreach ($items as $index => $item): ?>
              <?php $itemUrl = site_url('product/' . rawurlencode($item['id']) . '?color=' . rawurlencode($item['color'])); ?>
              <div class="cart-item-row d-flex gap-3 gap-md-4 align-items-start">
                <a href="<?= $itemUrl ?>" class="cart-item-thumb">
                  <img src="<?= base_url($item['image']) ?>" alt="<?= esc($item['name']) ?>">
                </a>
                <div class="flex-grow-1">
                  <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                      <a href="<?= $itemUrl ?>" class="product-card-title d-block"><?= esc($item['name']) ?></a>
                      <div class="small text-secondary mt-1">Warna: <?= esc($item['color']) ?> &middot; Ukuran:
                        <?= esc($item['size']) ?>
                      </div>
                    </div>
                    <div class="fw-semibold font-display small"><?= format_idr($item['price'] * $item['qty']) ?></div>
                  </div>
                  <div class="d-flex align-items-center justify-content-between mt-3">
                    <form action="<?= site_url('cart/update') ?>" method="post" class="qty-control" style="height:36px;">
                      <?= csrf_field() ?>
                      <input type="hidden" name="index" value="<?= (int) $index ?>">
                      <button type="submit" name="action" value="dec" aria-label="Kurangi">−</button>
                      <input type="text" value="<?= (int) $item['qty'] ?>" readonly aria-label="Jumlah">
                      <button type="submit" name="action" value="inc" aria-label="Tambah">+</button>
                    </form>
                    <form action="<?= site_url('cart/remove') ?>" method="post">
                      <?= csrf_field() ?>
                      <input type="hidden" name="index" value="<?= (int) $index ?>">
                      <button type="submit" class="btn-4skwn-link text-secondary">Hapus</button>
                    </form>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="summary-box">
            <h2 class="section-heading-sm mb-4">ORDER SUMMARY</h2>

            <form action="<?= site_url('cart/promo') ?>" method="post" id="cart-promo-form" class="mb-4">
              <?= csrf_field() ?>
              <label for="cart-promo-input" class="form-label">Kode Promo (Demo: 4SKWN10)</label>
              <div class="d-flex gap-2">
                <input type="text" name="promo_code" id="cart-promo-input" class="form-control text-uppercase"
                  value="<?= esc((string) ($summary['promoCode'] ?? '')) ?>" placeholder="4SKWN10">
                <button type="submit" class="btn-4skwn-outline py-2 px-3">Apply</button>
              </div>
              <?php if (session('promo_feedback')): ?>
                <div class="small mt-2 <?= session('promo_status') === 'valid' ? 'text-dark fw-medium' : 'text-danger' ?>">
                  <?= esc((string) session('promo_feedback')) ?>
                </div>
              <?php elseif (!empty($summary['promoCode'])): ?>
                <div class="small mt-2 text-dark fw-medium">Kode <?= esc($summary['promoCode']) ?> aktif: Diskon 10%.</div>
              <?php endif; ?>
            </form>

            <div class="d-flex justify-content-between small mb-2">
              <span class="text-secondary">Subtotal</span>
              <span id="cart-subtotal"><?= format_idr($summary['subtotal']) ?></span>
            </div>
            <?php if ($summary['discount'] > 0): ?>
              <div class="d-flex justify-content-between small mb-2" id="cart-discount-row">
                <span class="text-secondary">Diskon Promo (<?= esc((string) $summary['promoCode']) ?>)</span>
                <span id="cart-discount">-<?= format_idr($summary['discount']) ?></span>
              </div>
            <?php endif; ?>
            <div class="d-flex justify-content-between small mb-3">
              <span class="text-secondary">Estimasi Pengiriman</span>
              <span
                id="cart-shipping"><?= $summary['shippingCost'] === 0 ? 'GRATIS' : format_idr($summary['shippingCost']) ?></span>
            </div>
            <div class="border-top pt-3 d-flex justify-content-between fw-bold font-display mb-4">
              <span>TOTAL</span>
              <span id="cart-total"><?= format_idr($summary['total']) ?></span>
            </div>

            <a href="<?= site_url('checkout') ?>" class="btn-4skwn-primary w-100 mb-2">PROCEED TO CHECKOUT</a>
            <a href="<?= site_url('shop') ?>" class="btn-4skwn-outline w-100">CONTINUE SHOPPING</a>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="page-header-band">
  <div class="container">
    <div class="hero-eyebrow mb-2">PROTOTYPE FLOW</div>
    <h1 class="page-title-xl mb-0">CHECKOUT</h1>
  </div>
</section>

<section class="section-py">
  <div class="container">
    <div class="prototype-notice mb-4">
      <strong>Catatan Prototype:</strong> Halaman ini merupakan simulasi checkout berbasis CodeIgniter 4 Session &amp; Validation. Tidak ada transaksi pembayaran nyata maupun penyimpanan pesanan ke database.
    </div>

    <?php if ($items === []): ?>
      <div id="checkout-empty-guard" class="text-center py-5">
        <p class="text-secondary mb-3">Shopping bag Anda kosong. Silakan pilih produk terlebih dahulu.</p>
        <a href="<?= site_url('shop') ?>" class="btn-4skwn-primary">KEMBALI KE SHOP</a>
      </div>
    <?php else: ?>
      <?php if (! empty($validation)): ?>
        <div class="alert alert-danger small mb-4">
          <div class="fw-semibold mb-1">Periksa kembali data pengiriman Anda:</div>
          <ul class="mb-0 ps-3">
            <?php foreach ($validation as $err): ?>
              <li><?= esc($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form action="<?= site_url('checkout') ?>" method="post" id="checkout-form" class="row g-5" novalidate>
        <?= csrf_field() ?>
        <div class="col-lg-7">
          <h2 class="section-heading-sm mb-3">1. INFORMASI PENGIRIMAN</h2>
          <div class="row g-3 mb-5">
            <div class="col-md-6">
              <label for="co-name" class="form-label">Nama Lengkap *</label>
              <input type="text" name="name" id="co-name" class="form-control <?= isset($validation['name']) ? 'is-invalid' : '' ?>" value="<?= esc(old('name', '')) ?>" placeholder="Nama penerima" required>
              <div class="invalid-feedback"><?= esc($validation['name'] ?? 'Masukkan nama lengkap penerima.') ?></div>
            </div>
            <div class="col-md-6">
              <label for="co-email" class="form-label">Email *</label>
              <input type="email" name="email" id="co-email" class="form-control <?= isset($validation['email']) ? 'is-invalid' : '' ?>" value="<?= esc(old('email', '')) ?>" placeholder="nama@email.com" required>
              <div class="invalid-feedback"><?= esc($validation['email'] ?? 'Masukkan alamat email yang valid.') ?></div>
            </div>
            <div class="col-md-6">
              <label for="co-phone" class="form-label">Nomor Telepon / WhatsApp *</label>
              <input type="tel" name="phone" id="co-phone" class="form-control <?= isset($validation['phone']) ? 'is-invalid' : '' ?>" value="<?= esc(old('phone', '')) ?>" placeholder="08xxxxxxxxxx" required>
              <div class="invalid-feedback"><?= esc($validation['phone'] ?? 'Masukkan nomor telepon aktif.') ?></div>
            </div>
            <div class="col-md-6">
              <label for="co-city" class="form-label">Kota / Kabupaten *</label>
              <input type="text" name="city" id="co-city" class="form-control <?= isset($validation['city']) ? 'is-invalid' : '' ?>" value="<?= esc(old('city', '')) ?>" placeholder="Jakarta Selatan" required>
              <div class="invalid-feedback"><?= esc($validation['city'] ?? 'Masukkan kota tujuan.') ?></div>
            </div>
            <div class="col-md-8">
              <label for="co-address" class="form-label">Alamat Lengkap *</label>
              <input type="text" name="address" id="co-address" class="form-control <?= isset($validation['address']) ? 'is-invalid' : '' ?>" value="<?= esc(old('address', '')) ?>" placeholder="Nama jalan, nomor rumah, RT/RW" required>
              <div class="invalid-feedback"><?= esc($validation['address'] ?? 'Masukkan alamat pengiriman lengkap.') ?></div>
            </div>
            <div class="col-md-4">
              <label for="co-postal" class="form-label">Kode Pos *</label>
              <input type="text" name="postal" id="co-postal" class="form-control <?= isset($validation['postal']) ? 'is-invalid' : '' ?>" value="<?= esc(old('postal', '')) ?>" placeholder="12190" required>
              <div class="invalid-feedback"><?= esc($validation['postal'] ?? 'Masukkan kode pos.') ?></div>
            </div>
          </div>

          <h2 class="section-heading-sm mb-3">2. METODE PENGIRIMAN</h2>
          <?php $selectedShip = old('shippingMethod', 'regular'); ?>
          <div class="d-flex flex-column gap-2 mb-5">
            <label class="border p-3 d-flex justify-content-between align-items-center cursor-pointer">
              <span class="d-flex align-items-center gap-2 small">
                <input type="radio" name="shippingMethod" value="regular" <?= $selectedShip === 'regular' ? 'checked' : '' ?>>
                <span><strong>Reguler Courier</strong> (2–4 Hari Kerja — Gratis di atas Rp 750.000)</span>
              </span>
              <span class="small font-display fw-semibold" id="co-regular-rate">
                <?= $summary['regularShippingCost'] === 0 ? 'GRATIS' : format_idr($summary['regularShippingCost']) ?>
              </span>
            </label>
            <label class="border p-3 d-flex justify-content-between align-items-center cursor-pointer">
              <span class="d-flex align-items-center gap-2 small">
                <input type="radio" name="shippingMethod" value="express" <?= $selectedShip === 'express' ? 'checked' : '' ?>>
                <span><strong>Next-Day Express</strong> (1–2 Hari Kerja)</span>
              </span>
              <span class="small font-display fw-semibold"><?= format_idr($summary['expressShippingCost']) ?></span>
            </label>
          </div>

          <h2 class="section-heading-sm mb-3">3. METODE PEMBAYARAN (SIMULASI UI)</h2>
          <?php $selectedPay = old('paymentMethod', 'Virtual Account (Simulasi)'); ?>
          <div class="d-flex flex-column gap-2">
            <label class="border p-3 d-flex align-items-center gap-2 small">
              <input type="radio" name="paymentMethod" value="Virtual Account (Simulasi)" <?= $selectedPay === 'Virtual Account (Simulasi)' ? 'checked' : '' ?>>
              <span>Virtual Account Bank Transfer (Simulasi Prototype)</span>
            </label>
            <label class="border p-3 d-flex align-items-center gap-2 small">
              <input type="radio" name="paymentMethod" value="QRIS / E-Wallet (Simulasi)" <?= $selectedPay === 'QRIS / E-Wallet (Simulasi)' ? 'checked' : '' ?>>
              <span>QRIS / E-Wallet (Simulasi Prototype)</span>
            </label>
            <label class="border p-3 d-flex align-items-center gap-2 small">
              <input type="radio" name="paymentMethod" value="Kartu Kredit / Debit (Simulasi)" <?= $selectedPay === 'Kartu Kredit / Debit (Simulasi)' ? 'checked' : '' ?>>
              <span>Kartu Kredit / Debit (Simulasi Prototype)</span>
            </label>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="summary-box">
            <h2 class="section-heading-sm mb-4">RINGKASAN PESANAN</h2>
            <div id="checkout-items-preview" class="d-flex flex-column gap-3 mb-4 border-bottom pb-4">
              <?php foreach ($items as $item): ?>
                <div class="d-flex justify-content-between align-items-center gap-3 small">
                  <div class="d-flex align-items-center gap-3">
                    <img src="<?= base_url($item['image']) ?>" alt="<?= esc($item['name']) ?>" style="width:48px; height:54px; object-fit:contain; background:#fff; padding:4px;">
                    <div>
                      <div class="fw-semibold font-display"><?= esc($item['name']) ?></div>
                      <div class="text-secondary"><?= esc($item['color']) ?> / <?= esc($item['size']) ?> &times; <?= (int) $item['qty'] ?></div>
                    </div>
                  </div>
                  <div class="fw-semibold"><?= format_idr($item['price'] * $item['qty']) ?></div>
                </div>
              <?php endforeach; ?>
            </div>

            <div class="d-flex justify-content-between small mb-2">
              <span class="text-secondary">Subtotal</span>
              <span id="co-subtotal"><?= format_idr($summary['subtotal']) ?></span>
            </div>
            <?php if ($summary['discount'] > 0): ?>
              <div class="d-flex justify-content-between small mb-2">
                <span class="text-secondary">Diskon Promo (<?= esc((string) $summary['promoCode']) ?>)</span>
                <span>-<?= format_idr($summary['discount']) ?></span>
              </div>
            <?php endif; ?>
            <div class="d-flex justify-content-between small mb-3">
              <span class="text-secondary">Pengiriman</span>
              <span id="co-shipping"><?= $summary['shippingCost'] === 0 ? 'GRATIS' : format_idr($summary['shippingCost']) ?></span>
            </div>
            <div class="border-top pt-3 d-flex justify-content-between fw-bold font-display mb-4">
              <span>TOTAL</span>
              <span id="co-total"><?= format_idr($summary['total']) ?></span>
            </div>

            <button type="submit" class="btn-4skwn-primary w-100">COMPLETE SIMULATED ORDER</button>
            <p class="small text-secondary text-center mt-3 mb-0">Tidak ada penagihan dana nyata pada prototype ini.</p>
          </div>
        </div>
      </form>
    <?php endif; ?>
  </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if ($items !== []): ?>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("checkout-form");
    if (!form) return;

    const subtotal = <?= (int) $summary['subtotal'] ?>;
    const discount = <?= (int) $summary['discount'] ?>;
    const regularCost = <?= (int) $summary['regularShippingCost'] ?>;
    const expressCost = <?= (int) $summary['expressShippingCost'] ?>;
    const shippingEl = document.getElementById("co-shipping");
    const totalEl = document.getElementById("co-total");

    function updateTotals() {
      const selected = form.querySelector('input[name="shippingMethod"]:checked');
      const shipCost = selected && selected.value === "express" ? expressCost : regularCost;
      const total = Math.max(0, subtotal - discount + shipCost);
      shippingEl.textContent = shipCost === 0 ? "GRATIS" : window.SKWN_APP.formatIDR(shipCost);
      totalEl.textContent = window.SKWN_APP.formatIDR(total);
    }

    form.querySelectorAll('input[name="shippingMethod"]').forEach(function (radio) {
      radio.addEventListener("change", updateTotals);
    });
    updateTotals();

    form.addEventListener("submit", function (e) {
      if (!form.checkValidity()) {
        e.preventDefault();
        form.classList.add("was-validated");
      }
    });
  });
</script>
<?php endif; ?>
<?= $this->endSection() ?>

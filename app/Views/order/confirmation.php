<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="section-py">
  <div class="container" style="max-width: 820px;">
    <div class="border p-4 p-md-5">
      <div class="d-flex align-items-center gap-3 mb-3">
        <span class="bg-black text-white d-inline-flex align-items-center justify-content-center" style="width:36px; height:36px;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
        </span>
        <div>
          <div class="hero-eyebrow mb-0">SIMULATED ORDER CONFIRMED</div>
          <h1 class="h3 font-display fw-bold text-uppercase mb-0">TERIMA KASIH ATAS PESANAN ANDA</h1>
        </div>
      </div>

      <div class="prototype-notice my-4">
        <strong>Pemberitahuan Prototype:</strong> Ini adalah ringkasan pesanan simulasi (<code>CodeIgniter 4 Session</code>). Pembayaran tidak diproses secara nyata dan data pesanan tidak disimpan ke database.
      </div>

      <div class="row g-4 border-bottom pb-4 mb-4 small">
        <div class="col-sm-4">
          <div class="text-secondary text-uppercase font-display" style="font-size:0.68rem; letter-spacing:0.1em;">Nomor Pesanan</div>
          <div class="fw-semibold mt-1" id="conf-order-id"><?= esc($order['orderId']) ?></div>
        </div>
        <div class="col-sm-4">
          <div class="text-secondary text-uppercase font-display" style="font-size:0.68rem; letter-spacing:0.1em;">Tanggal</div>
          <div class="fw-semibold mt-1" id="conf-order-date"><?= esc($order['date']) ?></div>
        </div>
        <div class="col-sm-4">
          <div class="text-secondary text-uppercase font-display" style="font-size:0.68rem; letter-spacing:0.1em;">Metode Pembayaran</div>
          <div class="fw-semibold mt-1" id="conf-payment-method"><?= esc($order['paymentMethod']) ?></div>
        </div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-md-6">
          <h2 class="section-heading-sm mb-2">ALAMAT PENGIRIMAN</h2>
          <div class="small text-secondary" id="conf-shipping-info">
            <div class="fw-semibold text-dark"><?= esc($order['customer']['name']) ?></div>
            <div><?= esc($order['customer']['address']) ?></div>
            <div><?= esc($order['customer']['city']) ?>, <?= esc($order['customer']['postal']) ?></div>
            <div class="mt-1"><?= esc($order['customer']['phone']) ?> &middot; <?= esc($order['customer']['email']) ?></div>
          </div>
        </div>
        <div class="col-md-6">
          <h2 class="section-heading-sm mb-2">ITEM PESANAN</h2>
          <div id="conf-items-list" class="small">
            <?php foreach ($order['items'] as $item): ?>
              <div class="d-flex justify-content-between mb-2">
                <span><?= esc($item['name']) ?> (<?= esc($item['color']) ?>, <?= esc($item['size']) ?>) &times; <?= (int) $item['qty'] ?></span>
                <span><?= format_idr($item['price'] * $item['qty']) ?></span>
              </div>
            <?php endforeach; ?>
            <?php if (! empty($order['discount'])): ?>
              <div class="d-flex justify-content-between text-secondary mb-2">
                <span>Diskon Promo (<?= esc((string) ($order['promoCode'] ?? '4SKWN10')) ?>)</span>
                <span>-<?= format_idr($order['discount']) ?></span>
              </div>
            <?php endif; ?>
            <div class="d-flex justify-content-between text-secondary">
              <span>Ongkos Kirim</span>
              <span><?= $order['shippingCost'] === 0 ? 'GRATIS' : format_idr($order['shippingCost']) ?></span>
            </div>
          </div>
          <div class="border-top mt-3 pt-2 d-flex justify-content-between fw-bold font-display">
            <span>TOTAL (SIMULASI)</span>
            <span id="conf-total"><?= format_idr($order['total']) ?></span>
          </div>
        </div>
      </div>

      <div class="d-flex flex-wrap gap-3 pt-2">
        <a href="<?= site_url('shop') ?>" class="btn-4skwn-primary">CONTINUE SHOPPING</a>
        <button type="button" onclick="window.print()" class="btn-4skwn-outline">CETAK RINGKASAN</button>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="page-header-band">
  <div class="container">
    <div class="hero-eyebrow mb-2">CUSTOMER CARE</div>
    <h1 class="page-title-xl mb-0">CONTACT US.</h1>
  </div>
</section>

<section class="section-py">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5">
        <h2 class="section-heading-sm mb-3">STUDIO &amp; INQUIRIES</h2>
        <p class="small text-secondary mb-4">
          Punya pertanyaan terkait produk, kolaborasi editorial, atau panduan ukuran? Kirimkan pesan melalui formulir di samping.
        </p>
        <div class="border-top pt-3 mb-3 small">
          <div class="form-label">Flagship Studio</div>
          <div class="text-secondary">Jl. Kemang Raya No. 48, Jakarta Selatan 12730</div>
        </div>
        <div class="border-top pt-3 mb-3 small">
          <div class="form-label">Jam Operasional</div>
          <div class="text-secondary">Senin – Sabtu, 10:00 – 20:00 WIB</div>
        </div>
        <div class="border-top pt-3 small">
          <div class="form-label">Email Support</div>
          <div class="text-secondary">support@4skwn.example</div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="prototype-notice mb-4">
          <strong>Prototype Notice:</strong> Formulir kontak ini menjalankan validasi server-side CodeIgniter 4 + CSRF tanpa pengiriman email nyata ke SMTP/database.
        </div>

        <?php if (session('contact_success')): ?>
          <div id="contact-success" class="alert alert-dark mb-4 small">
            <?= esc((string) session('contact_success')) ?>
          </div>
        <?php endif; ?>

        <form action="<?= site_url('contact') ?>" method="post" id="contact-form" class="row g-3" novalidate>
          <?= csrf_field() ?>
          <div class="col-md-6">
            <label for="ct-name" class="form-label">Nama *</label>
            <input type="text" name="name" id="ct-name" class="form-control <?= isset($validation['name']) ? 'is-invalid' : '' ?>" value="<?= esc(old('name', '')) ?>" required>
            <div class="invalid-feedback"><?= esc($validation['name'] ?? 'Masukkan nama Anda.') ?></div>
          </div>
          <div class="col-md-6">
            <label for="ct-email" class="form-label">Email *</label>
            <input type="email" name="email" id="ct-email" class="form-control <?= isset($validation['email']) ? 'is-invalid' : '' ?>" value="<?= esc(old('email', '')) ?>" required>
            <div class="invalid-feedback"><?= esc($validation['email'] ?? 'Masukkan email yang valid.') ?></div>
          </div>
          <div class="col-12">
            <label for="ct-subject" class="form-label">Subjek *</label>
            <input type="text" name="subject" id="ct-subject" class="form-control <?= isset($validation['subject']) ? 'is-invalid' : '' ?>" value="<?= esc(old('subject', '')) ?>" placeholder="Pertanyaan produk / ukuran / kolaborasi" required>
            <div class="invalid-feedback"><?= esc($validation['subject'] ?? 'Masukkan subjek pesan.') ?></div>
          </div>
          <div class="col-12">
            <label for="ct-message" class="form-label">Pesan *</label>
            <textarea name="message" id="ct-message" rows="5" class="form-control <?= isset($validation['message']) ? 'is-invalid' : '' ?>" required><?= esc(old('message', '')) ?></textarea>
            <div class="invalid-feedback"><?= esc($validation['message'] ?? 'Tuliskan pesan Anda.') ?></div>
          </div>
          <div class="col-12">
            <button type="submit" class="btn-4skwn-primary">SEND MESSAGE</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- FAQ Section -->
<section class="section-py border-top" id="faq">
  <div class="container" style="max-width: 860px;">
    <div class="section-header-bar">
      <h2 class="section-heading-sm">FREQUENTLY ASKED QUESTIONS</h2>
    </div>
    <div class="accordion accordion-4skwn" id="faqAccordion">
      <div class="accordion-item">
        <h3 class="accordion-header">
          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true">
            Bagaimana cara memilih ukuran streetwear 4SKWN?
          </button>
        </h3>
        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Mayoritas atasan dan outerwear 4SKWN memiliki potongan boxy relaxed fit. Jika Anda menginginkan siluet oversized khas streetwear, pilih ukuran normal Anda; pilih satu ukuran lebih kecil untuk tampilan yang lebih pas.
          </div>
        </div>
      </div>
      <div class="accordion-item">
        <h3 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
            Apakah promo gratis ongkos kirim berlaku di seluruh Indonesia?
          </button>
        </h3>
        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Dalam simulasi checkout website ini, gratis ongkir reguler otomatis aktif untuk total belanja di atas Rp 750.000.
          </div>
        </div>
      </div>
      <div class="accordion-item">
        <h3 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
            Apakah pembayaran dan pemesanan di website ini sudah aktif secara nyata?
          </button>
        </h3>
        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Belum. Website ini merupakan <strong>CodeIgniter 4 e-commerce prototype</strong> berbasis PHP 8 MVC, Bootstrap 5, dan Session. Keranjang belanja dan simulasi pesanan disimpan sementara di server melalui <code>PHP Session</code> tanpa pembayaran nyata maupun database.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("contact-form");
    if (!form) return;
    form.addEventListener("submit", function (e) {
      if (!form.checkValidity()) {
        e.preventDefault();
        form.classList.add("was-validated");
      }
    });
  });
</script>
<?= $this->endSection() ?>

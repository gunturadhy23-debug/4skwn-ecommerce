<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($pageTitle ?? '4SKWN — Modern Streetwear Fashion') ?></title>
  <meta name="description" content="<?= esc($metaDescription ?? '') ?>">
  <meta name="csrf-token-name" content="<?= esc(csrf_token()) ?>">
  <meta name="csrf-token-hash" content="<?= esc(csrf_hash()) ?>">
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon.png') ?>">

  <!-- Google Fonts: Space Grotesk & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap"
    rel="stylesheet">

  <!-- Bootstrap 5.3.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    crossorigin="anonymous">
  <link rel="stylesheet" href="<?= base_url('assets/css/styles.css?v=11') ?>">
</head>

<body
  data-cart-add-url="<?= esc(site_url('cart/add')) ?>"
  data-cart-url="<?= esc(site_url('cart')) ?>"
  data-newsletter-url="<?= esc(site_url('newsletter')) ?>"
  data-flash-toast="<?= esc((string) session('toast_message')) ?>"
  data-flash-link-href="<?= esc((string) session('toast_link_href')) ?>"
  data-flash-link-label="<?= esc((string) session('toast_link_label')) ?>">

  <?= $this->include('partials/navbar') ?>

  <main>
    <?= $this->renderSection('content') ?>
  </main>

  <?= $this->include('partials/footer') ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    crossorigin="anonymous"></script>
  <script src="<?= base_url('assets/js/app.js?v=5') ?>"></script>
  <?= $this->renderSection('scripts') ?>
</body>

</html>

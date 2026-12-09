# 4SKWN — Modern Streetwear E-Commerce (CodeIgniter 4)

Website e-commerce prototype untuk brand fashion streetwear modern **4SKWN**, yang telah dikonversi menjadi **CodeIgniter 4 (v4.7.7)** dengan arsitektur **MVC (Model-View-Controller)**, **PHP Session**, dan proteksi **CSRF**. Dirancang dengan estetika minimalis monokrom (hitam, putih, abu-abu), Bootstrap 5, dan Vanilla JavaScript.

> **Catatan Prototype:**  
> Project ini berjalan **tanpa database** (katalog produk & lookbook dikelola melalui in-memory array model di PHP, sedangkan keranjang belanja, kode promo `4SKWN10`, dan simulasi konfirmasi pesanan disimpan di server melalui **CodeIgniter 4 Session**). Tidak ada integrasi payment gateway nyata maupun penyimpanan ke database.

---

## Persyaratan Sistem

- **PHP 8.2+** (direkomendasikan PHP 8.2.x; pastikan ekstensi `intl`, `mbstring`, `json`, dan `curl` aktif)
- **Composer** (untuk manajemen dependensi `vendor/`)

---

## Fitur & Routing Utama

- **`GET /` (`Home::index`):** Hero section dengan slider interaktif, Featured Products grid, Product Showcase dengan switcher fitur teknis, Lookbook editorial grid, Promotional Banner monokrom, dan New Arrivals 5-kolom.
- **`GET /shop` (`Shop::index`):** Filter kategori (`All`, `Outerwear`, `Tops`, `Bottoms`, `Accessories`), pencarian (`?q=`), dan pengurutan harga/nama (`?sort=`).
- **`GET /product/{id}` (`Product::show`):** Galeri foto produk per warna, pemilih warna & ukuran (`S–XL` + modal *Size Guide*), pengatur jumlah, serta tombol *Add to Bag* (AJAX + CSRF) dan *Buy Now*.
- **`GET /cart` & `POST /cart/*` (`Cart`):** Keranjang belanja berbasis Session, pengatur kuantitas, hapus item, progres gratis ongkos kirim (di atas Rp 750.000), serta kode promo `4SKWN10` (diskon 10% yang terbawa hingga checkout).
- **`GET /checkout` & `POST /checkout` (`Checkout`):** Formulir pengiriman dengan validasi server-side CodeIgniter 4, pemilihan metode pengiriman (`Reguler` / `Express`) & metode pembayaran simulasi.
- **`GET /order-confirmation` (`OrderConfirmation::index`):** Ringkasan nomor pesanan simulasi (`4SKWN-2026-XXXX`), detail item, diskon promo, dan opsi cetak.
- **`GET /lookbook` (`Pages::lookbook`):** Galeri lookbook monokrom dilengkapi tautan *Shop The Look* ke halaman produk terkait.
- **`GET /about` (`Pages::about`):** Manifesto 4SKWN dan pilar desain brand.
- **`GET /contact` & `POST /contact` (`Pages::contact`, `Pages::sendContact`):** Formulir kontak dengan validasi server-side CI4 dan akordeon FAQ.
- **`GET /design-system` (`Pages::designSystem`):** Dokumentasi visual logo 4SKWN, palet warna monokrom, tipografi, dan komponen UI reusable.
- **Custom 404 (`Pages::error404`):** Halaman fallback 404 untuk route yang tidak ditemukan.

---

## Struktur Direktori Utama

```text
4skwn-ecommerce/
├── app/
│   ├── Config/
│   │   ├── App.php
│   │   ├── Filters.php            # CSRF global filter aktif
│   │   └── Routes.php             # Definisi seluruh route aplikasi
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   ├── Home.php
│   │   ├── Shop.php
│   │   ├── Product.php
│   │   ├── Cart.php
│   │   ├── Checkout.php
│   │   ├── OrderConfirmation.php
│   │   └── Pages.php
│   ├── Helpers/
│   │   └── store_helper.php       # format_idr() & feature_icon_svg()
│   ├── Libraries/
│   │   └── CartService.php        # Manajemen Session Cart, Promo & Order
│   ├── Models/
│   │   ├── ProductModel.php       # Data katalog produk, brand & hero slides
│   │   └── LookbookModel.php      # Data editorial lookbook
│   └── Views/
│       ├── layouts/main.php       # Master layout CI4
│       ├── partials/              # navbar, footer, product_card
│       ├── home/index.php
│       ├── shop/index.php
│       ├── product/show.php
│       ├── cart/index.php
│       ├── checkout/index.php
│       ├── order/confirmation.php
│       ├── pages/                 # lookbook, about, contact, design_system
│       └── errors/custom_404.php
├── public/
│   ├── index.php                  # Entry point CodeIgniter 4
│   └── assets/
│       ├── css/styles.css
│       ├── img/
│       └── js/                    # app.js, home.js, product.js
├── writable/                      # Session, cache, logs
├── .env                           # Konfigurasi environment lokal
├── composer.json
└── spark                          # CLI CodeIgniter 4
```

---

## Menjalankan Secara Lokal

### Menggunakan PHP Built-in Server via Spark (Direkomendasikan)
Pastikan menggunakan PHP 8.2+:
```bash
php spark serve
```
Atau jika menggunakan PHP 8.2 dari Laragon di Windows:
```powershell
& "D:\laragon\bin\php\php-8.2.25-nts-Win32-vs16-x64\php.exe" spark serve
```
Kemudian buka `http://localhost:8080` di browser.

### Menggunakan Laragon / Apache Virtual Host
Arahkan **DocumentRoot** ke folder `public/` (bukan root proyek), dan sesuaikan `app.baseURL` pada file `.env`.

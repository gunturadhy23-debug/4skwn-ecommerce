# 4SKWN — Modern Streetwear E-Commerce Prototype

Website frontend e-commerce prototype untuk brand fashion streetwear modern **4SKWN**. Dirancang dengan estetika minimalis monokrom (hitam, putih, abu-abu), tipografi tegas, grid editorial bersih, serta dibangun murni sebagai **static website** menggunakan **HTML5, CSS3, Bootstrap 5, dan JavaScript Vanilla**.

> **Catatan Prototype:**  
> Website ini merupakan **frontend e-commerce prototype**. Tidak ada integrasi payment gateway nyata, autentikasi server, maupun penyimpanan pesanan ke database backend. Data keranjang belanja dan simulasi konfirmasi pesanan disimpan secara lokal di browser pengguna menggunakan `localStorage`.

---

## Fitur & Halaman Utama

- **`index.html` (Homepage):** Hero section dengan slider interaktif, Featured Products grid, Product Showcase dengan switcher fitur teknis, Lookbook editorial grid, Promotional Banner monokrom, New Arrivals 5-kolom, serta Footer dengan simulasi newsletter.
- **`shop.html` (Katalog Produk):** Filter kategori (`All`, `Outerwear`, `Tops`, `Bottoms`, `Accessories`), pencarian real-time, dan pengurutan harga/nama.
- **`product.html` (Detail Produk):** Galeri foto produk, pemilih warna, pemilih ukuran (`S–XL` + modal *Size Guide*), pengatur jumlah, serta tombol *Add to Bag* dan *Buy Now*.
- **`cart.html` (Shopping Bag):** Daftar item keranjang, pengatur kuantitas, hapus item, progres gratis ongkos kirim (di atas Rp 750.000), serta simulasi kode promo (`4SKWN10`).
- **`checkout.html` (Checkout Simulasi):** Formulir pengiriman dengan validasi client-side, pemilihan metode pengiriman & metode pembayaran simulasi.
- **`order-confirmation.html` (Konfirmasi Pesanan Simulasi):** Ringkasan nomor pesanan simulasi, detail item, dan opsi cetak.
- **`lookbook.html` (Editorial Lookbook):** Galeri lookbook monokrom dilengkapi tautan *Shop The Look* ke halaman produk terkait.
- **`about.html` (Tentang Brand):** Manifesto 4SKWN dan pilar desain brand.
- **`contact.html` (Kontak & FAQ):** Formulir kontak client-side dan akordeon FAQ.
- **`design-system.html` (Design System):** Dokumentasi visual logo 4SKWN, palet warna monokrom, tipografi, dan komponen UI reusable.
- **`404.html`:** Halaman fallback untuk static web hosting.

---

## Struktur Direktori

```text
4SKWN/
├── index.html
├── shop.html
├── product.html
├── cart.html
├── checkout.html
├── order-confirmation.html
├── lookbook.html
├── about.html
├── contact.html
├── design-system.html
├── 404.html
├── README.md
└── assets/
    ├── css/
    │   └── styles.css
    ├── js/
    │   ├── data.js
    │   ├── app.js
    │   ├── home.js
    │   ├── shop.js
    │   ├── product.js
    │   ├── cart.js
    │   ├── checkout.js
    │   └── confirmation.js
    └── img/
        ├── favicon.png
        ├── logo-4skwn-dark.png
        ├── logo-4skwn-light.png
        ├── hero/
        │   ├── hero-1.webp
        │   └── hero-2.webp
        ├── products/
        │   ├── prod-utility-hoodie.webp
        │   ├── prod-oversized-tee.webp
        │   ├── prod-cargo-pants.webp
        │   ├── prod-tech-cap.webp
        │   ├── prod-cargo-jacket.webp
        │   ├── prod-bucket-hat.webp
        │   ├── prod-shoulder-bag.webp
        │   └── prod-boxy-crewneck.webp
        └── lookbook/
            ├── lookbook-1.webp
            ├── lookbook-2.webp
            ├── lookbook-3.webp
            └── lookbook-4.webp
```

---

## Menjalankan Secara Lokal

Karena seluruh asset menggunakan path relatif dan tidak memerlukan build step atau server backend, website dapat langsung dijalankan dengan static web server sederhana:

### Opsi 1: Menggunakan Python
```bash
python -m http.server 8080
```
Kemudian buka `http://localhost:8080` di browser.

### Opsi 2: Menggunakan Node.js (`serve`)
```bash
npx serve .
```

### Opsi 3: VS Code Live Server
Klik kanan pada `index.html` lalu pilih **Open with Live Server**.

---

## Panduan Deployment ke Static Hosting & Custom Domain (HTTPS)

Seluruh halaman dan asset sudah menggunakan path relatif (`assets/...`) dan eksternal CDN berprotokol `https://` sehingga kompatibel dengan seluruh layanan static hosting tanpa error *mixed content* maupun *broken route* ketika diakses langsung.

### 1. Cloudflare Pages / Netlify / Vercel (Direkomendasikan)
1. Push folder proyek `4SKWN` ke repository GitHub/GitLab, atau gunakan fitur *drag-and-drop deploy* di dashboard Netlify/Cloudflare Pages.
2. Pada pengaturan build:
   - **Build command:** kosongkan (tidak perlu build step).
   - **Publish / Output directory:** `.` (root folder).
3. Tambahkan **Custom Domain** Anda di menu *Domain Settings*.
4. Arahkan DNS record (`CNAME` atau `A` record) sesuai instruksi provider hosting.
5. Aktifkan **Automatic HTTPS / SSL** (otomatis disediakan Let's Encrypt / Cloudflare SSL) serta aktifkan opsi *Always Use HTTPS*.

### 2. GitHub Pages
1. Upload seluruh isi folder proyek ke branch `main` repository GitHub.
2. Buka **Settings > Pages**.
3. Pada **Source**, pilih **Deploy from a branch** → pilih branch `main` dan folder `/ (root)`.
4. Masukkan **Custom Domain** jika menggunakan domain sendiri, lalu centang **Enforce HTTPS**.

### 3. Shared Hosting / cPanel
1. Kompres seluruh isi folder `4SKWN` (jangan sertakan folder pembungkus luar) menjadi `.zip`.
2. Buka **File Manager** di cPanel dan masuk ke direktori `public_html/` (atau folder domain addon).
3. Upload dan extract file `.zip` sehingga `index.html`, `shop.html`, dan folder `assets/` berada langsung di root direktori domain.
4. Aktifkan SSL melalui **SSL/TLS Status** atau **AutoSSL** di cPanel agar website berjalan dengan `https://`.
# 4skwn-ecommerce
# 4skwn-ecommerce

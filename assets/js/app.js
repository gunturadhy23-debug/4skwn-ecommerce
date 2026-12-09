/**
 * 4SKWN Shared UI Components, Cart State & Utilities
 * Vanilla JavaScript + Bootstrap 5 (Static Frontend Prototype)
 */
(function () {
  "use strict";

  const CART_STORAGE_KEY = "4skwn_cart_v1";
  const ORDER_STORAGE_KEY = "4skwn_last_order_v1";

  // Format IDR currency cleanly: Rp 899.000
  function formatIDR(amount) {
    return "Rp " + Number(amount || 0).toLocaleString("id-ID");
  }

  // Cart storage helpers
  function getCart() {
    try {
      const raw = localStorage.getItem(CART_STORAGE_KEY);
      return raw ? JSON.parse(raw) : [];
    } catch (e) {
      return [];
    }
  }

  function saveCart(cart) {
    try {
      localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
    } catch (e) {
      // Ignore storage quota errors in restricted environments
    }
    updateCartBadge();
  }

  function addToCart(productId, options = {}) {
    const product = window.SKWN_DATA.products.find((p) => p.id === productId);
    if (!product) return;

    const size = options.size || product.sizes[0] || "L";
    const color = options.color || (product.colors[0] ? product.colors[0].name : "Obsidian Black");
    const matchedColor = (product.colors || []).find((c) => c.name === color);
    const itemImage = options.image || (matchedColor && matchedColor.image) || product.image;
    const qty = Math.max(1, parseInt(options.qty || 1, 10));

    const cart = getCart();
    const existing = cart.find(
      (item) => item.id === productId && item.size === size && item.color === color
    );

    if (existing) {
      existing.qty += qty;
    } else {
      cart.push({
        id: product.id,
        name: product.name,
        price: product.price,
        image: itemImage,
        size: size,
        color: color,
        qty: qty
      });
    }

    saveCart(cart);
    showToast(`${product.name} ditambahkan ke keranjang`, "cart.html", "Lihat Bag");
  }

  function updateCartBadge() {
    const cart = getCart();
    const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
    document.querySelectorAll("[data-cart-count]").forEach((el) => {
      el.textContent = totalQty;
      if (totalQty > 0) {
        el.classList.remove("d-none");
      } else {
        el.classList.add("d-none");
      }
    });
  }

  // Reusable Toast Notification
  function showToast(message, linkHref = "", linkLabel = "") {
    let toast = document.getElementById("skwn-toast");
    if (!toast) {
      toast = document.createElement("div");
      toast.id = "skwn-toast";
      toast.className = "skwn-toast";
      toast.setAttribute("role", "status");
      toast.setAttribute("aria-live", "polite");
      document.body.appendChild(toast);
    }

    toast.innerHTML = `
      <span>${message}</span>
      ${linkHref ? `<a href="${linkHref}" class="text-white text-decoration-underline">${linkLabel}</a>` : ""}
    `;
    toast.classList.add("is-visible");

    clearTimeout(window.__skwnToastTimer);
    window.__skwnToastTimer = setTimeout(() => {
      toast.classList.remove("is-visible");
    }, 3200);
  }

  // SVG Icons helper for minimalist aesthetic
  function getFeatureIconSVG(type) {
    const icons = {
      water: `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>`,
      pocket: `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><rect x="4" y="4" width="16" height="16"/><path d="M4 10h16"/><path d="M9 14h6"/></svg>`,
      fit: `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M4 8V4h4M20 8V4h-4M4 16v4h4M20 16v4h-4"/><circle cx="12" cy="12" r="2.5"/></svg>`,
      fabric: `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 12l9 4 9-4"/><path d="M3 17l9 4 9-4"/></svg>`,
      stitch: `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M4 12h3m3 0h4m3 0h3"/><rect x="3" y="5" width="18" height="14"/></svg>`
    };
    return icons[type] || icons.fit;
  }

  // Reusable Product Card Component
  function renderProductCard(product, options = {}) {
    const colClass = options.colClass || "col-6 col-md-4 col-lg-3";
    const swatchesHTML = (product.colors || [])
      .map(
        (c, idx) =>
          `<button type="button" class="swatch-dot ${idx === 0 ? "active" : ""}" style="background-color:${c.hex};" title="${c.name}" aria-label="Warna ${c.name}" data-swatch-color="${c.name}" ${c.image ? `data-swatch-img="${c.image}"` : ""}></button>`
      )
      .join("");

    return `
      <div class="${colClass}">
        <article class="product-card h-100">
          <div class="product-card-media">
            <a href="product.html?id=${encodeURIComponent(product.id)}" class="d-flex align-items-center justify-content-center w-100 h-100" data-card-link>
              <img src="${product.image}" alt="${product.name} — 4SKWN" loading="lazy" data-card-img>
            </a>
            <button type="button" class="product-card-quickadd" data-quick-add="${product.id}">
              + Quick Add
            </button>
          </div>
          <a href="product.html?id=${encodeURIComponent(product.id)}" class="product-card-title" data-card-link>${product.name}</a>
          <div class="product-card-price">${formatIDR(product.price)}</div>
          <div class="swatch-row" aria-label="Pilihan warna">${swatchesHTML}</div>
        </article>
      </div>
    `;
  }

  // Shared Navigation Bar Component
  function renderNavbar() {
    const placeholder = document.getElementById("site-navbar");
    if (!placeholder) return;

    const currentPage = placeholder.dataset.page || "";
    const navItems = [
      { key: "home", label: "Home", href: "index.html" },
      { key: "shop", label: "Shop", href: "shop.html" },
      { key: "lookbook", label: "Lookbook", href: "lookbook.html" },
      { key: "about", label: "About", href: "about.html" },
      { key: "contact", label: "Contact", href: "contact.html" }
    ];

    const linksHTML = navItems
      .map(
        (item) => `
        <li class="nav-item">
          <a class="nav-link ${currentPage === item.key ? "active" : ""}" href="${item.href}">${item.label}</a>
        </li>`
      )
      .join("");

    placeholder.innerHTML = `
      <header class="sticky-top">
        <nav class="navbar navbar-expand-lg navbar-4skwn" aria-label="Navigasi utama">
          <div class="container">
            <a class="navbar-brand brand-lockup m-0" href="index.html" aria-label="4SKWN Home">
              <img src="assets/img/logo-4skwn-dark.png" alt="Logo 4SKWN" width="26" height="26">
              <span class="brand-wordmark">4SKWN</span>
            </a>

            <div class="d-flex align-items-center gap-2 d-lg-none">
              <button type="button" class="nav-icon-btn" data-open-search aria-label="Cari produk">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
              </button>
              <a href="cart.html" class="nav-icon-btn" aria-label="Keranjang belanja">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 7h12l1 13H5L6 7z"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/></svg>
                <span class="cart-badge-count d-none" data-cart-count>0</span>
              </a>
              <button class="navbar-toggler border-0 p-1 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain4SKWN" aria-controls="navbarMain4SKWN" aria-expanded="false" aria-label="Toggle navigation">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
              </button>
            </div>

            <div class="collapse navbar-collapse justify-content-center" id="navbarMain4SKWN">
              <ul class="navbar-nav nav-links-4skwn mt-3 mt-lg-0">
                ${linksHTML}
              </ul>
            </div>

            <div class="d-none d-lg-flex align-items-center gap-3">
              <button type="button" class="nav-icon-btn" data-open-search aria-label="Cari produk">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
              </button>
              <a href="cart.html" class="nav-icon-btn" aria-label="Shopping Bag">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 7h12l1 13H5L6 7z"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/></svg>
                <span class="cart-badge-count d-none" data-cart-count>0</span>
              </a>
            </div>
          </div>
        </nav>
      </header>

      <div id="skwn-search-bar" class="search-overlay-bar" aria-hidden="true">
        <div class="container">
          <form id="skwn-global-search-form" class="d-flex align-items-center gap-3">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            <input type="search" id="skwn-global-search-input" class="search-overlay-input" placeholder="Cari hoodie, cargo pants, t-shirt, aksesori..." aria-label="Kata kunci pencarian">
            <button type="submit" class="btn-4skwn-primary py-2 px-3">Cari</button>
            <button type="button" id="skwn-close-search" class="nav-icon-btn" aria-label="Tutup pencarian">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
          </form>
        </div>
      </div>
    `;

    const navEl = placeholder.querySelector(".navbar-4skwn");
    window.addEventListener("scroll", () => {
      if (window.scrollY > 12) {
        navEl.classList.add("is-scrolled");
      } else {
        navEl.classList.remove("is-scrolled");
      }
    });

    const searchBar = document.getElementById("skwn-search-bar");
    const searchInput = document.getElementById("skwn-global-search-input");

    placeholder.querySelectorAll("[data-open-search]").forEach((btn) => {
      btn.addEventListener("click", () => {
        searchBar.classList.add("is-open");
        searchBar.setAttribute("aria-hidden", "false");
        setTimeout(() => searchInput.focus(), 180);
      });
    });

    document.getElementById("skwn-close-search").addEventListener("click", () => {
      searchBar.classList.remove("is-open");
      searchBar.setAttribute("aria-hidden", "true");
    });

    document.getElementById("skwn-global-search-form").addEventListener("submit", (e) => {
      e.preventDefault();
      const q = searchInput.value.trim();
      window.location.href = q ? `shop.html?q=${encodeURIComponent(q)}` : "shop.html";
    });
  }

  // Shared Footer Component
  function renderFooter() {
    const placeholder = document.getElementById("site-footer");
    if (!placeholder) return;

    placeholder.innerHTML = `
      <footer class="footer-4skwn">
        <div class="container">
          <div class="row g-5">
            <div class="col-lg-4">
              <a href="index.html" class="brand-lockup mb-3">
                <img src="assets/img/logo-4skwn-dark.png" alt="Logo 4SKWN" width="28" height="28">
                <span class="brand-wordmark">4SKWN</span>
              </a>
              <p class="small text-secondary mb-4" style="max-width: 280px;">
                4SKWN adalah label streetwear kontemporer yang berfokus pada desain fungsional, siluet modern, dan estetika monokrom yang tahan waktu.
              </p>
              <div class="d-flex gap-2">
                <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Instagram 4SKWN">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="18" height="18" rx="4"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg>
                </a>
                <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="TikTok 4SKWN">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
                </a>
                <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="YouTube 4SKWN">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2" y="5" width="20" height="14" rx="3"/><polygon points="10,9 16,12 10,15"/></svg>
                </a>
              </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
              <h3 class="footer-heading">SHOP</h3>
              <ul class="footer-links">
                <li><a href="shop.html">All Products</a></li>
                <li><a href="shop.html?category=outerwear">Outerwear</a></li>
                <li><a href="shop.html?category=tops">Tops &amp; Tees</a></li>
                <li><a href="shop.html?category=bottoms">Bottoms</a></li>
                <li><a href="shop.html?category=accessories">Accessories</a></li>
              </ul>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
              <h3 class="footer-heading">BRAND</h3>
              <ul class="footer-links">
                <li><a href="about.html">About Us</a></li>
                <li><a href="lookbook.html">Lookbook</a></li>
                <li><a href="design-system.html">Design System</a></li>
                <li><a href="contact.html">Contact</a></li>
              </ul>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
              <h3 class="footer-heading">CUSTOMER CARE</h3>
              <ul class="footer-links">
                <li><a href="contact.html#faq">Shipping &amp; Returns</a></li>
                <li><a href="product.html?id=utility-hoodie#size-guide">Size Guide</a></li>
                <li><a href="contact.html#faq">FAQ</a></li>
                <li><a href="cart.html">Shopping Bag</a></li>
              </ul>
            </div>

            <div class="col-lg-2">
              <h3 class="footer-heading">NEWSLETTER</h3>
              <p class="small text-secondary mb-3">Dapatkan info rilis drop terbaru dan koleksi eksklusif 4SKWN.</p>
              <form id="skwn-newsletter-form" class="newsletter-form d-flex">
                <input type="email" class="form-control" placeholder="Email Anda" aria-label="Alamat email newsletter" required>
                <button type="submit" class="newsletter-submit-btn" aria-label="Berlangganan">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
              </form>
            </div>
          </div>

          <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
            <div>
              &copy; 2026 4SKWN. All rights reserved. <span class="text-muted ms-md-2">Frontend E-Commerce Prototype (Static HTML/CSS/JS).</span>
            </div>
            <div class="d-flex gap-4">
              <a href="about.html">Brand Ethos</a>
              <a href="design-system.html">UI Components</a>
              <a href="contact.html">Customer Support</a>
            </div>
          </div>
        </div>
      </footer>
    `;

    const nlForm = document.getElementById("skwn-newsletter-form");
    if (nlForm) {
      nlForm.addEventListener("submit", (e) => {
        e.preventDefault();
        nlForm.reset();
        showToast("Terima kasih! Email Anda terdaftar (simulasi frontend).");
      });
    }
  }

  // Global event delegation for Quick Add & Card Swatches
  function bindGlobalActions() {
    function activateCardSwatch(dot) {
      const card = dot.closest(".product-card");
      if (!card) return;
      const colorName = dot.getAttribute("data-swatch-color");
      const swatchImg = dot.getAttribute("data-swatch-img");

      card.querySelectorAll(".swatch-dot").forEach((el) => el.classList.remove("active"));
      dot.classList.add("active");

      const quickBtn = card.querySelector("[data-quick-add]");
      if (quickBtn && colorName) {
        quickBtn.setAttribute("data-quick-color", colorName);
      }

      if (swatchImg) {
        const imgEl = card.querySelector("[data-card-img]");
        if (imgEl) {
          imgEl.src = swatchImg;
          imgEl.alt = `${colorName} — 4SKWN`;
        }
      }

      if (colorName) {
        card.querySelectorAll("[data-card-link]").forEach((a) => {
          const url = new URL(a.getAttribute("href"), window.location.href);
          url.searchParams.set("color", colorName);
          a.setAttribute("href", url.pathname.split("/").pop() + url.search);
        });
      }
    }

    document.addEventListener("click", (e) => {
      const dot = e.target.closest(".product-card [data-swatch-color]");
      if (dot) {
        activateCardSwatch(dot);
        return;
      }

      const btn = e.target.closest("[data-quick-add]");
      if (btn) {
        const id = btn.getAttribute("data-quick-add");
        const color = btn.getAttribute("data-quick-color") || undefined;
        addToCart(id, { color });
      }
    });
  }

  // Expose public helpers
  window.SKWN_APP = {
    CART_STORAGE_KEY,
    ORDER_STORAGE_KEY,
    formatIDR,
    getCart,
    saveCart,
    addToCart,
    updateCartBadge,
    showToast,
    getFeatureIconSVG,
    renderProductCard
  };

  document.addEventListener("DOMContentLoaded", () => {
    renderNavbar();
    renderFooter();
    updateCartBadge();
    bindGlobalActions();
  });
})();

/**
 * 4SKWN Shopping Cart Controller
 */
(function () {
  "use strict";

  document.addEventListener("DOMContentLoaded", () => {
    const { brand } = window.SKWN_DATA;
    const { formatIDR, getCart, saveCart, showToast } = window.SKWN_APP;

    const emptyEl = document.getElementById("cart-empty-state");
    const filledEl = document.getElementById("cart-filled-state");
    const itemsListEl = document.getElementById("cart-items-list");
    const progressEl = document.getElementById("cart-shipping-progress");

    const subtotalEl = document.getElementById("cart-subtotal");
    const discountRowEl = document.getElementById("cart-discount-row");
    const discountEl = document.getElementById("cart-discount");
    const shippingEl = document.getElementById("cart-shipping");
    const totalEl = document.getElementById("cart-total");

    let promoApplied = false;

    function renderCart() {
      const cart = getCart();
      if (cart.length === 0) {
        emptyEl.classList.remove("d-none");
        filledEl.classList.add("d-none");
        return;
      }

      emptyEl.classList.add("d-none");
      filledEl.classList.remove("d-none");

      const subtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
      const remaining = Math.max(0, brand.freeShippingThreshold - subtotal);
      const progressPct = Math.min(100, Math.round((subtotal / brand.freeShippingThreshold) * 100));

      progressEl.innerHTML =
        remaining === 0
          ? `<div class="fw-semibold mb-2">Selamat! Pesanan Anda memenuhi syarat GRATIS ONGKIR ke seluruh Indonesia.</div>
             <div class="bg-light" style="height:4px;"><div class="bg-black" style="height:4px; width:100%;"></div></div>`
          : `<div class="mb-2">Tambah belanja <strong>${formatIDR(remaining)}</strong> lagi untuk mendapatkan Gratis Ongkir.</div>
             <div class="bg-light" style="height:4px;"><div class="bg-black" style="height:4px; width:${progressPct}%;"></div></div>`;

      itemsListEl.innerHTML = cart
        .map(
          (item, index) => `
          <div class="cart-item-row d-flex gap-3 gap-md-4 align-items-start">
            <a href="product.html?id=${encodeURIComponent(item.id)}" class="cart-item-thumb">
              <img src="${item.image}" alt="${item.name}">
            </a>
            <div class="flex-grow-1">
              <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                  <a href="product.html?id=${encodeURIComponent(item.id)}" class="product-card-title d-block">${item.name}</a>
                  <div class="small text-secondary mt-1">Warna: ${item.color} &middot; Ukuran: ${item.size}</div>
                </div>
                <div class="fw-semibold font-display small">${formatIDR(item.price * item.qty)}</div>
              </div>
              <div class="d-flex align-items-center justify-content-between mt-3">
                <div class="qty-control" style="height:36px;">
                  <button type="button" data-cart-dec="${index}" aria-label="Kurangi">−</button>
                  <input type="text" value="${item.qty}" readonly aria-label="Jumlah">
                  <button type="button" data-cart-inc="${index}" aria-label="Tambah">+</button>
                </div>
                <button type="button" class="btn-4skwn-link text-secondary" data-cart-remove="${index}">Hapus</button>
              </div>
            </div>
          </div>`
        )
        .join("");

      const discount = promoApplied ? Math.round(subtotal * brand.promoDiscountRate) : 0;
      const shipping = subtotal >= brand.freeShippingThreshold ? 0 : brand.shippingFlatRate;
      const total = subtotal - discount + shipping;

      subtotalEl.textContent = formatIDR(subtotal);
      if (discount > 0) {
        discountRowEl.classList.remove("d-none");
        discountEl.textContent = `-${formatIDR(discount)}`;
      } else {
        discountRowEl.classList.add("d-none");
      }
      shippingEl.textContent = shipping === 0 ? "GRATIS" : formatIDR(shipping);
      totalEl.textContent = formatIDR(total);
    }

    itemsListEl.addEventListener("click", (e) => {
      const cart = getCart();
      const decBtn = e.target.closest("[data-cart-dec]");
      const incBtn = e.target.closest("[data-cart-inc]");
      const remBtn = e.target.closest("[data-cart-remove]");

      if (decBtn) {
        const idx = parseInt(decBtn.getAttribute("data-cart-dec"), 10);
        if (cart[idx]) {
          cart[idx].qty = Math.max(1, cart[idx].qty - 1);
          saveCart(cart);
          renderCart();
        }
      } else if (incBtn) {
        const idx = parseInt(incBtn.getAttribute("data-cart-inc"), 10);
        if (cart[idx]) {
          cart[idx].qty = Math.min(20, cart[idx].qty + 1);
          saveCart(cart);
          renderCart();
        }
      } else if (remBtn) {
        const idx = parseInt(remBtn.getAttribute("data-cart-remove"), 10);
        cart.splice(idx, 1);
        saveCart(cart);
        renderCart();
        showToast("Item dihapus dari Shopping Bag");
      }
    });

    document.getElementById("cart-promo-form").addEventListener("submit", (e) => {
      e.preventDefault();
      const input = document.getElementById("cart-promo-input");
      const feedback = document.getElementById("cart-promo-feedback");
      const code = input.value.trim().toUpperCase();

      if (code === brand.promoCode) {
        promoApplied = true;
        feedback.textContent = "Kode 4SKWN10 diterapkan: Diskon 10% (simulasi).";
        feedback.className = "small mt-2 text-dark fw-medium";
      } else {
        promoApplied = false;
        feedback.textContent = "Kode tidak valid. Gunakan 4SKWN10 untuk simulasi diskon.";
        feedback.className = "small mt-2 text-danger";
      }
      renderCart();
    });

    renderCart();
  });
})();

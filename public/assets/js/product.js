/**
 * 4SKWN Product Detail Page Controller (CI4)
 */
(function () {
  "use strict";

  document.addEventListener("DOMContentLoaded", () => {
    const pdpData = window.SKWN_PDP_DATA || {};
    const productName = pdpData.productName || "4SKWN";
    const colorsMap = pdpData.colors || {};

    const mainImage = document.getElementById("pdp-main-image");
    const thumbsWrap = document.getElementById("pdp-thumbnails");
    const colorLabel = document.getElementById("pdp-selected-color-label");
    const colorWrap = document.getElementById("pdp-color-options");
    const colorInput = document.getElementById("pdp-color-input");
    const sizeWrap = document.getElementById("pdp-size-options");
    const sizeInput = document.getElementById("pdp-size-input");
    const qtyInput = document.getElementById("pdp-qty-input");
    const cartForm = document.getElementById("pdp-cart-form");

    let selectedColor = colorInput ? colorInput.value : "";

    function renderGalleryForColor(colorName) {
      const colorObj = colorsMap[colorName];
      if (!colorObj || !colorObj.gallery || colorObj.gallery.length === 0) return;
      const gallery = colorObj.gallery;

      mainImage.src = gallery[0].src;
      mainImage.alt = `${productName} (${colorName}) — 4SKWN`;

      if (gallery.length > 1) {
        thumbsWrap.classList.remove("d-none");
        thumbsWrap.innerHTML = gallery
          .map(
            (item, idx) => `
            <button type="button" class="pdp-thumb-btn ${idx === 0 ? "active" : ""}" data-thumb-src="${item.src}" data-thumb-label="${item.label}" aria-label="${item.label}">
              <img src="${item.src}" alt="${productName} ${colorName} ${item.label}">
              <span class="pdp-thumb-label">${item.label}</span>
            </button>`
          )
          .join("");
      } else {
        thumbsWrap.innerHTML = "";
        thumbsWrap.classList.add("d-none");
      }
    }

    if (thumbsWrap) {
      thumbsWrap.addEventListener("click", (e) => {
        const btn = e.target.closest("[data-thumb-src]");
        if (!btn) return;
        mainImage.src = btn.getAttribute("data-thumb-src");
        const viewLabel = btn.getAttribute("data-thumb-label") || "";
        mainImage.alt = `${productName} (${selectedColor}) ${viewLabel} — 4SKWN`;
        thumbsWrap.querySelectorAll(".pdp-thumb-btn").forEach((el) => el.classList.remove("active"));
        btn.classList.add("active");
      });
    }

    if (colorWrap) {
      colorWrap.addEventListener("click", (e) => {
        const btn = e.target.closest("[data-color-name]");
        if (!btn) return;
        selectedColor = btn.getAttribute("data-color-name");
        if (colorInput) colorInput.value = selectedColor;
        if (colorLabel) colorLabel.textContent = selectedColor;

        colorWrap.querySelectorAll(".color-option-btn").forEach((el) => {
          el.classList.toggle("active", el.getAttribute("data-color-name") === selectedColor);
        });
        renderGalleryForColor(selectedColor);
      });
    }

    if (sizeWrap) {
      sizeWrap.addEventListener("click", (e) => {
        const btn = e.target.closest("[data-size]");
        if (!btn) return;
        const sizeVal = btn.getAttribute("data-size");
        if (sizeInput) sizeInput.value = sizeVal;
        sizeWrap.querySelectorAll(".size-btn").forEach((el) => el.classList.remove("active"));
        btn.classList.add("active");
      });
    }

    const qtyMinus = document.getElementById("pdp-qty-minus");
    const qtyPlus = document.getElementById("pdp-qty-plus");
    if (qtyMinus && qtyInput) {
      qtyMinus.addEventListener("click", () => {
        qtyInput.value = Math.max(1, parseInt(qtyInput.value || 1, 10) - 1);
      });
    }
    if (qtyPlus && qtyInput) {
      qtyPlus.addEventListener("click", () => {
        qtyInput.value = Math.min(20, parseInt(qtyInput.value || 1, 10) + 1);
      });
    }

    if (cartForm) {
      cartForm.addEventListener("submit", async (e) => {
        const submitter = e.submitter;
        const isBuyNow = submitter && submitter.name === "buy_now";
        if (isBuyNow) {
          return; // Submit normal form for Buy Now redirect to /checkout
        }

        e.preventDefault();
        const addBtn = document.getElementById("pdp-add-to-cart");
        if (addBtn) addBtn.disabled = true;

        try {
          const json = await window.SKWN_APP.postFormAJAX(cartForm.action, {
            product_id: cartForm.querySelector('input[name="product_id"]').value,
            color: colorInput ? colorInput.value : "",
            size: sizeInput ? sizeInput.value : "",
            qty: qtyInput ? qtyInput.value : 1
          });

          if (json && json.ok) {
            window.SKWN_APP.updateCartBadge(json.count);
            window.SKWN_APP.showToast(json.message, json.linkHref, json.linkLabel);
          } else {
            window.SKWN_APP.showToast((json && json.message) || "Gagal menambahkan produk.");
          }
        } catch (err) {
          cartForm.submit();
        } finally {
          if (addBtn) addBtn.disabled = false;
        }
      });
    }
  });
})();

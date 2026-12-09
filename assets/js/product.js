/**
 * 4SKWN Product Detail Page Controller
 */
(function () {
  "use strict";

  document.addEventListener("DOMContentLoaded", () => {
    const { products } = window.SKWN_DATA;
    const { formatIDR, addToCart, renderProductCard, getFeatureIconSVG } = window.SKWN_APP;

    const params = new URLSearchParams(window.location.search);
    const productId = params.get("id");
    const product = products.find((p) => p.id === productId) || products[0];

    document.title = `${product.name} — 4SKWN`;
    document.getElementById("pdp-breadcrumb-name").textContent = product.name;
    document.getElementById("pdp-category").textContent = product.categoryLabel;
    document.getElementById("pdp-title").textContent = product.name;
    document.getElementById("pdp-price").textContent = formatIDR(product.price);
    document.getElementById("pdp-description").textContent = product.description;

    // Gallery & Color Selector
    const mainImage = document.getElementById("pdp-main-image");
    const thumbsWrap = document.getElementById("pdp-thumbnails");
    const colorLabel = document.getElementById("pdp-selected-color-label");
    const colorWrap = document.getElementById("pdp-color-options");

    const requestedColor = params.get("color");
    const initialColorObj =
      (product.colors || []).find((c) => c.name.toLowerCase() === (requestedColor || "").toLowerCase()) ||
      (product.colors && product.colors[0]) ||
      { name: "Obsidian Black", hex: "#0A0A0A" };

    let selectedColor = initialColorObj.name;
    let selectedColorImage = initialColorObj.image || product.image;

    function normalizeGalleryItems(rawList) {
      return (rawList || []).map((entry, idx) =>
        typeof entry === "string"
          ? { label: idx === 0 ? "Depan" : idx === 1 ? "Belakang" : `Tampilan ${idx + 1}`, src: entry }
          : entry
      );
    }

    function renderGalleryForColor(colorObj) {
      const sourceList =
        colorObj && colorObj.gallery && colorObj.gallery.length
          ? colorObj.gallery
          : colorObj && colorObj.image
          ? [{ label: "Depan", src: colorObj.image }]
          : product.gallery && product.gallery.length
          ? product.gallery
          : [product.image];

      const galleryItems = normalizeGalleryItems(sourceList);
      mainImage.src = galleryItems[0].src;
      mainImage.alt = `${product.name} (${selectedColor}) — 4SKWN`;
      selectedColorImage = galleryItems[0].src;

      if (galleryItems.length > 1) {
        thumbsWrap.classList.remove("d-none");
        thumbsWrap.innerHTML = galleryItems
          .map(
            (item, idx) => `
            <button type="button" class="pdp-thumb-btn ${idx === 0 ? "active" : ""}" data-thumb-src="${item.src}" data-thumb-label="${item.label}" aria-label="${item.label}">
              <img src="${item.src}" alt="${product.name} ${selectedColor} ${item.label}">
              <span class="pdp-thumb-label">${item.label}</span>
            </button>`
          )
          .join("");
      } else {
        thumbsWrap.innerHTML = "";
        thumbsWrap.classList.add("d-none");
      }
    }

    function activateThumb(btn) {
      mainImage.src = btn.getAttribute("data-thumb-src");
      const viewLabel = btn.getAttribute("data-thumb-label") || "";
      mainImage.alt = `${product.name} (${selectedColor}) ${viewLabel} — 4SKWN`;
      thumbsWrap.querySelectorAll(".pdp-thumb-btn").forEach((el) => el.classList.remove("active"));
      btn.classList.add("active");
    }

    thumbsWrap.addEventListener("click", (e) => {
      const btn = e.target.closest("[data-thumb-src]");
      if (btn) activateThumb(btn);
    });

    function selectColor(colorName) {
      const colorObj = (product.colors || []).find((c) => c.name === colorName) || initialColorObj;
      selectedColor = colorObj.name;
      colorLabel.textContent = selectedColor;
      colorWrap.querySelectorAll(".color-option-btn").forEach((el) => {
        el.classList.toggle("active", el.getAttribute("data-color-name") === selectedColor);
      });
      renderGalleryForColor(colorObj);
    }

    colorWrap.innerHTML = product.colors
      .map(
        (c) => `
        <button type="button" class="color-option-btn ${c.name === selectedColor ? "active" : ""}"
                style="background-color:${c.hex};"
                data-color-name="${c.name}"
                aria-label="Pilih warna ${c.name}"
                title="${c.name}"></button>`
      )
      .join("");

    colorWrap.addEventListener("click", (e) => {
      const btn = e.target.closest("[data-color-name]");
      if (btn) selectColor(btn.getAttribute("data-color-name"));
    });

    selectColor(selectedColor);

    // Size Selector
    let selectedSize = product.sizes[0] || "L";
    const sizeWrap = document.getElementById("pdp-size-options");
    sizeWrap.innerHTML = product.sizes
      .map(
        (s, idx) => `
        <button type="button" class="size-btn ${idx === 0 ? "active" : ""}" data-size="${s}">${s}</button>`
      )
      .join("");

    sizeWrap.addEventListener("click", (e) => {
      const btn = e.target.closest("[data-size]");
      if (!btn) return;
      selectedSize = btn.getAttribute("data-size");
      sizeWrap.querySelectorAll(".size-btn").forEach((el) => el.classList.remove("active"));
      btn.classList.add("active");
    });

    // Quantity Selector
    const qtyInput = document.getElementById("pdp-qty-input");
    document.getElementById("pdp-qty-minus").addEventListener("click", () => {
      qtyInput.value = Math.max(1, parseInt(qtyInput.value || 1, 10) - 1);
    });
    document.getElementById("pdp-qty-plus").addEventListener("click", () => {
      qtyInput.value = Math.min(20, parseInt(qtyInput.value || 1, 10) + 1);
    });

    // Add to Bag & Buy Now
    document.getElementById("pdp-add-to-cart").addEventListener("click", () => {
      addToCart(product.id, {
        size: selectedSize,
        color: selectedColor,
        image: selectedColorImage,
        qty: parseInt(qtyInput.value || 1, 10)
      });
    });

    document.getElementById("pdp-buy-now").addEventListener("click", () => {
      addToCart(product.id, {
        size: selectedSize,
        color: selectedColor,
        image: selectedColorImage,
        qty: parseInt(qtyInput.value || 1, 10)
      });
      window.location.href = "checkout.html";
    });

    // Features & Specs
    document.getElementById("pdp-features").innerHTML = (product.features || [])
      .map(
        (f) => `
        <div class="col-4">
          <div class="d-flex flex-column align-items-start gap-2">
            <span class="text-dark">${getFeatureIconSVG(f.icon)}</span>
            <span class="showcase-feature-label">${f.label}</span>
          </div>
        </div>`
      )
      .join("");

    document.getElementById("pdp-spec-material").innerHTML = `
      <div><strong>Material:</strong> ${product.specs.material}</div>
      <div class="mt-1"><strong>Potongan:</strong> ${product.specs.fit}</div>
    `;
    document.getElementById("pdp-spec-care").innerHTML = `
      <div><strong>Perawatan:</strong> ${product.specs.care}</div>
      <div class="mt-1"><strong>Pengiriman:</strong> Gratis ongkir untuk pembelian di atas Rp 750.000 (simulasi prototype).</div>
    `;

    // Related Products
    const related = products.filter((p) => p.id !== product.id).slice(0, 4);
    document.getElementById("pdp-related-grid").innerHTML = related
      .map((p) => renderProductCard(p, { colClass: "col-6 col-md-4 col-lg-3" }))
      .join("");
  });
})();

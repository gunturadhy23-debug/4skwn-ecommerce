/**
 * 4SKWN Checkout Prototype Controller
 */
(function () {
  "use strict";

  document.addEventListener("DOMContentLoaded", () => {
    const { brand } = window.SKWN_DATA;
    const { formatIDR, getCart, saveCart, ORDER_STORAGE_KEY } = window.SKWN_APP;

    const form = document.getElementById("checkout-form");
    const emptyGuard = document.getElementById("checkout-empty-guard");
    const previewEl = document.getElementById("checkout-items-preview");
    const subtotalEl = document.getElementById("co-subtotal");
    const shippingEl = document.getElementById("co-shipping");
    const totalEl = document.getElementById("co-total");
    const regularRateEl = document.getElementById("co-regular-rate");

    const cart = getCart();
    if (cart.length === 0) {
      form.classList.add("d-none");
      emptyGuard.classList.remove("d-none");
      return;
    }

    const subtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
    const regularCost = subtotal >= brand.freeShippingThreshold ? 0 : brand.shippingFlatRate;
    regularRateEl.textContent = regularCost === 0 ? "GRATIS" : formatIDR(regularCost);

    previewEl.innerHTML = cart
      .map(
        (item) => `
        <div class="d-flex justify-content-between align-items-center gap-3 small">
          <div class="d-flex align-items-center gap-3">
            <img src="${item.image}" alt="${item.name}" style="width:48px; height:54px; object-fit:contain; background:#fff; padding:4px;">
            <div>
              <div class="fw-semibold font-display">${item.name}</div>
              <div class="text-secondary">${item.color} / ${item.size} &times; ${item.qty}</div>
            </div>
          </div>
          <div class="fw-semibold">${formatIDR(item.price * item.qty)}</div>
        </div>`
      )
      .join("");

    function updateTotals() {
      const selectedShip = form.querySelector('input[name="shippingMethod"]:checked').value;
      const shipCost = selectedShip === "express" ? 65000 : regularCost;
      const total = subtotal + shipCost;

      subtotalEl.textContent = formatIDR(subtotal);
      shippingEl.textContent = shipCost === 0 ? "GRATIS" : formatIDR(shipCost);
      totalEl.textContent = formatIDR(total);
      return { shipCost, total };
    }

    form.querySelectorAll('input[name="shippingMethod"]').forEach((radio) => {
      radio.addEventListener("change", updateTotals);
    });

    updateTotals();

    form.addEventListener("submit", (e) => {
      e.preventDefault();
      if (!form.checkValidity()) {
        form.classList.add("was-validated");
        return;
      }

      const { shipCost, total } = updateTotals();
      const paymentMethod = form.querySelector('input[name="paymentMethod"]:checked').value;
      const orderId = "4SKWN-2026-" + Math.floor(1000 + Math.random() * 9000);

      const simulatedOrder = {
        orderId,
        date: new Date().toLocaleDateString("id-ID", {
          day: "2-digit",
          month: "long",
          year: "numeric"
        }),
        customer: {
          name: document.getElementById("co-name").value.trim(),
          email: document.getElementById("co-email").value.trim(),
          phone: document.getElementById("co-phone").value.trim(),
          address: document.getElementById("co-address").value.trim(),
          city: document.getElementById("co-city").value.trim(),
          postal: document.getElementById("co-postal").value.trim()
        },
        paymentMethod,
        shippingCost: shipCost,
        total,
        items: cart
      };

      try {
        localStorage.setItem(ORDER_STORAGE_KEY, JSON.stringify(simulatedOrder));
      } catch (err) {
        // Ignore storage restrictions
      }

      saveCart([]);
      window.location.href = "order-confirmation.html";
    });
  });
})();

/**
 * 4SKWN Simulated Order Confirmation Controller
 */
(function () {
  "use strict";

  document.addEventListener("DOMContentLoaded", () => {
    const { formatIDR, ORDER_STORAGE_KEY } = window.SKWN_APP;

    let order = null;
    try {
      const raw = localStorage.getItem(ORDER_STORAGE_KEY);
      order = raw ? JSON.parse(raw) : null;
    } catch (e) {
      order = null;
    }

    // Graceful preview fallback if accessed directly without prior checkout
    if (!order) {
      order = {
        orderId: "4SKWN-2026-DEMO",
        date: new Date().toLocaleDateString("id-ID", {
          day: "2-digit",
          month: "long",
          year: "numeric"
        }),
        customer: {
          name: "Pengunjung Prototype",
          email: "demo@4skwn.example",
          phone: "0812-0000-0000",
          address: "Jl. Senopati No. 48",
          city: "Jakarta Selatan",
          postal: "12190"
        },
        paymentMethod: "Virtual Account (Simulasi)",
        shippingCost: 0,
        total: 899000,
        items: [
          {
            name: "UTILITY HOODIE",
            color: "Obsidian Black",
            size: "L",
            qty: 1,
            price: 899000
          }
        ]
      };
    }

    document.getElementById("conf-order-id").textContent = order.orderId;
    document.getElementById("conf-order-date").textContent = order.date;
    document.getElementById("conf-payment-method").textContent = order.paymentMethod;

    document.getElementById("conf-shipping-info").innerHTML = `
      <div class="fw-semibold text-dark">${order.customer.name}</div>
      <div>${order.customer.address}</div>
      <div>${order.customer.city}, ${order.customer.postal}</div>
      <div class="mt-1">${order.customer.phone} &middot; ${order.customer.email}</div>
    `;

    document.getElementById("conf-items-list").innerHTML =
      order.items
        .map(
          (item) => `
          <div class="d-flex justify-content-between mb-2">
            <span>${item.name} (${item.color}, ${item.size}) &times; ${item.qty}</span>
            <span>${formatIDR(item.price * item.qty)}</span>
          </div>`
        )
        .join("") +
      `<div class="d-flex justify-content-between text-secondary">
        <span>Ongkos Kirim</span>
        <span>${order.shippingCost === 0 ? "GRATIS" : formatIDR(order.shippingCost)}</span>
      </div>`;

    document.getElementById("conf-total").textContent = formatIDR(order.total);
  });
})();

/**
 * 4SKWN Shared UI Interactions, CSRF Helpers & AJAX Cart Actions
 * CodeIgniter 4 + Bootstrap 5
 */
(function () {
  "use strict";

  function formatIDR(amount) {
    return "Rp " + Number(amount || 0).toLocaleString("id-ID");
  }

  function getCsrf() {
    const nameMeta = document.querySelector('meta[name="csrf-token-name"]');
    const hashMeta = document.querySelector('meta[name="csrf-token-hash"]');
    return {
      name: nameMeta ? nameMeta.getAttribute("content") : "csrf_test_name",
      hash: hashMeta ? hashMeta.getAttribute("content") : ""
    };
  }

  function refreshCsrf(name, hash) {
    if (!hash) return;
    const hashMeta = document.querySelector('meta[name="csrf-token-hash"]');
    if (hashMeta) {
      hashMeta.setAttribute("content", hash);
    }
    if (name) {
      document.querySelectorAll(`input[name="${name}"]`).forEach((input) => {
        input.value = hash;
      });
    }
  }

  function updateCartBadge(count) {
    const total = Number(count || 0);
    document.querySelectorAll("[data-cart-count]").forEach((el) => {
      el.textContent = total;
      if (total > 0) {
        el.classList.remove("d-none");
      } else {
        el.classList.add("d-none");
      }
    });
  }

  function showToast(message, linkHref = "", linkLabel = "") {
    if (!message) return;
    let toast = document.getElementById("skwn-toast");
    if (!toast) {
      toast = document.createElement("div");
      toast.id = "skwn-toast";
      toast.className = "skwn-toast";
      toast.setAttribute("role", "status");
      toast.setAttribute("aria-live", "polite");
      document.body.appendChild(toast);
    }

    toast.textContent = "";
    const msgSpan = document.createElement("span");
    msgSpan.textContent = message;
    toast.appendChild(msgSpan);

    if (linkHref && linkLabel) {
      const link = document.createElement("a");
      link.href = linkHref;
      link.className = "text-white text-decoration-underline";
      link.textContent = linkLabel;
      toast.appendChild(link);
    }

    toast.classList.add("is-visible");

    clearTimeout(window.__skwnToastTimer);
    window.__skwnToastTimer = setTimeout(() => {
      toast.classList.remove("is-visible");
    }, 3200);
  }

  async function postFormAJAX(url, dataObj) {
    const csrf = getCsrf();
    const body = new FormData();
    Object.keys(dataObj).forEach((key) => {
      if (dataObj[key] !== undefined && dataObj[key] !== null) {
        body.append(key, String(dataObj[key]));
      }
    });
    if (csrf.name && csrf.hash) {
      body.append(csrf.name, csrf.hash);
    }

    const res = await fetch(url, {
      method: "POST",
      headers: {
        "X-Requested-With": "XMLHttpRequest",
        "X-CSRF-TOKEN": csrf.hash
      },
      body
    });

    const json = await res.json();
    if (json && json.csrfHash) {
      refreshCsrf(json.csrfName || csrf.name, json.csrfHash);
    }
    return json;
  }

  function initNavbarInteractions() {
    const navEl = document.querySelector(".navbar-4skwn");
    if (navEl) {
      window.addEventListener("scroll", () => {
        if (window.scrollY > 12) {
          navEl.classList.add("is-scrolled");
        } else {
          navEl.classList.remove("is-scrolled");
        }
      });
    }

    const searchBar = document.getElementById("skwn-search-bar");
    const searchInput = document.getElementById("skwn-global-search-input");
    const closeBtn = document.getElementById("skwn-close-search");

    if (searchBar && searchInput) {
      document.querySelectorAll("[data-open-search]").forEach((btn) => {
        btn.addEventListener("click", () => {
          searchBar.classList.add("is-open");
          searchBar.setAttribute("aria-hidden", "false");
          setTimeout(() => searchInput.focus(), 180);
        });
      });

      if (closeBtn) {
        closeBtn.addEventListener("click", () => {
          searchBar.classList.remove("is-open");
          searchBar.setAttribute("aria-hidden", "true");
        });
      }
    }

    const nlForm = document.getElementById("skwn-newsletter-form");
    if (nlForm) {
      nlForm.addEventListener("submit", async (e) => {
        const newsletterUrl = document.body.getAttribute("data-newsletter-url");
        const emailInput = nlForm.querySelector('input[name="email"]');
        if (!newsletterUrl || !emailInput) return;

        e.preventDefault();
        try {
          const json = await postFormAJAX(newsletterUrl, { email: emailInput.value });
          if (json && json.ok) {
            nlForm.reset();
          }
          showToast((json && json.message) || "Terima kasih telah berlangganan.");
        } catch (err) {
          nlForm.submit();
        }
      });
    }
  }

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
          const baseHref = a.getAttribute("data-base-href") || a.getAttribute("href");
          const url = new URL(baseHref, window.location.href);
          url.searchParams.set("color", colorName);
          a.setAttribute("href", url.toString());
        });
      }
    }

    document.addEventListener("click", async (e) => {
      const dot = e.target.closest(".product-card [data-swatch-color]");
      if (dot) {
        activateCardSwatch(dot);
        return;
      }

      const btn = e.target.closest("[data-quick-add]");
      if (btn) {
        const id = btn.getAttribute("data-quick-add");
        const color = btn.getAttribute("data-quick-color") || "";
        const cartAddUrl = document.body.getAttribute("data-cart-add-url");
        if (!id || !cartAddUrl) return;

        btn.disabled = true;
        try {
          const json = await postFormAJAX(cartAddUrl, {
            product_id: id,
            color: color,
            qty: 1
          });
          if (json && json.ok) {
            updateCartBadge(json.count);
            showToast(json.message, json.linkHref, json.linkLabel);
          } else {
            showToast((json && json.message) || "Gagal menambahkan produk.");
          }
        } catch (err) {
          showToast("Terjadi gangguan saat menambahkan ke keranjang.");
        } finally {
          btn.disabled = false;
        }
      }
    });
  }

  window.SKWN_APP = {
    formatIDR,
    getCsrf,
    refreshCsrf,
    updateCartBadge,
    showToast,
    postFormAJAX
  };

  document.addEventListener("DOMContentLoaded", () => {
    initNavbarInteractions();
    bindGlobalActions();

    const flashMsg = document.body.getAttribute("data-flash-toast");
    if (flashMsg) {
      const href = document.body.getAttribute("data-flash-link-href") || "";
      const label = document.body.getAttribute("data-flash-link-label") || "";
      showToast(flashMsg, href, label);
    }
  });
})();

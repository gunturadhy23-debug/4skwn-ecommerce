/**
 * 4SKWN Shop / Catalog Controller
 */
(function () {
  "use strict";

  document.addEventListener("DOMContentLoaded", () => {
    const { products } = window.SKWN_DATA;
    const { renderProductCard } = window.SKWN_APP;

    const gridEl = document.getElementById("shop-products-grid");
    const emptyEl = document.getElementById("shop-empty-state");
    const countEl = document.getElementById("shop-result-count");
    const searchInput = document.getElementById("shop-search-input");
    const sortSelect = document.getElementById("shop-sort-select");
    const filterButtons = document.querySelectorAll("#shop-category-filters [data-category]");

    const params = new URLSearchParams(window.location.search);
    let activeCategory = (params.get("category") || "all").toLowerCase();
    let searchQuery = params.get("q") || "";
    let sortBy = "featured";

    if (searchQuery) {
      searchInput.value = searchQuery;
    }

    function syncFilterButtons() {
      filterButtons.forEach((btn) => {
        const cat = btn.getAttribute("data-category");
        btn.classList.toggle("active", cat === activeCategory);
      });
    }

    function applyFilters() {
      let list = [...products];

      if (activeCategory !== "all") {
        list = list.filter((p) => p.category === activeCategory);
      }

      const q = searchQuery.trim().toLowerCase();
      if (q) {
        list = list.filter(
          (p) =>
            p.name.toLowerCase().includes(q) ||
            p.categoryLabel.toLowerCase().includes(q) ||
            p.description.toLowerCase().includes(q)
        );
      }

      if (sortBy === "price-asc") {
        list.sort((a, b) => a.price - b.price);
      } else if (sortBy === "price-desc") {
        list.sort((a, b) => b.price - a.price);
      } else if (sortBy === "name-asc") {
        list.sort((a, b) => a.name.localeCompare(b.name));
      }

      countEl.textContent = `Menampilkan ${list.length} produk`;

      if (list.length === 0) {
        gridEl.innerHTML = "";
        emptyEl.classList.remove("d-none");
      } else {
        emptyEl.classList.add("d-none");
        gridEl.innerHTML = list
          .map((p) => renderProductCard(p, { colClass: "col-6 col-md-4 col-lg-3" }))
          .join("");
      }
    }

    filterButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        activeCategory = btn.getAttribute("data-category");
        syncFilterButtons();
        applyFilters();
      });
    });

    searchInput.addEventListener("input", (e) => {
      searchQuery = e.target.value;
      applyFilters();
    });

    sortSelect.addEventListener("change", (e) => {
      sortBy = e.target.value;
      applyFilters();
    });

    document.getElementById("shop-reset-btn").addEventListener("click", () => {
      activeCategory = "all";
      searchQuery = "";
      sortBy = "featured";
      searchInput.value = "";
      sortSelect.value = "featured";
      syncFilterButtons();
      applyFilters();
    });

    syncFilterButtons();
    applyFilters();
  });
})();

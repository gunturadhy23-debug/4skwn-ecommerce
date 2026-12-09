/**
 * 4SKWN Homepage Controller
 */
(function () {
  "use strict";

  document.addEventListener("DOMContentLoaded", () => {
    const { heroSlides, products, lookbook } = window.SKWN_DATA;
    const { formatIDR, renderProductCard, getFeatureIconSVG } = window.SKWN_APP;

    // 1. Hero Slider
    let heroIndex = 0;
    const heroEyebrow = document.getElementById("hero-eyebrow");
    const heroTitle = document.getElementById("hero-title");
    const heroDesc = document.getElementById("hero-desc");
    const heroCtaPrimary = document.getElementById("hero-cta-primary");
    const heroCtaSecondary = document.getElementById("hero-cta-secondary");
    const heroImage = document.getElementById("hero-image");
    const heroCurrent = document.getElementById("hero-counter-current");
    const heroTotal = document.getElementById("hero-counter-total");

    function updateHeroSlide(idx) {
      const slide = heroSlides[idx];
      if (!slide) return;
      heroEyebrow.textContent = slide.eyebrow;
      heroTitle.innerHTML = slide.title;
      heroDesc.textContent = slide.description;
      heroCtaPrimary.textContent = slide.ctaPrimaryText;
      heroCtaPrimary.href = slide.ctaPrimaryHref;
      heroCtaSecondary.querySelector("span").textContent = slide.ctaSecondaryText;
      heroCtaSecondary.href = slide.ctaSecondaryHref;
      heroImage.src = slide.image;
      heroImage.alt = slide.imageAlt;
      heroCurrent.textContent = String(idx + 1).padStart(2, "0");
      heroTotal.textContent = String(heroSlides.length).padStart(2, "0");
    }

    document.getElementById("hero-prev").addEventListener("click", () => {
      heroIndex = (heroIndex - 1 + heroSlides.length) % heroSlides.length;
      updateHeroSlide(heroIndex);
    });

    document.getElementById("hero-next").addEventListener("click", () => {
      heroIndex = (heroIndex + 1) % heroSlides.length;
      updateHeroSlide(heroIndex);
    });

    updateHeroSlide(0);

    // 2. Featured Products Grid (4 columns)
    const featuredGrid = document.getElementById("featured-products-grid");
    const featuredProducts = products.filter((p) => p.featured).slice(0, 4);
    featuredGrid.innerHTML = featuredProducts
      .map((p) => renderProductCard(p, { colClass: "col-6 col-md-6 col-lg-3" }))
      .join("");

    // 3. Product Showcase Switcher
    const showcaseProducts = products.filter((p) => p.showcase);
    let showcaseIdx = 0;

    const showcaseTitle = document.getElementById("showcase-title");
    const showcasePrice = document.getElementById("showcase-price");
    const showcaseDesc = document.getElementById("showcase-desc");
    const showcaseCta = document.getElementById("showcase-cta");
    const showcaseImg = document.getElementById("showcase-image");
    const showcaseFeatures = document.getElementById("showcase-features");
    const showcaseCurrent = document.getElementById("showcase-current");
    const showcaseTotal = document.getElementById("showcase-total");

    function updateShowcase(idx) {
      const item = showcaseProducts[idx];
      if (!item) return;
      showcaseTitle.textContent = item.name;
      showcasePrice.textContent = formatIDR(item.price);
      showcaseDesc.textContent = item.description;
      showcaseCta.href = `product.html?id=${encodeURIComponent(item.id)}`;
      showcaseImg.src = item.image;
      showcaseImg.alt = `${item.name} — 4SKWN`;
      showcaseCurrent.textContent = String(idx + 1).padStart(2, "0");
      showcaseTotal.textContent = String(showcaseProducts.length).padStart(2, "0");

      showcaseFeatures.innerHTML = item.features
        .map(
          (f) => `
          <div class="showcase-feature-item">
            <span class="showcase-feature-icon">${getFeatureIconSVG(f.icon)}</span>
            <span class="showcase-feature-label">${f.label}</span>
          </div>`
        )
        .join("");
    }

    document.getElementById("showcase-prev").addEventListener("click", () => {
      showcaseIdx = (showcaseIdx - 1 + showcaseProducts.length) % showcaseProducts.length;
      updateShowcase(showcaseIdx);
    });

    document.getElementById("showcase-next").addEventListener("click", () => {
      showcaseIdx = (showcaseIdx + 1) % showcaseProducts.length;
      updateShowcase(showcaseIdx);
    });

    updateShowcase(0);

    // 4. Home Lookbook Grid (4 columns)
    const lookbookGrid = document.getElementById("home-lookbook-grid");
    lookbookGrid.innerHTML = lookbook
      .slice(0, 4)
      .map(
        (look) => `
        <div class="col-6 col-lg-3">
          <a href="lookbook.html#${look.id}" class="lookbook-card">
            <img src="${look.image}" alt="${look.title}" loading="lazy">
            <div class="lookbook-caption">
              <div class="small fw-semibold text-uppercase" style="letter-spacing:0.12em;">${look.title}</div>
            </div>
          </a>
        </div>`
      )
      .join("");

    // 5. New Arrivals Grid (5 columns on desktop)
    const arrivalsGrid = document.getElementById("new-arrivals-grid");
    const newArrivals = products.filter((p) => p.newArrival).slice(0, 5);
    arrivalsGrid.innerHTML = newArrivals
      .map((p) => renderProductCard(p, { colClass: "col-6 col-md-4 col-lg-5th" }))
      .join("");
  });
})();

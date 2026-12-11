/**
 * 4SKWN Homepage Slider & Showcase Controller (CI4)
 */
(function () {
  "use strict";

  document.addEventListener("DOMContentLoaded", () => {
    const data = window.SKWN_HOME_DATA || {};
    const heroSlides = data.heroSlides || [];
    const showcaseProducts = data.showcaseProducts || [];

    // 1. Hero Slider
    if (heroSlides.length > 0) {
      let heroIndex = 0;
      const heroEyebrow = document.getElementById("hero-eyebrow");
      const heroTitle = document.getElementById("hero-title");
      const heroDesc = document.getElementById("hero-desc");
      const heroCtaPrimary = document.getElementById("hero-cta-primary");
      const heroCtaSecondary = document.getElementById("hero-cta-secondary");
      const heroImage = document.getElementById("hero-image");
      const heroVideo = document.getElementById("hero-video");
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

        if (slide.mediaType === "video" && heroVideo) {
          if (heroImage) heroImage.classList.add("d-none");
          heroVideo.classList.remove("d-none");
          if (slide.poster) heroVideo.poster = slide.poster;
          if (slide.video && heroVideo.getAttribute("src") !== slide.video) {
            heroVideo.src = slide.video;
          }
          heroVideo.play().catch(() => {});
        } else {
          if (heroVideo) {
            heroVideo.pause();
            heroVideo.classList.add("d-none");
          }
          if (heroImage) {
            heroImage.classList.remove("d-none");
            heroImage.src = slide.image;
            heroImage.alt = slide.imageAlt;
          }
        }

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
    }

    // 2. Product Showcase Switcher
    if (showcaseProducts.length > 0) {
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
        showcasePrice.textContent = item.priceFormatted;
        showcaseDesc.textContent = item.description;
        showcaseCta.href = item.url;
        showcaseImg.src = item.image;
        showcaseImg.alt = `${item.name} — 4SKWN`;
        showcaseCurrent.textContent = String(idx + 1).padStart(2, "0");
        showcaseTotal.textContent = String(showcaseProducts.length).padStart(2, "0");

        showcaseFeatures.innerHTML = (item.features || [])
          .map(
            (f) => `
            <div class="showcase-feature-item">
              <span class="showcase-feature-icon">${f.svg}</span>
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
    }
  });
})();

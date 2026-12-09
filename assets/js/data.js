/**
 * 4SKWN Static Product Catalog, Lookbook & Showcase Data
 * All paths are relative for static hosting compatibility.
 */
window.SKWN_DATA = {
  brand: {
    name: "4SKWN",
    tagline: "Modern Streetwear Fashion",
    freeShippingThreshold: 750000,
    shippingFlatRate: 35000,
    promoCode: "4SKWN10",
    promoDiscountRate: 0.1
  },

  heroSlides: [
    {
      eyebrow: "NEW COLLECTION 2026",
      title: "DESIGNED<br>FOR THE<br>UNDEFINED.",
      description:
        "Minimalist monochrome streetwear engineered for urban movement. Clean silhouettes, technical fabrics, built for daily expression.",
      ctaPrimaryText: "SHOP NOW",
      ctaPrimaryHref: "shop.html",
      ctaSecondaryText: "VIEW COLLECTION",
      ctaSecondaryHref: "lookbook.html",
      image: "assets/img/hero/hero-1.webp",
      imageAlt: "Model 4SKWN mengenakan Utility Shell Jacket hitam dan topi teknis"
    },
    {
      eyebrow: "DROP 02 — MONOLITH SERIES",
      title: "SHARP FORM.<br>RAW URBAN<br>UTILITY.",
      description:
        "Siluet boxy dengan material heavyweight pilihan. Dirancang untuk generasi muda yang mengutamakan fungsi dan estetika tegas.",
      ctaPrimaryText: "SHOP NOW",
      ctaPrimaryHref: "shop.html?category=outerwear",
      ctaSecondaryText: "VIEW COLLECTION",
      ctaSecondaryHref: "lookbook.html",
      image: "assets/img/hero/hero-2.webp",
      imageAlt: "Model 4SKWN mengenakan Boxy Hoodie charcoal dan tas selempang teknis"
    }
  ],

  products: [
    {
      id: "utility-hoodie",
      name: "UTILITY HOODIE",
      category: "outerwear",
      categoryLabel: "Outerwear",
      price: 899000,
      featured: true,
      newArrival: false,
      showcase: true,
      image: "assets/img/products/prod-utility-hoodie-black-front.webp",
      gallery: [
        { label: "Depan", src: "assets/img/products/prod-utility-hoodie-black-front.webp" },
        { label: "Belakang", src: "assets/img/products/prod-utility-hoodie-black-back.webp" }
      ],
      colors: [
        {
          name: "Obsidian Black",
          hex: "#1C1C1E",
          image: "assets/img/products/prod-utility-hoodie-black-front.webp",
          gallery: [
            { label: "Depan", src: "assets/img/products/prod-utility-hoodie-black-front.webp" },
            { label: "Belakang", src: "assets/img/products/prod-utility-hoodie-black-back.webp" }
          ]
        },
        {
          name: "Slate Gray",
          hex: "#525860",
          image: "assets/img/products/prod-utility-hoodie-gray-front.webp",
          gallery: [
            { label: "Depan", src: "assets/img/products/prod-utility-hoodie-gray-front.webp" },
            { label: "Belakang", src: "assets/img/products/prod-utility-hoodie-gray-back.webp" }
          ]
        }
      ],
      sizes: ["S", "M", "L", "XL"],
      description:
        "Detail teknis berpadu dengan estetika minimalis. Material tahan cipratan air, kompartemen multi-saku, dan potongan adjustable untuk mobilitas urban harian.",
      features: [
        { icon: "water", label: "WATER<br>RESISTANT" },
        { icon: "pocket", label: "MULTI<br>POCKETS" },
        { icon: "fit", label: "ADJUSTABLE<br>FIT" }
      ],
      specs: {
        material: "100% Technical Nylon Ripstop (240 GSM)",
        fit: "Relaxed Boxy Fit",
        care: "Cuci dingin dengan putaran lembut, jangan disetrika langsung"
      }
    },
    {
      id: "oversized-tshirt",
      name: "OVERSIZED T-SHIRT",
      category: "tops",
      categoryLabel: "Tops",
      price: 349000,
      featured: true,
      newArrival: true,
      showcase: false,
      image: "assets/img/products/prod-oversized-tee.webp",
      gallery: [
        { label: "Depan", src: "assets/img/products/prod-oversized-tee.webp" },
        { label: "Belakang", src: "assets/img/products/prod-oversized-tee-ash-back.webp" }
      ],
      colors: [
        {
          name: "Heather Ash",
          hex: "#9CA3AF",
          image: "assets/img/products/prod-oversized-tee.webp",
          gallery: [
            { label: "Depan", src: "assets/img/products/prod-oversized-tee.webp" },
            { label: "Belakang", src: "assets/img/products/prod-oversized-tee-ash-back.webp" }
          ]
        },
        {
          name: "Obsidian Black",
          hex: "#1C1C1E",
          image: "assets/img/products/prod-oversized-tee-black-front.webp",
          gallery: [
            { label: "Depan", src: "assets/img/products/prod-oversized-tee-black-front.webp" },
            { label: "Belakang", src: "assets/img/products/prod-oversized-tee-black-back.webp" }
          ]
        },
        {
          name: "Chalk White",
          hex: "#E6E2D8",
          image: "assets/img/products/prod-oversized-tee-white-front.webp",
          gallery: [
            { label: "Depan", src: "assets/img/products/prod-oversized-tee-white-front.webp" },
            { label: "Belakang", src: "assets/img/products/prod-oversized-tee-white-back.webp" }
          ]
        }
      ],
      sizes: ["S", "M", "L", "XL"],
      description:
        "Kaos oversized dengan bahan katun combed heavyweight 280 GSM. Kerah rib tebal yang tidak mudah melar dengan drop-shoulder silhouette khas 4SKWN.",
      features: [
        { icon: "fabric", label: "280 GSM<br>HEAVY COTTON" },
        { icon: "fit", label: "BOXY DROP<br>SHOULDER" },
        { icon: "stitch", label: "REINFORCED<br>COLLAR" }
      ],
      specs: {
        material: "100% Heavyweight Combed Cotton (280 GSM)",
        fit: "Boxy Oversized",
        care: "Cuci terbalik dengan air dingin"
      }
    },
    {
      id: "cargo-pants",
      name: "CARGO PANTS",
      category: "bottoms",
      categoryLabel: "Bottoms",
      price: 749000,
      featured: true,
      newArrival: true,
      showcase: true,
      image: "assets/img/products/prod-cargo-pants-black-front.webp",
      gallery: [
        { label: "Depan", src: "assets/img/products/prod-cargo-pants-black-front.webp" },
        { label: "Belakang", src: "assets/img/products/prod-cargo-pants-black-back.webp" }
      ],
      colors: [
        {
          name: "Obsidian Black",
          hex: "#1C1C1E",
          image: "assets/img/products/prod-cargo-pants-black-front.webp",
          gallery: [
            { label: "Depan", src: "assets/img/products/prod-cargo-pants-black-front.webp" },
            { label: "Belakang", src: "assets/img/products/prod-cargo-pants-black-back.webp" }
          ]
        },
        {
          name: "Charcoal",
          hex: "#45484C",
          image: "assets/img/products/prod-cargo-pants-charcoal-front.webp",
          gallery: [
            { label: "Depan", src: "assets/img/products/prod-cargo-pants-charcoal-front.webp" },
            { label: "Belakang", src: "assets/img/products/prod-cargo-pants-charcoal-back.webp" }
          ]
        }
      ],
      sizes: ["S", "M", "L", "XL"],
      description:
        "Celana kargo teknis potongan wide-straight dengan 6 saku fungsional dan tali serut pengatur di bagian pergelangan kaki.",
      features: [
        { icon: "pocket", label: "6 UTILITY<br>POCKETS" },
        { icon: "fit", label: "DRAWCORD<br>ANKLE HEM" },
        { icon: "fabric", label: "COTTON NYLON<br>TWILL" }
      ],
      specs: {
        material: "65% Cotton / 35% Nylon Technical Twill",
        fit: "Relaxed Wide Straight",
        care: "Cuci mesin suhu rendah, jemur di tempat teduh"
      }
    },
    {
      id: "tech-cap",
      name: "TECH CAP",
      category: "accessories",
      categoryLabel: "Accessories",
      price: 249000,
      featured: true,
      newArrival: false,
      showcase: false,
      image: "assets/img/products/prod-tech-cap-black-front.webp",
      gallery: [
        { label: "Depan", src: "assets/img/products/prod-tech-cap-black-front.webp" },
        { label: "Belakang", src: "assets/img/products/prod-tech-cap-black-back.webp" }
      ],
      colors: [
        {
          name: "Obsidian Black",
          hex: "#1C1C1E",
          image: "assets/img/products/prod-tech-cap-black-front.webp",
          gallery: [
            { label: "Depan", src: "assets/img/products/prod-tech-cap-black-front.webp" },
            { label: "Belakang", src: "assets/img/products/prod-tech-cap-black-back.webp" }
          ]
        },
        {
          name: "Concrete Gray",
          hex: "#7A7D80",
          image: "assets/img/products/prod-tech-cap-gray-front.webp",
          gallery: [
            { label: "Depan", src: "assets/img/products/prod-tech-cap-gray-front.webp" },
            { label: "Belakang", src: "assets/img/products/prod-tech-cap-gray-back.webp" }
          ]
        }
      ],
      sizes: ["ONE SIZE"],
      description:
        "Topi 6-panel berbahan nilon matte ringan dengan konstruksi unstructured dan strap pengatur belakang minimalis.",
      features: [
        { icon: "water", label: "QUICK-DRY<br>NYLON" },
        { icon: "fit", label: "ADJUSTABLE<br>BACK STRAP" },
        { icon: "fabric", label: "BREATHABLE<br>EYELET" }
      ],
      specs: {
        material: "100% Matte Taslan Nylon",
        fit: "Unstructured 6-Panel (One Size)",
        care: "Bersihkan manual dengan kain lembap"
      }
    },
    {
      id: "tech-cargo-jacket",
      name: "TECH CARGO JACKET",
      category: "outerwear",
      categoryLabel: "Outerwear",
      price: 1199000,
      featured: false,
      newArrival: true,
      showcase: true,
      image: "assets/img/products/prod-cargo-jacket-black-front.webp",
      gallery: [
        { label: "Depan", src: "assets/img/products/prod-cargo-jacket-black-front.webp" },
        { label: "Belakang", src: "assets/img/products/prod-cargo-jacket-black-back.webp" }
      ],
      colors: [
        {
          name: "Obsidian Black",
          hex: "#1C1C1E",
          image: "assets/img/products/prod-cargo-jacket-black-front.webp",
          gallery: [
            { label: "Depan", src: "assets/img/products/prod-cargo-jacket-black-front.webp" },
            { label: "Belakang", src: "assets/img/products/prod-cargo-jacket-black-back.webp" }
          ]
        },
        {
          name: "Ash Gray",
          hex: "#585E66",
          image: "assets/img/products/prod-cargo-jacket-gray-front.webp",
          gallery: [
            { label: "Depan", src: "assets/img/products/prod-cargo-jacket-gray-front.webp" },
            { label: "Belakang", src: "assets/img/products/prod-cargo-jacket-gray-back.webp" }
          ]
        }
      ],
      sizes: ["S", "M", "L", "XL"],
      description:
        "Jaket shell utilitas dengan storm-flap tersembunyi, dua saku dada berkapasitas besar, dan lapisan tahan angin untuk cuaca kota yang dinamis.",
      features: [
        { icon: "water", label: "WIND & WATER<br>SHIELD" },
        { icon: "pocket", label: "DUAL CHEST<br>CARGO" },
        { icon: "fit", label: "CONCEALED<br>ZIPPER" }
      ],
      specs: {
        material: "3-Layer Matte Technical Shell",
        fit: "Structured Boxy Outerwear",
        care: "Lap bersih atau cuci dingin tanpa pelembut"
      }
    },
    {
      id: "bucket-hat",
      name: "TECH BUCKET HAT",
      category: "accessories",
      categoryLabel: "Accessories",
      price: 279000,
      featured: false,
      newArrival: true,
      showcase: false,
      image: "assets/img/products/prod-bucket-hat-black.webp",
      gallery: [
        "assets/img/products/prod-bucket-hat-black.webp"
      ],
      colors: [
        {
          name: "Obsidian Black",
          hex: "#1C1C1E",
          image: "assets/img/products/prod-bucket-hat-black.webp",
          gallery: [
            "assets/img/products/prod-bucket-hat-black.webp"
          ]
        },
        {
          name: "Stone",
          hex: "#C8C5BD",
          image: "assets/img/products/prod-bucket-hat-stone.webp",
          gallery: [
            "assets/img/products/prod-bucket-hat-stone.webp"
          ]
        }
      ],
      sizes: ["M", "L"],
      description:
        "Bucket hat minimalis dengan brim terstruktur dan jahitan tonal presisi. Mudah dilipat dan dibawa dalam aktivitas harian.",
      features: [
        { icon: "water", label: "WATER<br>REPELLENT" },
        { icon: "fabric", label: "PACKABLE<br>DESIGN" },
        { icon: "stitch", label: "TONAL<br>STITCHING" }
      ],
      specs: {
        material: "Water-Repellent Crinkle Nylon",
        fit: "Medium Brim Profile",
        care: "Cuci tangan dengan air dingin"
      }
    },
    {
      id: "shoulder-bag",
      name: "UTILITY SHOULDER BAG",
      category: "accessories",
      categoryLabel: "Accessories",
      price: 499000,
      featured: false,
      newArrival: true,
      showcase: false,
      image: "assets/img/products/prod-shoulder-bag.webp",
      gallery: [
        "assets/img/products/prod-shoulder-bag.webp"
      ],
      colors: [
        { name: "Obsidian Black", hex: "#0A0A0A" }
      ],
      sizes: ["ONE SIZE"],
      description:
        "Tas selempang ringkas berbahan Cordura nylon dengan buckle matte quick-release dan kompartemen organizer internal.",
      features: [
        { icon: "pocket", label: "INTERNAL<br>ORGANIZER" },
        { icon: "water", label: "CORDURA<br>FABRIC" },
        { icon: "fit", label: "QUICK-RELEASE<br>STRAP" }
      ],
      specs: {
        material: "500D Matte Cordura Nylon",
        fit: "3.5L Capacity (26 x 18 x 7 cm)",
        care: "Bersihkan dengan sikat lembut dan air dingin"
      }
    },
    {
      id: "boxy-crewneck",
      name: "BOXY CREWNECK",
      category: "tops",
      categoryLabel: "Tops",
      price: 629000,
      featured: false,
      newArrival: true,
      showcase: false,
      image: "assets/img/products/prod-boxy-crewneck-bone-front.webp",
      gallery: [
        { label: "Depan", src: "assets/img/products/prod-boxy-crewneck-bone-front.webp" },
        { label: "Belakang", src: "assets/img/products/prod-boxy-crewneck-bone-back.webp" }
      ],
      colors: [
        {
          name: "Bone White",
          hex: "#EAE7DE",
          image: "assets/img/products/prod-boxy-crewneck-bone-front.webp",
          gallery: [
            { label: "Depan", src: "assets/img/products/prod-boxy-crewneck-bone-front.webp" },
            { label: "Belakang", src: "assets/img/products/prod-boxy-crewneck-bone-back.webp" }
          ]
        },
        {
          name: "Midnight Navy",
          hex: "#232B3B",
          image: "assets/img/products/prod-boxy-crewneck-navy-front.webp",
          gallery: [
            { label: "Depan", src: "assets/img/products/prod-boxy-crewneck-navy-front.webp" },
            { label: "Belakang", src: "assets/img/products/prod-boxy-crewneck-navy-back.webp" }
          ]
        }
      ],
      sizes: ["S", "M", "L", "XL"],
      description:
        "Crewneck sweatshirt potongan boxy dari fleece katun 400 GSM yang lembut namun kokoh mempertahankan struktur siluet.",
      features: [
        { icon: "fabric", label: "400 GSM<br>FRENCH TERRY" },
        { icon: "fit", label: "CROPPED<br>BOXY CUT" },
        { icon: "stitch", label: "FLATLOCK<br>SEAMS" }
      ],
      specs: {
        material: "100% Heavyweight French Terry Cotton (400 GSM)",
        fit: "Boxy Relaxed Fit",
        care: "Cuci dingin, keringkan secara mendatar"
      }
    }
  ],

  lookbook: [
    {
      id: "look-01",
      title: "LOOK 01 — MONOLITH SHELL",
      season: "DROP 01 / 2026",
      caption: "Utility Hoodie & Relaxed Cargo Pants dalam komposisi serba hitam.",
      image: "assets/img/lookbook/lookbook-1.webp",
      productIds: ["utility-hoodie", "cargo-pants"]
    },
    {
      id: "look-02",
      title: "LOOK 02 — CONCRETE LAYER",
      season: "DROP 01 / 2026",
      caption: "Siluet anorak abu-abu dipadukan dengan Tech Bucket Hat hitam.",
      image: "assets/img/lookbook/lookbook-2.webp",
      productIds: ["bucket-hat", "oversized-tshirt"]
    },
    {
      id: "look-03",
      title: "LOOK 03 — BRUTALIST FIELD",
      season: "DROP 02 / 2026",
      caption: "Tech Cargo Jacket dengan siluet tegas di lanskap terbuka monokrom.",
      image: "assets/img/lookbook/lookbook-3.webp",
      productIds: ["tech-cargo-jacket", "cargo-pants"]
    },
    {
      id: "look-04",
      title: "LOOK 04 — URBAN UTILITY",
      season: "DROP 02 / 2026",
      caption: "Layering kontras putih dan hitam bersama Tech Cap 6-panel.",
      image: "assets/img/lookbook/lookbook-4.webp",
      productIds: ["tech-cap", "oversized-tshirt", "shoulder-bag"]
    }
  ]
};

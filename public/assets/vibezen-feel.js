/* Vibezen feel: Lenis smooth scroll, hero entrance, and glass bubble cursor trail */
(function () {
  const prefersReduced = () =>
    typeof window.matchMedia === "function" &&
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  // ---- Hero background subtle zoom-out entrance ----
  function initHero() {
    const img = document.querySelector(".hero-bg");
    if (!img || prefersReduced()) return;
    img.style.transform = "scale(1.045)";
    img.style.transition = "transform 2400ms ease-out";
    requestAnimationFrame(() => {
      requestAnimationFrame(() => {
        img.style.transform = "scale(1)";
      });
    });
  }

  // ---- Smooth scroll (Lenis) ----
  function initSmoothScroll() {
    if (prefersReduced() || typeof window.Lenis !== "function") return;
    const lenis = new window.Lenis({
      autoRaf: true,
      duration: 1.1,
      smoothWheel: true,
    });
    document.addEventListener("click", (e) => {
      const a = e.target.closest('a[href^="#"]');
      if (!a) return;
      const id = a.getAttribute("href");
      if (!id || id === "#") return;
      const el = document.querySelector(id);
      if (el) {
        e.preventDefault();
        lenis.scrollTo(el, { offset: 0 });
      }
    });
  }

  // ---- Glass bubble cursor trail (ported from laravel-blade) ----
  function initCursorTrail() {
    const BUBBLE_SIZE = 64;
    const DISPLACE_SCALE = 36;

    function bubbleDisplacementMap() {
      const size = 256;
      const map = document.createElement("canvas");
      map.width = size;
      map.height = size;
      const mapCtx = map.getContext("2d");
      if (!mapCtx) return "";
      const image = mapCtx.createImageData(size, size);
      const centre = size / 2;
      for (let y = 0; y < size; y++) {
        for (let x = 0; x < size; x++) {
          const dx = (x - centre) / centre;
          const dy = (y - centre) / centre;
          const r2 = dx * dx + dy * dy;
          let shiftX = 0;
          let shiftY = 0;
          if (r2 < 1) {
            const bend = 1 - Math.sqrt(1 - r2);
            shiftX = -dx * bend * 26;
            shiftY = -dy * bend * 26;
          }
          const i = (y * size + x) * 4;
          image.data[i] = Math.max(
            0,
            Math.min(255, 128 + (shiftX / DISPLACE_SCALE) * 255)
          );
          image.data[i + 1] = Math.max(
            0,
            Math.min(255, 128 + (shiftY / DISPLACE_SCALE) * 255)
          );
          image.data[i + 2] = 128;
          image.data[i + 3] = 255;
        }
      }
      mapCtx.putImageData(image, 0, 0);
      return map.toDataURL("image/png");
    }

    if (
      typeof window.matchMedia !== "function" ||
      !window.matchMedia("(hover: hover) and (pointer: fine)").matches ||
      prefersReduced()
    ) {
      return;
    }

    const root = document.getElementById("cursor-trail-root") || document.body;
    root.innerHTML = `
      <svg aria-hidden="true" class="vz-cursor-svg" focusable="false">
        <defs>
          <filter id="cursor-bubble" x="0" y="0" width="100%" height="100%" color-interpolation-filters="sRGB">
            <feImage id="cursor-bubble-map" x="0" y="0" width="${BUBBLE_SIZE}" height="${BUBBLE_SIZE}" preserveAspectRatio="none" result="map"></feImage>
            <feDisplacementMap in="SourceGraphic" in2="map" scale="${DISPLACE_SCALE}" xChannelSelector="R" yChannelSelector="G"></feDisplacementMap>
          </filter>
        </defs>
      </svg>
      <div aria-hidden="true" class="cursor-bubble" style="width:${BUBBLE_SIZE}px;height:${BUBBLE_SIZE}px"></div>
    `;

    const bubble = root.querySelector(".cursor-bubble");
    const mapEl = root.querySelector("#cursor-bubble-map");
    if (!bubble) return;

    if (mapEl) {
      mapEl.setAttribute("href", bubbleDisplacementMap());
    }
    document.documentElement.classList.add("has-cursor-trail");

    const mouse = { x: -100, y: -100, seen: false };
    const ring = { x: -100, y: -100 };

    let mode = "follow"; // follow | float | hold | burst | gone
    let modeStartedAt = 0;
    let lastMoveAt = -10000;
    let floatFrom = { x: 0, y: 0 };
    let floatTarget = null;
    const easeInOut = (t) =>
      t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;

    const nearestText = () => {
      let best = null;
      let bestDist = Infinity;
      document
        .querySelectorAll("h1, h2, h3, p, button, a, li, strong, span")
        .forEach((node) => {
          if (!(node instanceof HTMLElement)) return;
          if (!node.textContent || !node.textContent.trim()) return;
          if (node.closest('[aria-hidden="true"]')) return;
          const rect = node.getBoundingClientRect();
          if (rect.width < 8 || rect.height < 8) return;
          if (
            rect.bottom < 0 ||
            rect.top > window.innerHeight ||
            rect.right < 0 ||
            rect.left > window.innerWidth
          ) {
            return;
          }
          const dist = Math.hypot(
            rect.left + rect.width / 2 - ring.x,
            rect.top + rect.height / 2 - ring.y
          );
          if (dist < bestDist) {
            bestDist = dist;
            best = node;
          }
        });
      return best;
    };

    const onMove = (event) => {
      if (event.pointerType !== "mouse" && event.pointerType !== "pen") return;
      mouse.x = event.clientX;
      mouse.y = event.clientY;
      lastMoveAt = performance.now();
      if (!mouse.seen) {
        mouse.seen = true;
        ring.x = mouse.x;
        ring.y = mouse.y;
      } else if (mode === "gone") {
        ring.x = mouse.x;
        ring.y = mouse.y;
      }
      mode = "follow";
    };

    const onLeave = () => {
      mouse.seen = false;
      bubble.style.opacity = "0";
    };

    window.addEventListener("pointermove", onMove, { passive: true });
    document.documentElement.addEventListener("pointerleave", onLeave);

    let velX = 0;
    let velY = 0;
    let angle = 0;
    let stretch = 1;

    const frame = (now) => {
      requestAnimationFrame(frame);
      if (!mouse.seen) return;
      const prevX = ring.x;
      const prevY = ring.y;

      let popScale = 1;
      let opacity = 1;

      if (mode === "follow") {
        ring.x += (mouse.x - ring.x) * 0.18;
        ring.y += (mouse.y - ring.y) * 0.18;
      } else if (mode === "gone") {
        bubble.style.opacity = "0";
        return;
      } else {
        const rect = floatTarget ? floatTarget.getBoundingClientRect() : null;
        if (!floatTarget || !rect) {
          mode = "gone";
          bubble.style.opacity = "0";
          return;
        }
        const centreX = rect.left + rect.width / 2;
        const centreY = rect.top + rect.height / 2;
        if (mode === "float") {
          const progress = Math.min(1, (now - modeStartedAt) / 1400);
          const eased = easeInOut(progress);
          ring.x = floatFrom.x + (centreX - floatFrom.x) * eased;
          ring.y = floatFrom.y + (centreY - floatFrom.y) * eased;
          if (progress >= 1) {
            mode = "hold";
            modeStartedAt = now;
          }
        } else if (mode === "hold") {
          ring.x = centreX + Math.sin(now / 420) * 3;
          ring.y = centreY + Math.cos(now / 360) * 3;
          const heldFor = now - modeStartedAt;
          popScale =
            heldFor < 260
              ? 1 + (heldFor / 260) * 0.3
              : 1.3 + Math.sin(now / 300) * 0.04;
          if (heldFor > 1600) {
            mode = "burst";
            modeStartedAt = now;
          }
        } else {
          ring.x = centreX;
          ring.y = centreY;
          const progress = Math.min(1, (now - modeStartedAt) / 450);
          popScale = 1.3 + progress * 0.9;
          opacity = 1 - progress;
          if (progress >= 1) mode = "gone";
        }
      }

      velX = velX * 0.72 + (ring.x - prevX) * 60 * 0.28;
      velY = velY * 0.72 + (ring.y - prevY) * 60 * 0.28;
      const speed = Math.hypot(velX, velY);
      if (speed > 40) {
        const targetAngle = Math.atan2(velY, velX);
        let delta = targetAngle - angle;
        while (delta > Math.PI) delta -= Math.PI * 2;
        while (delta < -Math.PI) delta += Math.PI * 2;
        angle += delta * 0.35;
      }
      const targetStretch = 1 + Math.min(0.42, speed / 1100);
      stretch += (targetStretch - stretch) * 0.22;
      const squash = 1 / stretch;
      bubble.style.opacity = String(opacity);
      bubble.style.transform = `translate3d(${ring.x - BUBBLE_SIZE / 2}px, ${ring.y - BUBBLE_SIZE / 2}px, 0) rotate(${angle}rad) scale(${(stretch * popScale).toFixed(3)}, ${(squash * popScale).toFixed(3)})`;
    };

    requestAnimationFrame(frame);
  }

  // ---- Auto-scrolling Testimonials Carousel (ported from laravel-blade) ----
  function initTestimonialsCarousel() {
    const root = document.querySelector("[data-vz-reviews]");
    if (!root) return;
    const slides = [...root.querySelectorAll(".vzSlide")];
    if (slides.length === 0) return;

    const images = [...root.querySelectorAll("[data-vz-review-img]")];
    const counter = root.querySelector("[data-vz-review-count]");
    const dotsWrap = root.querySelector("[data-vz-review-dots]");
    const track = root.querySelector(".vzReviewTrack");

    let index = 0;
    let timer = null;
    const pad = (n) => String(n).padStart(2, "0");

    // Build pill dot indicators dynamically based on slide count (works with CMS Catalog edits too)
    if (dotsWrap) {
      dotsWrap.innerHTML = "";
      slides.forEach((_, i) => {
        const btn = document.createElement("button");
        btn.type = "button";
        btn.className = "vzReviewDot" + (i === 0 ? " is-active" : "");
        btn.setAttribute("aria-label", `Go to testimonial ${i + 1}`);
        if (i === 0) btn.setAttribute("aria-current", "true");
        btn.addEventListener("click", () => goTo(i));
        dotsWrap.appendChild(btn);
      });
    }

    const updateUI = (i) => {
      slides.forEach((s, j) => {
        s.hidden = j !== i;
      });
      if (images.length) {
        const imgIdx = i % images.length;
        images.forEach((img, j) => {
          img.classList.toggle("is-active", j === imgIdx);
        });
      }
      if (counter) {
        counter.textContent = `${pad(i + 1)} / ${pad(slides.length)}`;
      }
      if (dotsWrap) {
        [...dotsWrap.children].forEach((dot, j) => {
          dot.classList.toggle("is-active", j === i);
          if (j === i) dot.setAttribute("aria-current", "true");
          else dot.removeAttribute("aria-current");
        });
      }
    };

    const startTimer = () => {
      clearInterval(timer);
      if (prefersReduced() || slides.length < 2) return;
      timer = setInterval(() => {
        goTo((index + 1) % slides.length);
      }, 5000);
    };

    const goTo = (next) => {
      if (next === index) return;
      if (!prefersReduced() && track) {
        track.style.opacity = "0";
        track.style.transform = "translateY(10px)";
        setTimeout(() => {
          index = next;
          updateUI(index);
          track.style.transition = "none";
          track.style.opacity = "0";
          track.style.transform = "translateY(8px)";
          requestAnimationFrame(() => {
            track.style.transition = "";
            track.style.opacity = "1";
            track.style.transform = "translateY(0)";
          });
        }, 180);
      } else {
        index = next;
        updateUI(index);
      }
      startTimer();
    };

    root.addEventListener("mouseenter", () => clearInterval(timer));
    root.addEventListener("mouseleave", startTimer);
    root.addEventListener("focusin", () => clearInterval(timer));
    root.addEventListener("focusout", startTimer);

    updateUI(0);
    startTimer();
  }

  // ---- Strip decorative arrows from text links (even if DB content has them) ----
  function stripPageArrows() {
    document
      .querySelectorAll(".folioCopy span, .readStory span, .tryPrice, .tryLinks a, .folioFan span")
      .forEach((el) => {
        if (el.childNodes.length === 1 && el.firstChild.nodeType === 3) {
          el.textContent = el.textContent.replace(/\s*[→←↗↓]\s*$/u, "");
        }
      });
  }

  // ---- Mobile 2-up looping swipe carousel for #quick ----
  function initMobileQuickSwipe() {
    const quick = document.querySelector("body.is-home #quick");
    if (!quick) return;

    const mq = window.matchMedia("(max-width: 767px)");
    const originals = [...quick.querySelectorAll(":scope > a")];
    if (originals.length < 3) return;

    let active = false;
    let scrollTimer = null;

    const makeClone = (node) => {
      const c = node.cloneNode(true);
      c.setAttribute("data-vz-clone", "1");
      c.setAttribute("aria-hidden", "true");
      c.setAttribute("tabindex", "-1");
      return c;
    };

    const setWidth = () => {
      const itemW = quick.clientWidth / 2;
      return itemW * originals.length;
    };

    const recenter = () => {
      if (!active) return;
      const w = setWidth();
      if (w <= 0) return;
      if (quick.scrollLeft < w * 0.5) {
        quick.style.scrollSnapType = "none";
        quick.scrollLeft += w;
        requestAnimationFrame(() => {
          quick.style.scrollSnapType = "";
        });
      } else if (quick.scrollLeft >= w * 1.5) {
        quick.style.scrollSnapType = "none";
        quick.scrollLeft -= w;
        requestAnimationFrame(() => {
          quick.style.scrollSnapType = "";
        });
      }
    };

    const onScroll = () => {
      clearTimeout(scrollTimer);
      scrollTimer = setTimeout(recenter, 110);
    };

    const enable = () => {
      if (active) return;
      active = true;
      const pre = document.createDocumentFragment();
      const post = document.createDocumentFragment();
      originals.forEach((a) => {
        pre.appendChild(makeClone(a));
        post.appendChild(makeClone(a));
      });
      quick.prepend(pre);
      quick.append(post);
      requestAnimationFrame(() => {
        quick.style.scrollSnapType = "none";
        quick.scrollLeft = setWidth();
        requestAnimationFrame(() => {
          quick.style.scrollSnapType = "";
        });
      });
      quick.addEventListener("scroll", onScroll, { passive: true });
    };

    const disable = () => {
      if (!active) return;
      active = false;
      clearTimeout(scrollTimer);
      quick.removeEventListener("scroll", onScroll);
      quick.querySelectorAll('[data-vz-clone="1"]').forEach((n) => n.remove());
      quick.scrollLeft = 0;
    };

    const sync = () => {
      if (mq.matches) enable();
      else disable();
    };

    mq.addEventListener("change", sync);
    window.addEventListener("resize", () => {
      if (active) recenter();
    });
    sync();
  }

  // ---- Subtle 3D tilt interaction on service .studio showcases ----
  function initStudioTilt() {
    if (
      prefersReduced() ||
      typeof window.matchMedia !== "function" ||
      !window.matchMedia("(hover: hover) and (pointer: fine)").matches
    ) {
      return;
    }
    const studio = document.querySelector(".sv .studio, .px .pxStage");
    if (!studio) return;

    studio.addEventListener("pointermove", (e) => {
      const r = studio.getBoundingClientRect();
      const nx = (e.clientX - r.left) / r.width - 0.5;
      const ny = (e.clientY - r.top) / r.height - 0.5;
      studio.style.transform = `perspective(1000px) rotateX(${(-ny * 5).toFixed(2)}deg) rotateY(${(nx * 6).toFixed(2)}deg)`;
    });
    studio.addEventListener("pointerleave", () => {
      studio.style.transform = "";
    });
  }

  // ---- Interactive 3D rotation on Projects card logo icons ----
  function initProjectIcon3D() {
    if (
      prefersReduced() ||
      typeof window.matchMedia !== "function" ||
      !window.matchMedia("(hover: hover) and (pointer: fine)").matches
    ) {
      return;
    }
    document.querySelectorAll(".workindex .folio").forEach((card) => {
      const icon = card.querySelector(".project-logo-icon");
      if (!icon) return;
      card.addEventListener("pointermove", (e) => {
        const r = card.getBoundingClientRect();
        const nx = (e.clientX - r.left) / r.width - 0.5;
        const ny = (e.clientY - r.top) / r.height - 0.5;
        const rx = (-ny * 28).toFixed(2);
        const ry = (nx * 32).toFixed(2);
        icon.style.transform = `perspective(700px) rotateX(${rx}deg) rotateY(${ry}deg) translateZ(16px) scale(1.07)`;
      });
      card.addEventListener("pointerleave", () => {
        icon.style.transform = "";
      });
    });
  }

  // ---- Happy New Year 2027 Sticky Badge & Promotional Modal ----
  function initChristmasPromo() {
    const root = document.getElementById("christmas-promo-root");
    const launcher = document.querySelector("[data-promo-open]");
    if (!root || !launcher) return;

    const offers = [
      {
        id: "landing",
        label: "A landing page redesign for your local business.",
        message:
          "Hi Vibezen! Happy New Year 2027 🎉 I'd like to claim the free landing page redesign for my local business.",
      },
      {
        id: "consult",
        label: "A consultation for your app or software idea.",
        message:
          "Hi Vibezen! Happy New Year 2027 🎉 I'd like to book a free consultation for my app or software idea.",
      },
    ];

    const confettiPieces = [
      { dx: -38, dy: -46, rot: -150, color: "#ffd87a", size: 6, round: false, delay: 0 },
      { dx: -22, dy: -62, rot: 130, color: "#5de8d1", size: 5, round: true, delay: 0.04 },
      { dx: -8, dy: -54, rot: -90, color: "#fff4d2", size: 7, round: false, delay: 0.08 },
      { dx: 8, dy: -60, rot: 140, color: "#f6c95e", size: 5, round: true, delay: 0.02 },
      { dx: 24, dy: -48, rot: 160, color: "#7aa2ff", size: 6, round: false, delay: 0.1 },
      { dx: 38, dy: -58, rot: -120, color: "#5de8d1", size: 7, round: false, delay: 0.06 },
      { dx: -30, dy: -36, rot: -170, color: "#f6c95e", size: 4, round: true, delay: 0.14 },
      { dx: 14, dy: -40, rot: 110, color: "#fff4d2", size: 4, round: true, delay: 0.16 },
      { dx: -14, dy: -68, rot: 150, color: "#7aa2ff", size: 5, round: false, delay: 0.03 },
      { dx: 32, dy: -70, rot: -140, color: "#ffd87a", size: 4, round: true, delay: 0.12 },
    ];

    const confettiHost = launcher.querySelector("[data-promo-confetti]");
    if (confettiHost && !prefersReduced()) {
      confettiHost.innerHTML = confettiPieces
        .map(
          (p) =>
            `<span class="promo-confetti" style="--dx:${p.dx}px;--dy:${p.dy}px;--rot:${p.rot}deg;background-color:${p.color};width:${p.size}px;height:${p.round ? p.size : p.size * 0.55}px;border-radius:${p.round ? "9999px" : "1px"};animation-delay:${p.delay}s"></span>`
        )
        .join("");
    }

    let open = false;
    let selected = offers[0].id;
    const esc = (s) =>
      String(s).replace(/[&<>"']/g, (m) => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;",
      }[m]));

    // Drifting golden & mint confetti ribbons + champagne sparkles
    const confettiShowerHtml =
      '<span class="promo-ribbon" style="left:5%;width:7px;height:3px;background:#ffd87a;opacity:0.75;animation-duration:10s;animation-delay:-3s"></span>' +
      '<span class="promo-ribbon" style="left:11%;width:4px;height:4px;border-radius:999px;background:#5de8d1;opacity:0.65;animation-duration:8.5s;animation-delay:-1s"></span>' +
      '<span class="promo-ribbon" style="left:17%;width:8px;height:3px;background:#fff1c2;opacity:0.6;animation-duration:12s;animation-delay:-7s"></span>' +
      '<span class="promo-ribbon" style="left:23%;width:5px;height:5px;border-radius:999px;background:#f6c95e;opacity:0.7;animation-duration:9.5s;animation-delay:-2s"></span>' +
      '<span class="promo-ribbon" style="left:30%;width:7px;height:3px;background:#5de8d1;opacity:0.55;animation-duration:11.5s;animation-delay:-8s"></span>' +
      '<span class="promo-ribbon" style="left:38%;width:6px;height:3px;background:#ffd87a;opacity:0.65;animation-duration:9s;animation-delay:-4.5s"></span>' +
      '<span class="promo-ribbon" style="left:46%;width:4px;height:4px;border-radius:999px;background:#7aa2ff;opacity:0.6;animation-duration:13s;animation-delay:-10s"></span>' +
      '<span class="promo-ribbon" style="left:53%;width:8px;height:3px;background:#fff1c2;opacity:0.65;animation-duration:10.5s;animation-delay:-6s"></span>' +
      '<span class="promo-ribbon" style="left:61%;width:5px;height:5px;border-radius:999px;background:#ffd87a;opacity:0.7;animation-duration:8.8s;animation-delay:-2.5s"></span>' +
      '<span class="promo-ribbon" style="left:69%;width:7px;height:3px;background:#5de8d1;opacity:0.65;animation-duration:11s;animation-delay:-9s"></span>' +
      '<span class="promo-ribbon" style="left:77%;width:6px;height:3px;background:#f6c95e;opacity:0.75;animation-duration:9.2s;animation-delay:-5s"></span>' +
      '<span class="promo-ribbon" style="left:84%;width:4px;height:4px;border-radius:999px;background:#fff1c2;opacity:0.6;animation-duration:12.5s;animation-delay:-7.5s"></span>' +
      '<span class="promo-ribbon" style="left:91%;width:7px;height:3px;background:#ffd87a;opacity:0.7;animation-duration:10s;animation-delay:-1.5s"></span>' +
      '<span class="promo-ribbon" style="left:96%;width:4px;height:4px;border-radius:999px;background:#5de8d1;opacity:0.55;animation-duration:13.5s;animation-delay:-6.5s"></span>';

    // Top-corner champagne-gold bunting & twinkling stars garland
    const garlandSvg =
      '<path d="M-4 6 Q48 34 102 18 Q144 6 184 22" stroke="#f6c95e" stroke-opacity="0.55" stroke-width="1.2" fill="none"/>' +
      '<polygon points="16,14 28,20 19,32" fill="#ffd87a" fill-opacity="0.88"/>' +
      '<polygon points="44,23 58,24 49,38" fill="#5de8d1" fill-opacity="0.82"/>' +
      '<polygon points="74,23 88,20 82,35" fill="#fff1c2" fill-opacity="0.85"/>' +
      '<polygon points="106,16 120,13 115,28" fill="#f6c95e" fill-opacity="0.85"/>' +
      '<polygon points="138,12 152,14 144,28" fill="#5de8d1" fill-opacity="0.72"/>' +
      '<path d="M35 42l1.4 3.4 3.4 1.4-3.4 1.4-1.4 3.4-1.4-3.4-3.4-1.4 3.4-1.4Z" fill="#ffd87a" opacity="0.9"/>' +
      '<path d="M98 34l1.1 2.7 2.7 1.1-2.7 1.1-1.1 2.7-1.1-2.7-2.7-1.1 2.7-1.1Z" fill="#5de8d1" opacity="0.85"/>' +
      '<circle cx="64" cy="44" r="1.8" fill="#fff1c2" opacity="0.75"/>' +
      '<circle cx="132" cy="36" r="1.5" fill="#ffd87a" opacity="0.7"/>';

    function lockScroll(lock) {
      document.documentElement.style.overflow = lock ? "hidden" : "";
      document.body.style.overflow = lock ? "hidden" : "";
    }

    function renderModal() {
      if (!open) {
        root.innerHTML = "";
        return;
      }
      const offer = offers.find((o) => o.id === selected) || offers[0];
      const href = "https://wa.me/9779746230853?text=" + encodeURIComponent(offer.message);
      root.innerHTML = `
        <div class="vz-promo-overlay">
          <div class="vz-promo-backdrop" data-promo-backdrop>
            <div role="dialog" aria-modal="true" aria-labelledby="christmas-promo-title" aria-describedby="christmas-promo-copy" tabindex="-1" class="vz-promo-dialog">
              <div aria-hidden="true" class="vz-promo-glow"></div>
              <div aria-hidden="true" class="vz-promo-glow-mint"></div>
              <svg viewBox="0 0 184 58" fill="none" aria-hidden="true" class="vz-promo-lights vz-promo-lights-left">${garlandSvg}</svg>
              <svg viewBox="0 0 184 58" fill="none" aria-hidden="true" class="vz-promo-lights vz-promo-lights-right">${garlandSvg}</svg>
              <div aria-hidden="true" class="promo-stardust vz-promo-layer"></div>
              <div aria-hidden="true" class="vz-promo-layer vz-promo-snow-layer">${confettiShowerHtml}</div>

              <!-- Right-side New Year 2027 Fireworks, Emblem & Clinking Champagne Flutes Diagram -->
              <div aria-hidden="true" class="vz-promo-ny-art">
                <svg viewBox="0 0 280 310" fill="none">
                  <defs>
                    <linearGradient id="ny-2027-grad" x1="40" y1="90" x2="240" y2="175" gradientUnits="userSpaceOnUse">
                      <stop offset="0%" stop-color="#fff6d6"/>
                      <stop offset="48%" stop-color="#ffd87a"/>
                      <stop offset="100%" stop-color="#d89b2c"/>
                    </linearGradient>
                    <linearGradient id="ny-glass-liquid" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#ffe7a3" stop-opacity="0.95"/>
                      <stop offset="100%" stop-color="#e5a432" stop-opacity="0.72"/>
                    </linearGradient>
                    <radialGradient id="ny-fw-gold" cx="50%" cy="50%" r="50%">
                      <stop offset="0%" stop-color="#ffd87a" stop-opacity="0.5"/>
                      <stop offset="100%" stop-color="#ffd87a" stop-opacity="0"/>
                    </radialGradient>
                    <radialGradient id="ny-fw-mint" cx="50%" cy="50%" r="50%">
                      <stop offset="0%" stop-color="#5de8d1" stop-opacity="0.45"/>
                      <stop offset="100%" stop-color="#5de8d1" stop-opacity="0"/>
                    </radialGradient>
                  </defs>

                  <!-- Firework burst 1 (Gold, upper-right) -->
                  <g class="vz-ny-fw vz-ny-fw-1">
                    <circle cx="198" cy="64" r="46" fill="url(#ny-fw-gold)"/>
                    <g stroke="#ffd87a" stroke-linecap="round">
                      <line x1="198" y1="24" x2="198" y2="42" stroke-width="2"/>
                      <line x1="198" y1="86" x2="198" y2="104" stroke-width="2"/>
                      <line x1="158" y1="64" x2="176" y2="64" stroke-width="2"/>
                      <line x1="220" y1="64" x2="238" y2="64" stroke-width="2"/>
                      <line x1="170" y1="36" x2="183" y2="49" stroke-width="1.8"/>
                      <line x1="213" y1="79" x2="226" y2="92" stroke-width="1.8"/>
                      <line x1="226" y1="36" x2="213" y2="49" stroke-width="1.8"/>
                      <line x1="183" y1="79" x2="170" y2="92" stroke-width="1.8"/>
                      <line x1="184" y1="29" x2="190" y2="45" stroke-width="1.2" opacity="0.75"/>
                      <line x1="212" y1="29" x2="206" y2="45" stroke-width="1.2" opacity="0.75"/>
                      <line x1="163" y1="50" x2="179" y2="56" stroke-width="1.2" opacity="0.75"/>
                      <line x1="233" y1="50" x2="217" y2="56" stroke-width="1.2" opacity="0.75"/>
                    </g>
                    <circle cx="198" cy="18" r="2.2" fill="#fff4d2"/>
                    <circle cx="244" cy="64" r="2.2" fill="#fff4d2"/>
                    <circle cx="152" cy="64" r="2" fill="#ffd87a"/>
                    <circle cx="231" cy="31" r="2" fill="#5de8d1"/>
                    <circle cx="165" cy="31" r="2" fill="#fff4d2"/>
                  </g>

                  <!-- Firework burst 2 (Mint, mid-left) -->
                  <g class="vz-ny-fw vz-ny-fw-2">
                    <circle cx="88" cy="76" r="32" fill="url(#ny-fw-mint)"/>
                    <g stroke="#5de8d1" stroke-linecap="round">
                      <line x1="88" y1="48" x2="88" y2="61" stroke-width="1.7"/>
                      <line x1="88" y1="91" x2="88" y2="104" stroke-width="1.7"/>
                      <line x1="60" y1="76" x2="73" y2="76" stroke-width="1.7"/>
                      <line x1="103" y1="76" x2="116" y2="76" stroke-width="1.7"/>
                      <line x1="68" y1="56" x2="78" y2="66" stroke-width="1.4"/>
                      <line x1="98" y1="86" x2="108" y2="96" stroke-width="1.4"/>
                      <line x1="108" y1="56" x2="98" y2="66" stroke-width="1.4"/>
                      <line x1="78" y1="86" x2="68" y2="96" stroke-width="1.4"/>
                    </g>
                    <circle cx="88" cy="43" r="1.8" fill="#a8f5e8"/>
                    <circle cx="120" cy="76" r="1.8" fill="#ffd87a"/>
                    <circle cx="64" cy="52" r="1.6" fill="#a8f5e8"/>
                  </g>

                  <!-- Art-Deco 2027 Emblem Frame -->
                  <g>
                    <rect x="42" y="114" width="196" height="68" rx="18" fill="#0b132b" fill-opacity="0.58" stroke="url(#ny-2027-grad)" stroke-width="1.4"/>
                    <rect x="48" y="120" width="184" height="56" rx="13" fill="none" stroke="#ffd87a" stroke-opacity="0.28" stroke-width="0.9" stroke-dasharray="4 4"/>
                    <text x="140" y="162" text-anchor="middle" fill="url(#ny-2027-grad)" font-family="'Special Gothic Expanded One', 'Instrument Sans', sans-serif" font-size="42" letter-spacing="4">2027</text>
                  </g>

                  <!-- Clinking Champagne Flutes -->
                  <g transform="translate(0, 10)">
                    <!-- Left flute (tilted right) -->
                    <g transform="rotate(14 118 248)">
                      <path d="M104 196 h28 l-5 44 c-1 8-17 8-18 0 z" fill="#ffffff" fill-opacity="0.1" stroke="#fff2cf" stroke-width="1.7" stroke-linejoin="round"/>
                      <path d="M107 214 h22 l-3 25 c-.8 6-15.2 6-16 0 z" fill="url(#ny-glass-liquid)"/>
                      <line x1="118" y1="246" x2="118" y2="282" stroke="#fff2cf" stroke-width="1.8"/>
                      <ellipse cx="118" cy="283" rx="14" ry="3.5" fill="none" stroke="#fff2cf" stroke-width="1.7"/>
                    </g>
                    <!-- Right flute (tilted left) -->
                    <g transform="rotate(-14 166 248)">
                      <path d="M152 196 h28 l-5 44 c-1 8-17 8-18 0 z" fill="#ffffff" fill-opacity="0.1" stroke="#fff2cf" stroke-width="1.7" stroke-linejoin="round"/>
                      <path d="M155 214 h22 l-3 25 c-.8 6-15.2 6-16 0 z" fill="url(#ny-glass-liquid)"/>
                      <line x1="166" y1="246" x2="166" y2="282" stroke="#fff2cf" stroke-width="1.8"/>
                      <ellipse cx="166" cy="283" rx="14" ry="3.5" fill="none" stroke="#fff2cf" stroke-width="1.7"/>
                    </g>
                    <!-- Clink starburst & rising bubbles -->
                    <path d="M142 186 l2.2 5.4 5.4 2.2-5.4 2.2-2.2 5.4-2.2-5.4-5.4-2.2 5.4-2.2Z" fill="#ffd87a"/>
                    <circle cx="132" cy="182" r="2.2" fill="#5de8d1" opacity="0.9"/>
                    <circle cx="152" cy="180" r="1.9" fill="#fff4d2" opacity="0.9"/>
                    <circle cx="142" cy="175" r="1.5" fill="#ffd87a" opacity="0.8"/>
                  </g>
                </svg>
              </div>

              <button type="button" data-promo-close aria-label="Close the Happy New Year 2027 offer" class="vz-promo-close">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
              </button>
              <div class="vz-promo-body">
                <p class="vz-promo-eyebrow">Happy New Year 2027 from Vibezen</p>
                <h2 id="christmas-promo-title" class="vz-promo-title">A free gift for your business.</h2>
                <p id="christmas-promo-copy" class="vz-promo-copy">We’re kicking off 2027 with one free offer.</p>
                <div role="radiogroup" aria-label="Choose your free offer" class="vz-promo-offers">
                  ${offers
                    .map(
                      (o) => `
                    <label class="vz-promo-option ${selected === o.id ? "is-selected" : ""}">
                      <input type="radio" name="christmas-offer" value="${o.id}" ${selected === o.id ? "checked" : ""} />
                      <span aria-hidden="true" class="vz-promo-radio"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4 10-9"/></svg></span>
                      <span class="vz-promo-option-text">${esc(o.label)}</span>
                    </label>`
                    )
                    .join("")}
                </div>
                <div class="vz-promo-actions">
                  <a href="${href}" target="_blank" rel="noopener noreferrer" class="vz-promo-cta">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    Claim your free offer
                  </a>
                  <button type="button" data-promo-close class="vz-promo-later">Maybe later</button>
                </div>
              </div>
            </div>
          </div>
        </div>`;

      root.querySelectorAll("[data-promo-close]").forEach((b) =>
        b.addEventListener("click", () => {
          open = false;
          renderModal();
          lockScroll(false);
        })
      );
      root.querySelectorAll('input[name="christmas-offer"]').forEach((r) =>
        r.addEventListener("change", (e) => {
          selected = e.target.value;
          renderModal();
          lockScroll(true);
        })
      );
      root.querySelector("[data-promo-backdrop]")?.addEventListener("click", (e) => {
        if (e.target === e.currentTarget) {
          open = false;
          renderModal();
          lockScroll(false);
        }
      });
    }

    launcher.addEventListener("click", () => {
      open = true;
      renderModal();
      lockScroll(true);
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && open) {
        open = false;
        renderModal();
        lockScroll(false);
      }
    });
  }

  // ---- Interactive Before/After Redesign card on UI/UX Design page ----
  function initUxRedesignDemo() {
    const stage = document.querySelector("[data-ux-stage]");
    if (!stage) return;
    const btn = stage.querySelector("[data-ux-toggle]");
    const btnText = stage.querySelector("[data-ux-btn-text]");
    const stateLabel = stage.querySelector("[data-ux-state]");
    const badge = stage.querySelector(".ux-badge");
    if (!btn) return;

    btn.addEventListener("click", () => {
      const next = !stage.classList.contains("is-redesigned");
      stage.classList.toggle("is-redesigned", next);
      if (btnText) btnText.textContent = next ? "View raw HTML" : "Redesign";
      if (stateLabel) stateLabel.textContent = next ? "Redesigned UI · After" : "Raw HTML · Before";
      if (badge) badge.textContent = next ? "Featured" : "NEW!!";
    });
  }

  // ---- Hero Typewriter Animation (Together -> Smart -> Digital) ----
  function initHeroTypewriter() {
    const el = document.querySelector("[data-hero-type]");
    if (!el) return;
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

    const words = (el.getAttribute("data-hero-type") || "")
      .split(/[|,]/)
      .map((w) => w.trim())
      .filter(Boolean);
    if (words.length < 2) return;

    const TYPE_MS = 135;
    const DELETE_MS = 80;
    const HOLD_MS = 2000;
    const EMPTY_MS = 250;

    let wordIdx = 0;
    let charIdx = words[0].length;
    let deleting = true;

    function tick() {
      const current = words[wordIdx];
      if (deleting) {
        charIdx = Math.max(0, charIdx - 1);
        el.textContent = current.slice(0, charIdx);
        if (charIdx === 0) {
          deleting = false;
          wordIdx = (wordIdx + 1) % words.length;
          setTimeout(tick, EMPTY_MS);
        } else {
          setTimeout(tick, DELETE_MS);
        }
      } else {
        charIdx = Math.min(current.length, charIdx + 1);
        el.textContent = current.slice(0, charIdx);
        if (charIdx === current.length) {
          deleting = true;
          setTimeout(tick, HOLD_MS);
        } else {
          setTimeout(tick, TYPE_MS);
        }
      }
    }

    setTimeout(tick, HOLD_MS);
  }

  // ---- 3D Perspective Gallery subtle pointer parallax (.folioFan) ----
  function initFolioGallery3D() {
    const gallery = document.querySelector(".folioFan");
    if (!gallery) return;
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
    if (!window.matchMedia("(hover: hover) and (pointer: fine)").matches) return;

    gallery.addEventListener("pointermove", (e) => {
      const r = gallery.getBoundingClientRect();
      const nx = ((e.clientX - r.left) / r.width) * 2 - 1;
      const ny = ((e.clientY - r.top) / r.height) * 2 - 1;
      gallery.style.setProperty("--gal-ry", `${(nx * 6).toFixed(2)}deg`);
      gallery.style.setProperty("--gal-rx", `${(-ny * 4).toFixed(2)}deg`);
    });

    gallery.addEventListener("pointerleave", () => {
      gallery.style.setProperty("--gal-ry", "0deg");
      gallery.style.setProperty("--gal-rx", "0deg");
    });
  }

  // ---- Sticky Top-Right Light / Obsidian Dark Theme Toggle (outside header) ----
  function initDarkThemePreview() {
    const btn = document.createElement("button");
    btn.type = "button";
    btn.className = "vz-theme-toggle";
    btn.innerHTML = `
      <svg class="vz-ic-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
      <svg class="vz-ic-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
    `;

    function apply(isDark) {
      if (isDark) {
        document.documentElement.setAttribute("data-dark-style", "obsidian");
      } else {
        document.documentElement.removeAttribute("data-dark-style");
      }
      btn.setAttribute("aria-pressed", String(isDark));
      btn.setAttribute("aria-label", isDark ? "Switch to light theme" : "Switch to dark theme");
      btn.title = isDark ? "Switch to light theme" : "Switch to dark theme";
      try {
        localStorage.setItem("vz_dark_preview", isDark ? "obsidian" : "");
      } catch {}
    }

    btn.addEventListener("click", () => {
      const currentlyDark = document.documentElement.getAttribute("data-dark-style") === "obsidian";
      apply(!currentlyDark);
    });

    document.body.appendChild(btn);

    let isDark = false;
    try {
      const stored = localStorage.getItem("vz_dark_preview");
      isDark = stored === "obsidian" || stored === "navy" || stored === "slate";
    } catch {}
    apply(isDark);
  }

  // ---- Align Contact Form Section to Top of Screen on #enquiry Hash ----
  function initEnquiryScrollAlign() {
    const form = document.getElementById("enquiry");
    if (!form) return;
    const section = form.closest("section");
    if (!section) return;

    function scrollToSectionTop(smooth) {
      const top = Math.max(0, Math.round(section.getBoundingClientRect().top + window.scrollY));
      window.scrollTo({ top, behavior: smooth ? "smooth" : "instant" });
    }

    if (window.location.hash === "#enquiry") {
      requestAnimationFrame(() => {
        scrollToSectionTop(false);
        setTimeout(() => scrollToSectionTop(false), 60);
      });
    }

    window.addEventListener("hashchange", () => {
      if (window.location.hash === "#enquiry") {
        scrollToSectionTop(true);
      }
    });
  }

  // ---- Custom Rounded Select Dropdowns (progressively enhances visible <select> elements) ----
  function initCustomSelects() {
    const selects = document.querySelectorAll("main#content select:not([hidden])");
    if (!selects.length) return;

    const openMenus = [];
    function closeAll(except) {
      openMenus.forEach((item) => {
        if (item !== except) item.close();
      });
    }

    selects.forEach((select) => {
      if (select.id === "ordering" || select.dataset.vzSelectInit) return;
      select.dataset.vzSelectInit = "1";

      const wrap = document.createElement("div");
      wrap.className = "vz-select";
      select.parentNode.insertBefore(wrap, select);
      wrap.appendChild(select);
      select.classList.add("vz-native-select");
      select.tabIndex = -1;

      const trigger = document.createElement("button");
      trigger.type = "button";
      trigger.className = "vz-select-btn";
      trigger.setAttribute("aria-haspopup", "listbox");
      trigger.setAttribute("aria-expanded", "false");
      if (select.getAttribute("aria-label")) {
        trigger.setAttribute("aria-label", select.getAttribute("aria-label"));
      }

      const labelEl = document.createElement("span");
      labelEl.className = "vz-select-label";

      const arrow = document.createElement("span");
      arrow.className = "vz-select-arrow";
      arrow.setAttribute("aria-hidden", "true");
      arrow.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>`;

      trigger.append(labelEl, arrow);

      const menu = document.createElement("div");
      menu.className = "vz-select-menu";
      menu.setAttribute("role", "listbox");
      menu.setAttribute("data-lenis-prevent", "");
      menu.hidden = true;

      const opts = [];
      function syncSelected() {
        const cur = select.options[select.selectedIndex];
        labelEl.textContent = cur ? cur.textContent.trim() : "";
        opts.forEach((btn, idx) => {
          const active = idx === select.selectedIndex;
          btn.classList.toggle("is-selected", active);
          btn.setAttribute("aria-selected", String(active));
        });
      }

      Array.from(select.options).forEach((opt, idx) => {
        const btn = document.createElement("button");
        btn.type = "button";
        btn.className = "vz-select-opt";
        btn.setAttribute("role", "option");
        btn.textContent = opt.textContent.trim();
        btn.addEventListener("click", () => {
          select.selectedIndex = idx;
          select.dispatchEvent(new Event("change", { bubbles: true }));
          syncSelected();
          close();
          trigger.focus();
        });
        opts.push(btn);
        menu.appendChild(btn);
      });

      wrap.append(trigger, menu);

      function open() {
        closeAll(api);
        const rect = trigger.getBoundingClientRect();
        const spaceBelow = window.innerHeight - rect.bottom;
        const spaceAbove = rect.top;
        wrap.classList.toggle("is-up", spaceBelow < 260 && spaceAbove > spaceBelow);
        menu.hidden = false;
        wrap.classList.add("is-open");
        trigger.setAttribute("aria-expanded", "true");
        const selBtn = opts[select.selectedIndex];
        if (selBtn) selBtn.scrollIntoView({ block: "nearest" });
      }

      function close() {
        menu.hidden = true;
        wrap.classList.remove("is-open");
        trigger.setAttribute("aria-expanded", "false");
      }

      const api = { close };
      openMenus.push(api);

      trigger.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        if (menu.hidden) open();
        else close();
      });

      trigger.addEventListener("keydown", (e) => {
        if (e.key === "ArrowDown" || e.key === "ArrowUp") {
          e.preventDefault();
          const dir = e.key === "ArrowDown" ? 1 : -1;
          const next = Math.max(0, Math.min(select.options.length - 1, select.selectedIndex + dir));
          if (next !== select.selectedIndex) {
            select.selectedIndex = next;
            select.dispatchEvent(new Event("change", { bubbles: true }));
            syncSelected();
          }
        } else if (e.key === "Escape") {
          close();
        }
      });

      select.addEventListener("change", syncSelected);
      syncSelected();
      // Re-sync after main.js URL ?topic= pre-selection runs
      setTimeout(syncSelected, 0);
    });

    document.addEventListener("click", (e) => {
      if (!e.target.closest(".vz-select")) closeAll(null);
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") closeAll(null);
    });
  }

  document.addEventListener("DOMContentLoaded", () => {
    initHero();
    initHeroTypewriter();
    initSmoothScroll();
    initEnquiryScrollAlign();
    initCustomSelects();
    initCursorTrail();
    initTestimonialsCarousel();
    stripPageArrows();
    initMobileQuickSwipe();
    initStudioTilt();
    initProjectIcon3D();
    initFolioGallery3D();
    initChristmasPromo();
    initUxRedesignDemo();
    initDarkThemePreview();
  });
})();

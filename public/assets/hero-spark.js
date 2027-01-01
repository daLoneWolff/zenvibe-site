/**
 * Vibezen Light-Theme Hero Background Animation (Optimized)
 * - Uses a tight-cropped <canvas> covering ONLY the spark bounding box (~220x260px instead of full viewport).
 * - Zero ctx.shadowBlur (uses fast 2-pass alpha glow strokes for 60fps smoothness with near-zero GPU/CPU cost).
 * - Auto-pauses when scrolled out of view (IntersectionObserver), in Dark Mode, or when tab is hidden.
 */
(function () {
  "use strict";

  const IMG_W = 2000;
  const IMG_H = 1125;

  // Tight bounding box around all 13 spark strands + contact glows (in 2000x1125 px space)
  const BOX = { x0: 960, y0: 508, x1: 1180, y1: 774 };

  // All 13 spark strands & micro-branches traced directly from hero-spark-hands.jpg (2000x1125 px)
  const SPARK_STRANDS = [
    {
      triggerT: 0.0, duration: 0.78, weight: 1.0, phase: 0.0,
      pts: [
        [986, 531], [993, 542], [1002, 556], [1006, 563], [1017, 565],
        [1029, 570], [1041, 575], [1049, 582], [1059, 589], [1061, 603],
        [1066, 616], [1077, 623], [1081, 634], [1084, 646], [1091, 655],
        [1098, 665], [1102, 672], [1124, 676], [1142, 682], [1151, 694],
        [1155, 709],
      ],
    },
    {
      triggerT: 0.24, duration: 0.26, weight: 0.62, phase: 1.1,
      pts: [[1025, 568], [1038, 568], [1046, 572], [1050, 580], [1059, 582], [1060, 589]],
    },
    {
      triggerT: 0.17, duration: 0.36, weight: 0.56, phase: 2.3,
      pts: [
        [1010, 565], [1014, 574], [1015, 581], [1012, 587], [1016, 594],
        [1014, 600], [1006, 606], [1009, 615], [1009, 624],
      ],
    },
    {
      triggerT: 0.28, duration: 0.16, weight: 0.34, phase: 3.7,
      pts: [[1015, 589], [1020, 594], [1023, 598]],
    },
    {
      triggerT: 0.28, duration: 0.32, weight: 0.42, phase: 4.5,
      pts: [[1045, 570], [1054, 564], [1063, 567], [1072, 568], [1081, 566], [1088, 573], [1094, 575]],
    },
    {
      triggerT: 0.48, duration: 0.34, weight: 0.5, phase: 5.2,
      pts: [[1083, 634], [1095, 636], [1106, 636], [1113, 642], [1120, 650], [1128, 658], [1135, 665], [1143, 673]],
    },
    {
      triggerT: 0.56, duration: 0.16, weight: 0.32, phase: 6.1,
      pts: [[1098, 636], [1099, 630], [1102, 625]],
    },
    {
      triggerT: 0.62, duration: 0.16, weight: 0.32, phase: 7.0,
      pts: [[1113, 642], [1113, 635], [1109, 628]],
    },
    {
      triggerT: 0.52, duration: 0.18, weight: 0.46, phase: 8.4,
      pts: [[1082, 642], [1084, 649], [1083, 656]],
    },
    {
      triggerT: 0.62, duration: 0.36, weight: 0.58, phase: 9.1,
      pts: [[1102, 672], [1106, 684], [1109, 695], [1107, 706], [1105, 717], [1109, 728], [1112, 740], [1110, 754]],
    },
    {
      triggerT: 0.64, duration: 0.18, weight: 0.38, phase: 10.3,
      pts: [[1101, 672], [1097, 680], [1092, 686]],
    },
    {
      triggerT: 0.02, duration: 0.16, weight: 0.32, phase: 11.4,
      pts: [[989, 535], [997, 535], [1004, 534]],
    },
    {
      triggerT: 0.04, duration: 0.16, weight: 0.32, phase: 12.6,
      pts: [[990, 537], [998, 539], [1005, 543]],
    },
  ];

  const CONTACT_HUMAN = [986, 531];
  const CONTACT_ROBOT_TIP = [1009, 624];
  const CONTACT_ROBOT_KNUCKLE = [1102, 672];

  function isDarkTheme() {
    return document.documentElement.hasAttribute("data-dark-style");
  }

  function prefersReducedMotion() {
    return window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  }

  function mountSparkStage(container, eager) {
    if (!container || container.querySelector(".hero-spark-stage")) return;

    const stage = document.createElement("div");
    stage.className = "hero-spark-stage";
    stage.setAttribute("aria-hidden", "true");

    const img = document.createElement("img");
    img.src = document.documentElement.dataset.sparkImage || "/assets/home/hero-spark-hands.jpg";
    img.alt = "";
    img.className = "hero-spark-img";
    img.decoding = "async";
    if (eager) {
      img.setAttribute("fetchpriority", "high");
    } else {
      img.loading = "lazy";
    }

    const canvas = document.createElement("canvas");
    canvas.className = "hero-spark-canvas";

    stage.appendChild(img);
    stage.appendChild(canvas);
    container.insertBefore(stage, container.firstChild);

    const ctx = canvas.getContext("2d", { alpha: true });
    if (!ctx) return;

    let dpr = 1;
    let boxLeft = 0;
    let boxTop = 0;
    let boxW = 1;
    let boxH = 1;
    let scale = 1;
    let projectedStrands = [];
    let contactPts = [];
    let inView = true;

    function imgPxToLocal(ix, iy, ox, oy, rw, rh) {
      return {
        x: ox + (ix / IMG_W) * rw - boxLeft,
        y: oy + (iy / IMG_H) * rh - boxTop,
      };
    }

    function resize() {
      const rect = stage.getBoundingClientRect();
      const sw = Math.max(1, rect.width);
      const sh = Math.max(1, rect.height);
      const imgAspect = IMG_W / IMG_H;
      const boxAspect = sw / sh;
      let rw, rh;
      if (boxAspect > imgAspect) {
        rw = sw;
        rh = sw / imgAspect;
      } else {
        rh = sh;
        rw = sh * imgAspect;
      }
      const ox = (sw - rw) * 0.5;
      const oy = (sh - rh) * 0.5;
      scale = rw / IMG_W;

      // Position & size canvas strictly to the spark bounding box
      boxLeft = Math.floor(ox + (BOX.x0 / IMG_W) * rw);
      boxTop = Math.floor(oy + (BOX.y0 / IMG_H) * rh);
      boxW = Math.max(2, Math.ceil(((BOX.x1 - BOX.x0) / IMG_W) * rw));
      boxH = Math.max(2, Math.ceil(((BOX.y1 - BOX.y0) / IMG_H) * rh));

      dpr = Math.min(window.devicePixelRatio || 1, 1.5);
      canvas.style.left = boxLeft + "px";
      canvas.style.top = boxTop + "px";
      canvas.style.width = boxW + "px";
      canvas.style.height = boxH + "px";
      canvas.width = Math.round(boxW * dpr);
      canvas.height = Math.round(boxH * dpr);

      projectedStrands = SPARK_STRANDS.map((s) => {
        const pts = s.pts.map(([ix, iy]) => imgPxToLocal(ix, iy, ox, oy, rw, rh));
        const cumLen = [0];
        let acc = 0;
        for (let i = 1; i < pts.length; i++) {
          acc += Math.hypot(pts[i].x - pts[i - 1].x, pts[i].y - pts[i - 1].y);
          cumLen.push(acc);
        }
        return {
          triggerT: s.triggerT,
          duration: s.duration,
          weight: s.weight,
          phase: s.phase,
          pts,
          cumLen,
          totalLen: Math.max(1, acc),
        };
      });

      contactPts = [
        imgPxToLocal(CONTACT_HUMAN[0], CONTACT_HUMAN[1], ox, oy, rw, rh),
        imgPxToLocal(CONTACT_ROBOT_TIP[0], CONTACT_ROBOT_TIP[1], ox, oy, rw, rh),
        imgPxToLocal(CONTACT_ROBOT_KNUCKLE[0], CONTACT_ROBOT_KNUCKLE[1], ox, oy, rw, rh),
      ];
    }

    function pointAtDist(strand, d) {
      const target = Math.max(0, Math.min(strand.totalLen, d));
      const { pts, cumLen } = strand;
      for (let i = 1; i < cumLen.length; i++) {
        if (cumLen[i] >= target) {
          const seg = Math.max(0.0001, cumLen[i] - cumLen[i - 1]);
          const t = (target - cumLen[i - 1]) / seg;
          return {
            x: pts[i - 1].x + (pts[i].x - pts[i - 1].x) * t,
            y: pts[i - 1].y + (pts[i].y - pts[i - 1].y) * t,
          };
        }
      }
      return pts[pts.length - 1];
    }

    function strokeSeg(strand, dStart, dEnd, width, color) {
      if (dEnd <= dStart || strand.pts.length < 2) return;
      const p0 = pointAtDist(strand, dStart);
      ctx.beginPath();
      ctx.moveTo(p0.x, p0.y);
      for (let i = 1; i < strand.pts.length; i++) {
        if (strand.cumLen[i] > dStart && strand.cumLen[i] < dEnd) {
          ctx.lineTo(strand.pts[i].x, strand.pts[i].y);
        }
      }
      const p1 = pointAtDist(strand, dEnd);
      ctx.lineTo(p1.x, p1.y);
      ctx.lineWidth = width;
      ctx.strokeStyle = color;
      ctx.stroke();
    }

    function drawGlowDot(p, radius, alpha) {
      if (!p || alpha <= 0.02) return;
      const g = ctx.createRadialGradient(p.x, p.y, 0, p.x, p.y, radius);
      g.addColorStop(0, `rgba(255, 255, 255, ${alpha})`);
      g.addColorStop(0.45, `rgba(105, 215, 255, ${alpha * 0.48})`);
      g.addColorStop(1, "rgba(60, 165, 255, 0)");
      ctx.fillStyle = g;
      ctx.beginPath();
      ctx.arc(p.x, p.y, radius, 0, Math.PI * 2);
      ctx.fill();
    }

    let lastFrameMs = 0;
    function drawSpark(nowMs) {
      if (!projectedStrands.length) return;
      const sc = Math.max(0.45, scale);
      const cycle = (nowMs % 1250) / 1250;

      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      ctx.clearRect(0, 0, boxW, boxH);
      ctx.globalCompositeOperation = "lighter";
      ctx.lineCap = "round";
      ctx.lineJoin = "round";

      for (let i = 0; i < projectedStrands.length; i++) {
        const s = projectedStrands[i];
        const w = s.weight;

        const crackle =
          0.52 +
          0.26 * Math.sin(nowMs * 0.041 + s.phase * 1.7) +
          0.22 * Math.cos(nowMs * 0.093 + s.phase * 2.9);

        // 1) Lightweight soft glow along the entire painted strand (no shadowBlur!)
        strokeSeg(s, 0, s.totalLen, Math.max(1.4, 5.2 * w * sc), `rgba(76, 196, 255, ${0.18 * crackle})`);

        // 2) Cascading traveling surge along each strand
        const localT = (cycle - s.triggerT) / s.duration;
        if (localT >= 0 && localT <= 1.25) {
          const head = Math.min(1, localT * 1.15);
          const tail = Math.max(0, head - 0.5);
          const fade = localT > 0.85 ? Math.max(0, 1 - (localT - 0.85) / 0.4) : 1;

          // Wide soft cyan halo pass
          strokeSeg(s, tail * s.totalLen, head * s.totalLen, Math.max(2.2, 7.2 * w * sc), `rgba(82, 204, 255, ${0.34 * fade})`);
          // Tight bright white-cyan core pass
          strokeSeg(s, tail * s.totalLen, head * s.totalLen, Math.max(0.75, 1.8 * w * sc), `rgba(246, 253, 255, ${0.92 * fade})`);
        }
      }

      // 3) Synchronized fingertip contact glows
      const humanAlpha = cycle < 0.26 ? 0.82 * (1 - cycle / 0.26) + 0.2 : 0.2;
      const tipAlpha =
        cycle > 0.36 && cycle < 0.64
          ? 0.72 * Math.sin(((cycle - 0.36) / 0.28) * Math.PI) + 0.12
          : 0.12;
      const knuckleAlpha =
        cycle > 0.54 && cycle < 0.88
          ? 0.88 * Math.sin(((cycle - 0.54) / 0.34) * Math.PI) + 0.18
          : 0.18;

      drawGlowDot(contactPts[0], Math.max(5, 11 * sc), humanAlpha);
      drawGlowDot(contactPts[1], Math.max(4, 8.5 * sc), tipAlpha);
      drawGlowDot(contactPts[2], Math.max(5.5, 12.5 * sc), knuckleAlpha);
    }

    let rafId = 0;
    function frame(nowMs) {
      rafId = 0;
      if (!inView || document.hidden || isDarkTheme() || prefersReducedMotion()) return;

      // Smooth ~30fps cap (imperceptible difference for electric shimmer, 2x less work)
      if (nowMs - lastFrameMs >= 32) {
        lastFrameMs = nowMs;
        drawSpark(nowMs);
      }
      rafId = requestAnimationFrame(frame);
    }

    function syncRunning() {
      if (!inView || isDarkTheme() || document.hidden || prefersReducedMotion()) {
        if (rafId) {
          cancelAnimationFrame(rafId);
          rafId = 0;
        }
        return;
      }
      if (!rafId) {
        resize();
        rafId = requestAnimationFrame(frame);
      }
    }

    if ("IntersectionObserver" in window) {
      const io = new IntersectionObserver(
        (entries) => {
          inView = entries[0]?.isIntersecting !== false;
          syncRunning();
        },
        { threshold: 0.01 }
      );
      io.observe(container);
    }

    resize();
    syncRunning();

    window.addEventListener("resize", resize, { passive: true });
    document.addEventListener("visibilitychange", syncRunning);

    const mo = new MutationObserver(syncRunning);
    mo.observe(document.documentElement, { attributes: true, attributeFilter: ["data-dark-style"] });
  }

  function initHeroSpark() {
    mountSparkStage(document.querySelector("body.is-home .sky"), true);
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initHeroSpark, { once: true });
  } else {
    initHeroSpark();
  }
})();

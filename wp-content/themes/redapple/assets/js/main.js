/* ==========================================================================
   SCYAVURU — site scripts
   ========================================================================== */
(function () {
  "use strict";

  /* ------------------------------------------------------------------
     HERO BACKGROUND SLIDER
     - Each .hero-slide declares data-image (poster) and optional data-video.
     - The poster image is shown immediately as a preview.
     - If a video is present, it buffers in the background and fades in /
       plays once ready ("preview first, then video").
     - Slides can be image+video OR image-only; the nav + headline design
       stay identical on every slide.
     - Add more slides by adding more .hero-slide elements (see index.html).
     ------------------------------------------------------------------ */
  function initHeroSlider() {
    var slider = document.getElementById("heroSlider");
    if (!slider) return;

    var slides = Array.prototype.slice.call(slider.querySelectorAll(".hero-slide"));
    if (!slides.length) return;

    var dotsWrap = document.getElementById("heroDots");
    var prevBtn = document.querySelector(".hero-prev");
    var nextBtn = document.querySelector(".hero-next");

    // Overlay text elements — swapped per slide from each slide's data-title / data-subtitle
    var titleEl = document.querySelector(".hero-content .hero-title");
    var subEl = document.querySelector(".hero-content .hero-subtitle");
    function syncSlideText(slide) {
      if (titleEl) titleEl.textContent = slide.getAttribute("data-title") || "";
      if (subEl) subEl.textContent = slide.getAttribute("data-subtitle") || "";
    }

    var AUTOPLAY_MS = 8000; // time each slide stays before advancing
    var current = 0;
    var timer = null;

    // Build media + dots for every slide
    slides.forEach(function (slide, i) {
      var imgSrc = slide.getAttribute("data-image");
      var vidSrc = slide.getAttribute("data-video");

      if (imgSrc) {
        var poster = document.createElement("img");
        poster.className = "slide-media slide-poster";
        poster.src = imgSrc;
        poster.alt = "";
        poster.loading = i === 0 ? "eager" : "lazy";
        slide.appendChild(poster);
      }

      if (vidSrc) {
        var video = document.createElement("video");
        video.className = "slide-media slide-video";
        video.muted = true;
        video.loop = true;
        video.playsInline = true;
        video.setAttribute("playsinline", "");
        video.setAttribute("muted", "");
        video.preload = "auto";
        if (imgSrc) video.poster = imgSrc;

        var source = document.createElement("source");
        source.src = vidSrc;
        source.type = "video/mp4";
        video.appendChild(source);
        slide.appendChild(video);

        // Fade the video in only once it actually starts painting frames
        video.addEventListener("playing", function () {
          slide.classList.add("video-playing");
        });
      }

      if (dotsWrap) {
        var dot = document.createElement("button");
        dot.type = "button";
        dot.className = "hero-dot" + (i === 0 ? " is-active" : "");
        dot.setAttribute("role", "tab");
        dot.setAttribute("aria-label", "Show slide " + (i + 1));
        dot.addEventListener("click", function () { goTo(i, true); });
        dotsWrap.appendChild(dot);
      }
    });

    function playVideo(slide) {
      var v = slide.querySelector(".slide-video");
      if (!v) return;
      try { v.currentTime = 0; } catch (e) {}
      var p = v.play();
      if (p && typeof p.catch === "function") { p.catch(function () {}); }
    }

    function stopVideo(slide) {
      var v = slide.querySelector(".slide-video");
      if (v) { v.pause(); slide.classList.remove("video-playing"); }
    }

    function setActive(idx) {
      if (idx === current) return;
      slides[current].classList.remove("is-active");
      stopVideo(slides[current]);
      if (dotsWrap) dotsWrap.children[current].classList.remove("is-active");

      current = idx;

      slides[current].classList.add("is-active");
      syncSlideText(slides[current]);
      playVideo(slides[current]);
      if (dotsWrap) dotsWrap.children[current].classList.add("is-active");
    }

    function goTo(idx, userTriggered) {
      var n = slides.length;
      setActive(((idx % n) + n) % n);
      if (userTriggered) restartAutoplay();
    }
    function next() { goTo(current + 1, false); }
    function prev() { goTo(current - 1, false); }

    function restartAutoplay() {
      if (timer) { clearInterval(timer); timer = null; }
      if (slides.length > 1) { timer = setInterval(next, AUTOPLAY_MS); }
    }

    // Single slide → no controls needed
    if (slides.length <= 1) {
      [prevBtn, nextBtn, dotsWrap].forEach(function (el) {
        if (el) el.style.display = "none";
      });
    } else {
      if (nextBtn) nextBtn.addEventListener("click", function () { next(); restartAutoplay(); });
      if (prevBtn) prevBtn.addEventListener("click", function () { prev(); restartAutoplay(); });
    }

    // Pause autoplay while the tab is hidden
    document.addEventListener("visibilitychange", function () {
      if (document.hidden) { if (timer) { clearInterval(timer); timer = null; } }
      else { restartAutoplay(); }
    });

    // Kick off: poster of slide 0 is already visible; start its video + timer
    slides[0].classList.add("is-active");
    syncSlideText(slides[0]);
    playVideo(slides[0]);
    restartAutoplay();
  }

  /* ------------------------------------------------------------------
     Close the mobile navbar after a link is tapped
     ------------------------------------------------------------------ */
  function initMobileNavClose() {
    document.addEventListener("click", function (e) {
      var link = e.target.closest(".hero-menu .nav-link");
      if (!link) return;
      var collapse = document.getElementById("heroNav");
      if (collapse && collapse.classList.contains("show") && window.bootstrap) {
        window.bootstrap.Collapse.getOrCreateInstance(collapse).hide();
      }
    });
  }

  /* ------------------------------------------------------------------
     SECTION 5 — SCROLL-DRIVEN TIMELINE
     Edit the copy for each year here. Only 1980 came from Figma;
     replace the 1985–2013 text with your real milestone copy.
     ------------------------------------------------------------------ */
  var TIMELINE_DATA = [
    {
      year: "1980",
      title: "Three Generations of Authentic Sicilian Excellence",
      text: "For more than three generations, the Tortorici Tornambè family has cultivated the land of Sicily with passion, transforming its finest harvests into gourmet specialties that embody the authentic spirit of our island. Every recipe begins with respect for nature, carefully selected ingredients and a commitment to preserving a tradition that continues to evolve."
    },
    {
      year: "1985",
      title: "Three Generations of Authentic Sicilian Excellence",
      text: "[Placeholder — 1985] Add the milestone for this year: how the craft grew, the recipes refined, and the roots deepened across the Sicilian countryside."
    },
    {
      year: "1990",
      title: "Three Generations of Authentic Sicilian Excellence",
      text: "[Placeholder — 1990] Add the milestone for this year: new products, a wider reach, and the artisanal process that set Scyavuru apart."
    },
    {
      year: "1998",
      title: "Three Generations of Authentic Sicilian Excellence",
      text: "[Placeholder — 1998] Add the milestone for this year: a step toward modern production while preserving the authentic, hand-crafted character."
    },
    {
      year: "2005",
      title: "Three Generations of Authentic Sicilian Excellence",
      text: "[Placeholder — 2005] Add the milestone for this year: growing recognition, international quality standards, and expanding partnerships."
    },
    {
      year: "2013",
      title: "Three Generations of Authentic Sicilian Excellence",
      text: "[Placeholder — 2013] Add the milestone for this year: the modern era of Scyavuru — sustainable, certified and true to its Sicilian origins."
    }
  ];

  function initTimeline() {
    var section = document.getElementById("story");
    if (!section) return;

    var years = Array.prototype.slice.call(section.querySelectorAll(".tl-year"));
    var content = document.getElementById("tlContent");
    var titleEl = document.getElementById("tlTitle");
    var textEl = document.getElementById("tlText");
    var N = TIMELINE_DATA.length;
    var current = 0;
    var ticking = false;

    function render(idx) {
      if (idx === current) return;
      current = idx;
      years.forEach(function (y, k) { y.classList.toggle("is-active", k === idx); });

      // restart the fade-in
      content.classList.remove("is-in");
      void content.offsetWidth;                 // reflow to replay the transition
      titleEl.textContent = TIMELINE_DATA[idx].title;
      textEl.textContent = TIMELINE_DATA[idx].text;
      content.classList.add("is-in");
    }

    function activeIndex() {
      var vh = window.innerHeight;
      var total = section.offsetHeight - vh;     // scrollable distance while pinned
      if (total <= 0) return 0;
      var scrolled = Math.min(Math.max(-section.getBoundingClientRect().top, 0), total);
      var p = scrolled / total;
      return Math.min(N - 1, Math.floor(p * N));
    }

    function onScroll() {
      if (ticking) return;
      ticking = true;
      window.requestAnimationFrame(function () {
        render(activeIndex());
        ticking = false;
      });
    }

    // Click a year → scroll to the middle of that step
    years.forEach(function (y, k) {
      y.addEventListener("click", function () {
        var total = section.offsetHeight - window.innerHeight;
        var target = section.offsetTop + ((k + 0.5) / N) * total;
        window.scrollTo({ top: target, behavior: "smooth" });
      });
    });

    window.addEventListener("scroll", onScroll, { passive: true });
    window.addEventListener("resize", onScroll);
    onScroll();
  }

  /* ------------------------------------------------------------------
     SECTION 6 — BRANDS PRODUCT CAROUSEL
     ------------------------------------------------------------------ */
  function initBrandsCarousel() {
    var track = document.getElementById("brandsTrack");
    if (!track) return;
    var prev = document.querySelector(".brands-prev");
    var next = document.querySelector(".brands-next");
    var AUTOPLAY_MS = 4000;
    var timer = null;

    function step() {
      var card = track.querySelector(".brand-card");
      if (!card) return track.clientWidth;
      var styles = getComputedStyle(track);
      var gap = parseFloat(styles.columnGap || styles.gap) || 24;
      return card.getBoundingClientRect().width + gap;
    }
    function atEnd() { return track.scrollLeft + track.clientWidth >= track.scrollWidth - 2; }
    function atStart() { return track.scrollLeft <= 2; }
    function goNext() {
      if (atEnd()) track.scrollTo({ left: 0, behavior: "smooth" });
      else track.scrollBy({ left: step(), behavior: "smooth" });
    }
    function goPrev() {
      if (atStart()) track.scrollTo({ left: track.scrollWidth, behavior: "smooth" });
      else track.scrollBy({ left: -step(), behavior: "smooth" });
    }
    function start() { stop(); timer = setInterval(goNext, AUTOPLAY_MS); }
    function stop() { if (timer) { clearInterval(timer); timer = null; } }

    if (next) next.addEventListener("click", function () { goNext(); start(); });
    if (prev) prev.addEventListener("click", function () { goPrev(); start(); });

    var carousel = track.closest(".brands-carousel") || track;
    carousel.addEventListener("mouseenter", stop);
    carousel.addEventListener("mouseleave", start);
    track.addEventListener("touchstart", stop, { passive: true });
    track.addEventListener("touchend", start, { passive: true });
    document.addEventListener("visibilitychange", function () {
      if (document.hidden) stop(); else start();
    });

    start();
  }

  /* ------------------------------------------------------------------
     SECTION 9 — BLOG SLIDER (arrows + autoplay, pause on hover)
     ------------------------------------------------------------------ */
  function initBlogCarousel() {
    var track = document.getElementById("blogTrack");
    if (!track) return;
    var prev = document.querySelector(".blog-prev");
    var next = document.querySelector(".blog-next");
    var AUTOPLAY_MS = 4000;
    var timer = null;

    // ---- Infinite loop setup -------------------------------------------
    // Duplicate the original cards once so the row can scroll forever. When
    // the scroll enters the cloned copy, we snap back by exactly one set —
    // invisible because the content is identical — so it keeps sliding in one
    // direction and never rewinds or shows a partial card on either edge.
    var originals = Array.prototype.slice.call(track.querySelectorAll(".blog-card"));
    var COUNT = originals.length;
    if (COUNT > 0) {
      originals.forEach(function (card) {
        var clone = card.cloneNode(true);
        clone.setAttribute("aria-hidden", "true");
        clone.classList.add("is-clone");
        track.appendChild(clone);
      });
    }
    // scroll-snap fights the seamless jump-back, so drive it manually instead.
    track.style.scrollSnapType = "none";

    var idx = 0;          // current aligned card index
    var normTimer = null;

    function step() {
      var card = track.querySelector(".blog-card");
      if (!card) return track.clientWidth;
      var styles = getComputedStyle(track);
      var gap = parseFloat(styles.columnGap || styles.gap) || 28;
      return card.getBoundingClientRect().width + gap;
    }
    function jumpTo(i) { track.scrollTo({ left: i * step(), behavior: "auto" }); }
    function glideTo(i) { track.scrollTo({ left: i * step(), behavior: "smooth" }); }

    // Once a slide settles, fold idx back into [0, COUNT) and snap by whole
    // sets — invisible because every card sits above its identical clone. This
    // is what makes the loop endless with no rewind and no partial-card edges.
    function normalize() {
      var n = ((idx % COUNT) + COUNT) % COUNT;
      if (n !== idx) { idx = n; jumpTo(idx); }
    }
    if ("onscrollend" in window) {
      track.addEventListener("scrollend", normalize);
    } else {
      // Fallback for browsers without scrollend: debounce after each move.
      track.addEventListener("scroll", function () {
        if (normTimer) clearTimeout(normTimer);
        normTimer = setTimeout(normalize, 140);
      }, { passive: true });
    }

    function goNext() {
      if (COUNT < 2) return;
      if (idx >= COUNT) { idx -= COUNT; jumpTo(idx); }   // fold in before stepping
      idx += 1;
      glideTo(idx);                                       // glides one card, into the clones at the seam
    }
    function goPrev() {
      if (COUNT < 2) return;
      // Hop forward one whole set first (invisible) so the previous card can
      // slide in from the left instead of clamping at 0.
      if (idx <= 0) { idx += COUNT; jumpTo(idx); }
      idx -= 1;
      glideTo(idx);
    }

    function start() { stop(); timer = setInterval(goNext, AUTOPLAY_MS); }
    function stop() { if (timer) { clearInterval(timer); timer = null; } }

    // Keep the position aligned if the layout changes (e.g. window resize).
    window.addEventListener("resize", function () { jumpTo(idx); });

    if (next) next.addEventListener("click", function () { goNext(); start(); });
    if (prev) prev.addEventListener("click", function () { goPrev(); start(); });

    // Pause autoplay while hovering or interacting; resume after
    var carousel = track.closest(".blog-carousel") || track;
    carousel.addEventListener("mouseenter", stop);
    carousel.addEventListener("mouseleave", start);
    track.addEventListener("touchstart", stop, { passive: true });
    track.addEventListener("touchend", start, { passive: true });
    document.addEventListener("visibilitychange", function () {
      if (document.hidden) stop(); else start();
    });

    start();
  }

  /* ------------------------------------------------------------------
     STICKY HEADER — the fixed navbar gains a translucent background
     (#00000066) once the page is scrolled away from the very top.
     ------------------------------------------------------------------ */
  function initStickyHeader() {
    var nav = document.querySelector(".hero-navbar");
    if (!nav) return;
    var THRESHOLD = 40;
    function onScroll() {
      var y = window.pageYOffset || document.documentElement.scrollTop || 0;
      nav.classList.toggle("is-scrolled", y > THRESHOLD);
    }
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }

  /* ------------------------------------------------------------------
     OUR PRODUCTION SLIDER (our-history.html) — arrow-driven, looping.
     Each slide is a full-width facility card; the track slides by 100%.
     ------------------------------------------------------------------ */
  function initProductionSlider() {
    var track = document.getElementById("prodTrack");
    if (!track) return;
    var slides = track.querySelectorAll(".prod-slide");
    if (slides.length < 2) return;                 // nothing to slide
    var prev = document.querySelector(".prod-prev");
    var next = document.querySelector(".prod-next");
    var i = 0;
    function go(n) {
      i = (n + slides.length) % slides.length;
      track.style.transform = "translateX(" + (-i * 100) + "%)";
    }
    if (next) next.addEventListener("click", function () { go(i + 1); });
    if (prev) prev.addEventListener("click", function () { go(i - 1); });
    go(0);
  }

  /* ------------------------------------------------------------------
     SECTION 10 — CONTACT FORM (front-end only; wire up your backend)
     ------------------------------------------------------------------ */
  function initContactForm() {
    var form = document.querySelector(".contact-form");
    if (!form) return;
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      if (!form.checkValidity()) { form.reportValidity(); return; }
      // TODO: send the form data to your endpoint here.
      form.reset();
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", function () {
      initHeroSlider();
      initMobileNavClose();
      initTimeline();
      initBrandsCarousel();
      initBlogCarousel();
      initStickyHeader();
      initProductionSlider();
      initContactForm();
    });
  } else {
    initHeroSlider();
    initMobileNavClose();
    initTimeline();
    initBrandsCarousel();
    initBlogCarousel();
    initContactForm();
  }
})();

/**
 * Blog listing — category filtering and paging without a full reload.
 *
 * The page is already rendered correctly by PHP, and every control is a real
 * link with a real URL. This only intercepts those links: it fetches the next
 * view over AJAX, swaps the grid and the pager, and pushes the same URL into
 * the address bar. With JavaScript off (or if a request fails) the links keep
 * working as ordinary navigation.
 *
 * @package redapple
 */
(function () {
  "use strict";

  var listing = document.querySelector("[data-blog-listing]");

  // No enhancement without fetch(): the links are real, so an older browser
  // simply navigates instead of filtering in place.
  if (!listing || typeof window.scyBlog === "undefined" || !window.fetch || !window.URLSearchParams) {
    return;
  }

  var cardsEl = listing.querySelector("#blogCards");
  var wrapEl = listing.querySelector(".blog-cards-wrap");
  var pagerEl = listing.querySelector("#blogPager");
  var asideEl = listing.querySelector(".blog-aside");

  if (!cardsEl || !wrapEl || !pagerEl) {
    return;
  }

  var state = {
    cat: listing.getAttribute("data-cat") || "all",
    page: parseInt(listing.getAttribute("data-page"), 10) || 1,
    busy: false
  };

  /* ------------------------------------------------------------ Sidebar UI */

  var accItems = Array.prototype.slice.call(listing.querySelectorAll(".blog-acc"));

  /**
   * Mark the selected category, open only its accordion.
   *
   * @param {string} cat Category slug, or "all".
   */
  function paintSidebar(cat) {
    if (!asideEl) {
      return;
    }

    asideEl.querySelectorAll(".blog-acc-list a").forEach(function (link) {
      link.classList.remove("is-active");
    });

    accItems.forEach(function (acc) {
      var isParent = acc.getAttribute("data-cat") === cat;
      var child = acc.querySelector('.blog-acc-list a[data-cat="' + cssEscape(cat) + '"]');
      var open = isParent || !!child;

      acc.classList.toggle("is-active", open);
      if (open) {
        acc.setAttribute("open", "");
      } else {
        acc.removeAttribute("open");
      }

      if (child) {
        child.classList.add("is-active");
      }
    });
  }

  /**
   * Minimal attribute-selector escaping for category slugs.
   *
   * @param {string} value Raw slug.
   * @return {string}
   */
  function cssEscape(value) {
    return String(value).replace(/["\\]/g, "\\$&");
  }

  /* --------------------------------------------------------------- Fetching */

  /**
   * Load a view and swap it in.
   *
   * @param {string}  cat      Category slug, or "all".
   * @param {number}  page     Page number.
   * @param {string}  url      URL to push into the address bar.
   * @param {boolean} scroll   Scroll the listing into view afterwards.
   */
  function load(cat, page, url, scroll) {
    if (state.busy) {
      return;
    }

    state.busy = true;
    wrapEl.classList.add("is-loading");

    var body = new URLSearchParams();
    body.append("action", "scy_blog_filter");
    body.append("nonce", window.scyBlog.nonce);
    body.append("cat", cat);
    body.append("page", page);

    window
      .fetch(window.scyBlog.ajaxUrl, {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
        body: body.toString()
      })
      .then(function (response) {
        return response.json();
      })
      .then(function (payload) {
        if (!payload || !payload.success || !payload.data) {
          throw new Error("Unexpected response");
        }

        var data = payload.data;

        cardsEl.innerHTML = data.cards;
        pagerEl.innerHTML = data.pager;
        pagerEl.style.display = data.totalPages > 1 ? "" : "none";

        state.cat = cat;
        state.page = data.page;

        listing.setAttribute("data-cat", cat);
        listing.setAttribute("data-page", data.page);

        paintSidebar(cat);

        if (window.history && window.history.pushState) {
          window.history.pushState({ cat: cat, page: data.page }, "", url || data.url);
        }

        if (scroll) {
          scrollToListing();
        }
      })
      .catch(function () {
        // Give up on the enhancement and just follow the link.
        if (url) {
          window.location.href = url;
        }
      })
      .then(function () {
        state.busy = false;
        wrapEl.classList.remove("is-loading");
      });
  }

  /**
   * Bring the top of the listing into view, clearing the fixed navbar.
   */
  function scrollToListing() {
    var y = listing.getBoundingClientRect().top + window.pageYOffset - 90;
    window.scrollTo({ top: y, behavior: "smooth" });
  }

  /* --------------------------------------------------------------- Bindings */

  // A <summary> swallows clicks to toggle the <details>; take that over so the
  // category title both selects and opens, exactly like the static design.
  listing.querySelectorAll(".blog-acc > summary").forEach(function (summary) {
    summary.addEventListener("click", function (event) {
      event.preventDefault();

      var link = summary.querySelector(".blog-acc-link");
      if (!link) {
        return;
      }

      load(link.getAttribute("data-cat"), 1, link.getAttribute("href"), false);
    });
  });

  // Sub-category links.
  listing.querySelectorAll(".blog-acc-list a[data-cat]").forEach(function (link) {
    link.addEventListener("click", function (event) {
      if (event.metaKey || event.ctrlKey || event.shiftKey || 1 === event.button) {
        return; // Let the browser open it in a new tab.
      }

      event.preventDefault();
      load(link.getAttribute("data-cat"), 1, link.getAttribute("href"), false);
    });
  });

  // Pager arrows are re-rendered on every load, so listen on the container.
  pagerEl.addEventListener("click", function (event) {
    var link = event.target.closest("a.blog-pager-btn");

    if (!link || !pagerEl.contains(link)) {
      return;
    }

    if (event.metaKey || event.ctrlKey || event.shiftKey || 1 === event.button) {
      return;
    }

    event.preventDefault();
    load(state.cat, parseInt(link.getAttribute("data-page"), 10) || 1, link.getAttribute("href"), true);
  });

  // Back / forward through the filtered views.
  window.addEventListener("popstate", function (event) {
    var entry = event.state;

    if (!entry || typeof entry.cat === "undefined") {
      return;
    }

    load(entry.cat, entry.page || 1, null, false);
  });

  // Seed the first history entry so the first Back returns here.
  if (window.history && window.history.replaceState) {
    window.history.replaceState({ cat: state.cat, page: state.page }, "", window.location.href);
  }
})();

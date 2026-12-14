(function () {
  "use strict";
  var $ = function (sel, root) { return (root || document).querySelector(sel); };
  var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
  var ICONS = {
    success: '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
    error: '<path d="M12 6.5v7"/><path d="M12 17.5h.01"/>',
    info: '<circle cx="12" cy="12" r="9.5"/><path d="M12 11v6"/><path d="M12 7.5h.01"/>'
  };
  function toast(type, message) {
    var wrap = $("[data-toasts]");
    if (!wrap) return;
    var kind = ICONS[type] ? type : "info";
    var el = document.createElement("div");
    el.className = "toast toast-" + kind;
    el.setAttribute("role", kind === "error" ? "alert" : "status");
    el.innerHTML = '<span class="toast-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + ICONS[kind] + "</svg></span><span></span>";
    el.lastChild.textContent = message;
    wrap.innerHTML = "";
    wrap.appendChild(el);
    clearTimeout(toast.timer);
    toast.timer = setTimeout(function () {
      el.classList.add("is-leaving");
      setTimeout(function () { el.remove(); }, 220);
    }, 2800);
  }
  window.TailTown = { toast: toast };
  var flash = $("#flash");
  if (flash) toast(flash.dataset.type, flash.dataset.message);
  function setCartCount(n) {
    $$("[data-cart-count]").forEach(function (badge) {
      badge.textContent = n;
      badge.classList.toggle("hidden", !n);
      badge.classList.remove("bump");
      void badge.offsetWidth;
      badge.classList.add("bump");
    });
    $$("[data-cart-link]").forEach(function (link) { link.setAttribute("aria-label", "Shopping cart, " + n + (n === 1 ? " item" : " items")); });
  }
  document.addEventListener("submit", function (ev) {
    var form = ev.target.closest("[data-cart-form]");
    if (!form || !window.fetch) return;
    ev.preventDefault();
    var btn = form.querySelector("[type=submit]");
    if (btn) btn.disabled = true;
    fetch(form.action, { method: "POST", body: new FormData(form), headers: { Accept: "application/json" }, credentials: "same-origin" })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        toast(data.ok ? "success" : "error", data.message);
        if (data.ok) setCartCount(data.count);
      })
      .catch(function () { toast("error", "Something went wrong. Please try again."); })
      .then(function () { if (btn) btn.disabled = false; });
  });
  document.addEventListener("click", function (ev) {
    var na = ev.target.closest("[data-unavailable]");
    if (na) { ev.preventDefault(); toast("error", na.dataset.unavailable || "Pet not available"); }
  });
  var menuBtn = $("[data-menu-toggle]");
  if (menuBtn) {
    menuBtn.addEventListener("click", function () {
      var menu = $("#mobile-menu");
      var open = menu.classList.toggle("hidden") === false;
      menuBtn.setAttribute("aria-expanded", open);
      menuBtn.setAttribute("aria-label", open ? "Close menu" : "Open menu");
      $("[data-menu-open]").classList.toggle("hidden", open);
      $("[data-menu-close]").classList.toggle("hidden", !open);
    });
  }
  $$("[data-dropdown]").forEach(function (dd) {
    var btn = $("[data-dropdown-toggle]", dd);
    var menu = $("[data-dropdown-menu]", dd);
    function set(open) {
      menu.classList.toggle("hidden", !open);
      menu.classList.toggle("flex", open);
      btn.setAttribute("aria-expanded", open);
    }
    btn.addEventListener("click", function () { set(menu.classList.contains("hidden")); });
    document.addEventListener("click", function (ev) { if (!dd.contains(ev.target)) set(false); });
    document.addEventListener("keydown", function (ev) { if (ev.key === "Escape") set(false); });
  });
  var hero = $("[data-hero]");
  if (hero) {
    var slides = $$(".hero-slide", hero);
    var dots = $$(".hero-dot", hero);
    var index = 0;
    var timer;
    var show = function (i) {
      index = (i + slides.length) % slides.length;
      slides.forEach(function (s, k) { s.classList.toggle("is-active", k === index); });
      dots.forEach(function (d, k) { d.setAttribute("aria-current", k === index ? "true" : "false"); });
      hero.style.backgroundColor = slides[index].dataset.bg;
      hero.classList.toggle("hero-orange", slides[index].dataset.tone === "orange");
    };
    var play = function () { clearInterval(timer); timer = setInterval(function () { show(index + 1); }, 6000); };
    $("[data-hero-prev]", hero).addEventListener("click", function () { show(index - 1); play(); });
    $("[data-hero-next]", hero).addEventListener("click", function () { show(index + 1); play(); });
    dots.forEach(function (d, k) { d.addEventListener("click", function () { show(k); play(); }); });
    hero.addEventListener("mouseenter", function () { clearInterval(timer); });
    hero.addEventListener("mouseleave", play);
    hero.addEventListener("focusin", function () { clearInterval(timer); });
    show(0);
    if (slides.length > 1 && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) play();
  }
  var formatMMK = function (n) { return Number(n).toLocaleString("en-US") + " MMK"; };
  $$("[data-range]").forEach(function (range) {
    var label = $("[data-range-label]");
    var update = function () {
      range.style.setProperty("--fill", (range.value / range.max * 100) + "%");
      range.setAttribute("aria-valuetext", "Up to " + formatMMK(range.value));
      if (label) label.textContent = "0 – " + formatMMK(range.value);
    };
    range.addEventListener("input", update);
    update();
  });
  var panel = $("[data-filter-panel]");
  var backdrop = $("[data-filter-backdrop]");
  if (panel) {
    var setSheet = function (open) {
      panel.classList.toggle("is-open", open);
      if (backdrop) backdrop.classList.toggle("is-open", open);
      document.body.style.overflow = open ? "hidden" : "";
      if (open) { var close = $("[data-filter-close]", panel); if (close) close.focus(); }
    };
    $$("[data-filter-open]").forEach(function (b) { b.addEventListener("click", function () { setSheet(true); }); });
    $$("[data-filter-close]").forEach(function (b) { b.addEventListener("click", function () { setSheet(false); }); });
    if (backdrop) backdrop.addEventListener("click", function () { setSheet(false); });
    document.addEventListener("keydown", function (ev) { if (ev.key === "Escape") setSheet(false); });
  }
  $$("[data-qty]").forEach(function (box) {
    var input = $("input", box);
    var minus = $("[data-step='-1']", box);
    var plus = $("[data-step='1']", box);
    var min = Number(input.min) || 1;
    var max = Number(input.max) || 99;
    var sync = function () {
      minus.setAttribute("aria-disabled", Number(input.value) <= min);
      plus.setAttribute("aria-disabled", Number(input.value) >= max);
    };
    [minus, plus].forEach(function (b) {
      b.addEventListener("click", function () {
        var v = Math.min(max, Math.max(min, Number(input.value) + Number(b.dataset.step)));
        input.value = v;
        sync();
      });
    });
    sync();
  });
  var gallery = $("[data-gallery]");
  if (gallery) {
    var main = $(".gallery-main img", gallery);
    $$("[data-shot]", gallery).forEach(function (thumb) {
      thumb.addEventListener("click", function () {
        $$("[data-shot]", gallery).forEach(function (t) { t.setAttribute("aria-pressed", t === thumb); t.classList.toggle("border-orange", t === thumb); t.classList.toggle("border-transparent", t !== thumb); });
        main.style.objectPosition = thumb.dataset.pos;
        main.style.transformOrigin = thumb.dataset.pos;
        main.style.transform = "scale(" + thumb.dataset.zoom + ")";
      });
    });
  }
  $$("[data-autosubmit]").forEach(function (el) {
    el.addEventListener("change", function () { el.form.submit(); });
  });
  var firstError = $(".alert-error[tabindex]");
  if (firstError) firstError.focus();
})();

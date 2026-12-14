(function () {
  "use strict";
  var $ = function (sel, root) { return (root || document).querySelector(sel); };
  var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
  var sidebar = $("#admin-sidebar");
  var sideBackdrop = $("[data-sidebar-backdrop]");
  var sideToggle = $("[data-sidebar-toggle]");
  var setSidebar = function (open) {
    sidebar.classList.toggle("is-open", open);
    sideBackdrop.classList.toggle("hidden", !open);
    sideToggle.setAttribute("aria-expanded", open);
  };
  if (sideToggle) {
    sideToggle.addEventListener("click", function () { setSidebar(!sidebar.classList.contains("is-open")); });
    sideBackdrop.addEventListener("click", function () { setSidebar(false); });
  }
  var dialog = $("[data-delete-dialog]");
  var lastTrigger = null;
  var setDialog = function (open) {
    dialog.classList.toggle("is-open", open);
    if (open) $("[data-dialog-cancel]", dialog).focus();
    else if (lastTrigger) lastTrigger.focus();
  };
  if (dialog) {
    $$("[data-delete]").forEach(function (btn) {
      btn.addEventListener("click", function () {
        lastTrigger = btn;
        $("[data-dialog-id]", dialog).value = btn.dataset.delete;
        $("[data-dialog-name]", dialog).textContent = btn.dataset.name;
        $("[data-dialog-meta]", dialog).textContent = btn.dataset.meta;
        $("[data-dialog-img]", dialog).src = btn.dataset.img;
        setDialog(true);
      });
    });
    $("[data-dialog-cancel]", dialog).addEventListener("click", function () { setDialog(false); });
    dialog.addEventListener("click", function (ev) { if (ev.target === dialog) setDialog(false); });
    document.addEventListener("keydown", function (ev) {
      if (ev.key === "Escape" && dialog.classList.contains("is-open")) setDialog(false);
      if (ev.key === "Tab" && dialog.classList.contains("is-open")) {
        var items = $$("button", dialog);
        var first = items[0], last = items[items.length - 1];
        if (ev.shiftKey && document.activeElement === first) { ev.preventDefault(); last.focus(); }
        else if (!ev.shiftKey && document.activeElement === last) { ev.preventDefault(); first.focus(); }
      }
    });
  }
  var photo = $("[data-photo-input]");
  if (photo) {
    photo.addEventListener("change", function () {
      var file = photo.files && photo.files[0];
      if (!file) return;
      if (file.size > 2 * 1024 * 1024) {
        window.TailTown.toast("error", "The photo must be 2 MB or smaller");
        photo.value = "";
        return;
      }
      $("[data-photo-preview]").src = URL.createObjectURL(file);
    });
  }
})();

(function () {
  "use strict";

  var toastTimer = null;

  function $(id) {
    return document.getElementById(id);
  }

  function showToast(message) {
    var toast = $("toast");
    if (!toast || !message) return;
    toast.textContent = message;
    toast.hidden = false;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () {
      toast.hidden = true;
    }, 2800);
  }

  function copyToClipboard(text, successMsg) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(function () {
        showToast(successMsg);
      }).catch(function () {
        fallbackCopy(text, successMsg);
      });
    } else {
      fallbackCopy(text, successMsg);
    }
  }

  function fallbackCopy(text, successMsg) {
    var area = document.createElement("textarea");
    area.value = text;
    area.style.position = "fixed";
    area.style.opacity = "0";
    document.body.appendChild(area);
    area.select();
    try {
      document.execCommand("copy");
      showToast(successMsg);
    } catch (e) {}
    document.body.removeChild(area);
  }

  function initThemeToggle() {
    var btn = $("theme-toggle");
    if (!btn) return;
    btn.addEventListener("click", function () {
      var current = document.documentElement.getAttribute("data-theme") || "light";
      var next = current === "dark" ? "light" : "dark";
      document.documentElement.setAttribute("data-theme", next);
      try {
        localStorage.setItem("portfolio_theme", next);
      } catch (e) {}
    });
  }

  function initMobileMenu() {
    var toggle = $("mobile-menu-toggle");
    var drawer = $("mobile-drawer");
    if (!toggle || !drawer) return;

    function setOpen(open) {
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
      drawer.hidden = !open;
    }

    toggle.addEventListener("click", function () {
      setOpen(drawer.hidden);
    });

    drawer.querySelectorAll("a, button").forEach(function (el) {
      el.addEventListener("click", function () {
        setOpen(false);
      });
    });
  }

  function initCvTriggers() {
    document.querySelectorAll("[data-cv-trigger]").forEach(function (btn) {
      btn.addEventListener("click", function () {
        window.print();
      });
    });
  }

  function initCopyEmail() {
    var btn = $("copy-email-btn");
    if (!btn) return;
    btn.addEventListener("click", function () {
      var text = btn.getAttribute("data-copy-text") || "";
      var toastMsg = btn.getAttribute("data-copy-toast") || "Copied!";
      if (text) copyToClipboard(text, toastMsg);
    });
  }

  function initProjectFilters() {
    var filterBar = $("project-filters");
    var grid = $("projects-grid");
    if (!filterBar || !grid) return;

    filterBar.addEventListener("click", function (e) {
      var btn = e.target.closest("[data-filter]");
      if (!btn) return;

      var selected = btn.getAttribute("data-filter");
      filterBar.querySelectorAll("[data-filter]").forEach(function (b) {
        var active = b === btn;
        b.classList.toggle("is-active", active);
        b.setAttribute("aria-selected", active ? "true" : "false");
      });

      grid.querySelectorAll(".project-card").forEach(function (card) {
        var cat = card.getAttribute("data-category");
        var show = selected === "ALL" || cat === selected;
        card.hidden = !show;
        if (show) card.classList.add("is-visible");
      });
    });
  }

  function initProjectModal() {
    var grid = $("projects-grid");
    var modal = $("project-modal");
    var modalBody = $("modal-body");
    if (!grid || !modal || !modalBody) return;

    function closeModal() {
      if (modal.hidden) return;
      modal.hidden = true;
      document.body.style.overflow = "";
    }

    grid.addEventListener("click", function (e) {
      var trigger = e.target.closest("[data-open-modal]");
      if (!trigger) return;

      var card = trigger.closest(".project-card");
      var tpl = card ? card.querySelector(".project-modal-template") : null;
      if (!tpl) return;

      modalBody.innerHTML = "";
      modalBody.appendChild(tpl.content.cloneNode(true));
      modal.hidden = false;
      document.body.style.overflow = "hidden";

      var dialog = modal.querySelector(".modal__dialog");
      if (dialog) dialog.focus();
    });

    modal.addEventListener("click", function (e) {
      if (e.target.closest("[data-modal-close]")) {
        closeModal();
      }
    });

    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") closeModal();
    });
  }

  function initScrollSpy() {
    var sections = Array.prototype.slice.call(document.querySelectorAll("main section[id]"));
    var navLinks = Array.prototype.slice.call(document.querySelectorAll(".nav-link, .mobile-nav-link"));
    if (!("IntersectionObserver" in window)) return;

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          var id = entry.target.getAttribute("id");
          navLinks.forEach(function (link) {
            link.classList.toggle("is-active", link.getAttribute("href") === "#" + id);
          });
        });
      },
      { rootMargin: "-35% 0px -55% 0px" }
    );

    sections.forEach(function (sec) {
      if (sec.id !== "top") observer.observe(sec);
    });
  }

  function initScrollReveal() {
    var elements = document.querySelectorAll(".reveal");
    if (!("IntersectionObserver" in window)) {
      elements.forEach(function (el) {
        el.classList.add("is-visible");
      });
      return;
    }

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08 }
    );

    elements.forEach(function (el) {
      observer.observe(el);
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    initThemeToggle();
    initMobileMenu();
    initCvTriggers();
    initCopyEmail();
    initProjectFilters();
    initProjectModal();
    initScrollSpy();
    initScrollReveal();
  });
})();

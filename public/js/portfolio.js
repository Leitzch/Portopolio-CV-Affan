(function () {
  "use strict";

  var RUNTIME = window.PORTFOLIO_RUNTIME || {};
  var toastTimer = null;

  function $(id) {
    return document.getElementById(id);
  }

  function escapeHtml(str) {
    return String(str == null ? "" : str)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");
  }

  function safeUrl(url) {
    if (!url || typeof url !== "string") return "";
    var trimmed = url.trim();
    if (/^(https?:\/\/|mailto:|tel:|\/|\.?\/)/i.test(trimmed)) {
      return trimmed;
    }
    return "";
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

  function initDraftBanner() {
    var banner = $("draft-banner");
    var closeBtn = $("draft-banner-close");
    if (!banner || !closeBtn) return;

    try {
      if (sessionStorage.getItem("portfolio_draft_hidden") === "1") {
        banner.hidden = true;
      }
    } catch (e) {}

    closeBtn.addEventListener("click", function () {
      banner.hidden = true;
      try {
        sessionStorage.setItem("portfolio_draft_hidden", "1");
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
        var external = safeUrl(RUNTIME.externalCvUrl);
        if (external) {
          window.open(external, "_blank", "noopener,noreferrer");
        } else {
          window.print();
        }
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

  function openProjectModal(projectId) {
    var projectsData = RUNTIME.projects;
    if (!projectsData || !Array.isArray(projectsData.items)) return;

    var proj = projectsData.items.find(function (p) {
      return p.id === projectId;
    });
    if (!proj) return;

    var labels = projectsData.modal_labels || {};
    var highlightsHtml =
      proj.highlights && proj.highlights.length
        ? '<div class="modal__section-label">' + escapeHtml(labels.highlights || "Highlights") + "</div>" +
          "<ul>" +
          proj.highlights
            .map(function (h) {
              return "<li>" + escapeHtml(h) + "</li>";
            })
            .join("") +
          "</ul>"
        : "";

    var tagsHtml =
      proj.tags && proj.tags.length
        ? '<div class="modal__section-label">' + escapeHtml(labels.tools || "Tools") + "</div>" +
          '<div class="tag-list">' +
          proj.tags
            .map(function (tag) {
              return '<span class="tag">' + escapeHtml(tag) + "</span>";
            })
            .join("") +
          "</div>"
        : "";

    var actions = [];
    var demoHref = safeUrl(proj.demo_url);
    var repoHref = safeUrl(proj.repo_url);
    if (demoHref) {
      actions.push(
        '<a class="btn btn--primary btn--sm" href="' + escapeHtml(demoHref) + '" target="_blank" rel="noopener noreferrer">' +
          escapeHtml(projectsData.live_demo || "Live Demo") + " &#8599;</a>"
      );
    }
    if (repoHref) {
      actions.push(
        '<a class="btn btn--secondary btn--sm" href="' + escapeHtml(repoHref) + '" target="_blank" rel="noopener noreferrer">' +
          escapeHtml(projectsData.source_code || "Source") + " &#8599;</a>"
      );
    }

    $("modal-body").innerHTML =
      '<h3 class="modal__title" id="modal-title">' + escapeHtml(proj.title) + "</h3>" +
      '<div class="modal__meta-grid">' +
        '<div class="modal__meta-box"><span>' + escapeHtml(labels.role || "Role") + "</span><strong>" + escapeHtml(proj.role) + "</strong></div>" +
        '<div class="modal__meta-box"><span>' + escapeHtml(labels.year || "Year") + "</span><strong>" + escapeHtml(proj.year) + "</strong></div>" +
        '<div class="modal__meta-box"><span>' + escapeHtml(labels.category || "Category") + "</span><strong>" + escapeHtml(proj.category) + "</strong></div>" +
      "</div>" +
      '<div class="modal__section-label">' + escapeHtml(labels.overview || "Overview") + "</div>" +
      "<p>" + escapeHtml(proj.full_desc || proj.short_desc) + "</p>" +
      highlightsHtml +
      tagsHtml +
      (actions.length ? '<div class="modal__actions">' + actions.join("") + "</div>" : "");

    var modal = $("project-modal");
    modal.hidden = false;
    document.body.style.overflow = "hidden";
    var dialog = modal.querySelector(".modal__dialog");
    if (dialog) dialog.focus();
  }

  function closeProjectModal() {
    var modal = $("project-modal");
    if (!modal || modal.hidden) return;
    modal.hidden = true;
    document.body.style.overflow = "";
  }

  function initProjectModal() {
    var grid = $("projects-grid");
    var modal = $("project-modal");
    if (!grid || !modal) return;

    grid.addEventListener("click", function (e) {
      var trigger = e.target.closest("[data-project-id]");
      if (!trigger) return;
      openProjectModal(trigger.getAttribute("data-project-id"));
    });

    modal.addEventListener("click", function (e) {
      if (e.target.closest("[data-modal-close]")) {
        closeProjectModal();
      }
    });

    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") closeProjectModal();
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
    initDraftBanner();
    initMobileMenu();
    initCvTriggers();
    initCopyEmail();
    initProjectFilters();
    initProjectModal();
    initScrollSpy();
    initScrollReveal();
  });
})();

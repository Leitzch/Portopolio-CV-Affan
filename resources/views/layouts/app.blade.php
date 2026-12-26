<!DOCTYPE html>
<html lang="{{ $locale }}" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $content['site_title'] ?? config('app.name') }}</title>
  <meta name="description" content="{{ $content['meta_description'] ?? '' }}" />

  <!-- Google Fonts with graceful system-font fallback -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
  />

  <!-- Prevent flash of wrong theme on page load -->
  <script>
    (function () {
      try {
        var saved = localStorage.getItem("portfolio_theme");
        var prefersDark = window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches;
        var theme = saved || (prefersDark ? "dark" : "light");
        document.documentElement.setAttribute("data-theme", theme);
      } catch (e) {}
    })();
  </script>

  <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}" />
</head>
<body>
  <a href="#main-content" class="skip-link">Skip to content</a>

  @if (!empty($meta['show_draft_banner']))
    <div id="draft-banner" class="draft-banner no-print" role="status">
      <div class="container draft-banner__inner">
        <div class="draft-banner__text">
          <span class="draft-dot" aria-hidden="true"></span>
          <span>{{ $content['draft_banner'] }}</span>
        </div>
        <button
          id="draft-banner-close"
          class="icon-btn icon-btn--ghost"
          type="button"
          aria-label="{{ $locale === 'id' ? 'Tutup pemberitahuan' : 'Dismiss notice' }}"
        >
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
          </svg>
        </button>
      </div>
    </div>
  @endif

  <!-- Sticky Navigation Bar -->
  <header class="site-header no-print" id="site-header">
    <div class="container header-inner">
      <a href="#top" class="brand" aria-label="Home">
        <span class="brand__name">{{ $meta['brand_name'] ?? 'Affan' }}</span><span class="brand__dot" aria-hidden="true">.</span>
      </a>

      <nav class="nav-desktop" aria-label="{{ $locale === 'id' ? 'Navigasi utama' : 'Primary navigation' }}">
        <a href="#about" class="nav-link">{{ $content['nav']['about'] }}</a>
        <a href="#experience" class="nav-link">{{ $content['nav']['experience'] }}</a>
        <a href="#projects" class="nav-link">{{ $content['nav']['projects'] }}</a>
        <a href="#skills" class="nav-link">{{ $content['nav']['skills'] }}</a>
        <a href="#education" class="nav-link">{{ $content['nav']['education'] }}</a>
        <a href="#contact" class="nav-link">{{ $content['nav']['contact'] }}</a>
      </nav>

      <div class="header-actions">
        <!-- Laravel Server-Side Bilingual Switcher -->
        <div class="lang-switch" role="group" aria-label="Language switcher">
          <a
            href="{{ route('portfolio.locale', ['locale' => 'id']) }}"
            class="lang-switch__btn {{ $locale === 'id' ? 'is-active' : '' }}"
            aria-current="{{ $locale === 'id' ? 'true' : 'false' }}"
          >ID</a>
          <a
            href="{{ route('portfolio.locale', ['locale' => 'en']) }}"
            class="lang-switch__btn {{ $locale === 'en' ? 'is-active' : '' }}"
            aria-current="{{ $locale === 'en' ? 'true' : 'false' }}"
          >EN</a>
        </div>

        <!-- Theme Toggle -->
        <button
          type="button"
          id="theme-toggle"
          class="icon-btn"
          aria-label="{{ $locale === 'id' ? 'Ubah tema terang/gelap' : 'Toggle light or dark theme' }}"
        >
          <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="4"></circle>
            <path d="M12 2v2"></path>
            <path d="M12 20v2"></path>
            <path d="m4.93 4.93 1.41 1.41"></path>
            <path d="m17.66 17.66 1.41 1.41"></path>
            <path d="M2 12h2"></path>
            <path d="M20 12h2"></path>
            <path d="m6.34 17.66-1.41 1.41"></path>
            <path d="m19.07 4.93-1.41 1.41"></path>
          </svg>
          <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
          </svg>
        </button>

        <!-- Print / Download CV -->
        <button type="button" class="btn btn--sm btn--outline header-cv-btn" data-cv-trigger>
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
            <polyline points="7 10 12 15 17 10"></polyline>
            <line x1="12" y1="15" x2="12" y2="3"></line>
          </svg>
          <span>{{ $content['nav']['download_cv'] }}</span>
        </button>

        <!-- Mobile Menu Button -->
        <button
          type="button"
          id="mobile-menu-toggle"
          class="icon-btn mobile-menu-btn"
          aria-expanded="false"
          aria-controls="mobile-drawer"
          aria-label="{{ $locale === 'id' ? 'Buka menu navigasi' : 'Open navigation menu' }}"
        >
          <svg class="icon-menu" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="4" y1="7" x2="20" y2="7"></line>
            <line x1="4" y1="12" x2="20" y2="12"></line>
            <line x1="4" y1="17" x2="20" y2="17"></line>
          </svg>
          <svg class="icon-close" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-drawer" class="mobile-drawer" hidden>
      <nav class="container mobile-drawer__nav" aria-label="{{ $locale === 'id' ? 'Navigasi mobile' : 'Mobile navigation' }}">
        <a href="#about" class="mobile-nav-link">{{ $content['nav']['about'] }}</a>
        <a href="#experience" class="mobile-nav-link">{{ $content['nav']['experience'] }}</a>
        <a href="#projects" class="mobile-nav-link">{{ $content['nav']['projects'] }}</a>
        <a href="#skills" class="mobile-nav-link">{{ $content['nav']['skills'] }}</a>
        <a href="#education" class="mobile-nav-link">{{ $content['nav']['education'] }}</a>
        <a href="#contact" class="mobile-nav-link">{{ $content['nav']['contact'] }}</a>
        <button type="button" class="btn btn--primary mobile-cv-btn" data-cv-trigger>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
            <polyline points="7 10 12 15 17 10"></polyline>
            <line x1="12" y1="15" x2="12" y2="3"></line>
          </svg>
          <span>{{ $content['nav']['download_cv'] }}</span>
        </button>
      </nav>
    </div>
  </header>

  <main id="main-content">
    @yield('content')
  </main>

  <!-- FOOTER -->
  <footer class="site-footer no-print">
    <div class="container footer-inner">
      <p class="footer-copy">&copy; {{ date('Y') }} {{ $meta['brand_name'] ?? 'Affan' }}. {{ $content['footer']['rights'] }}</p>
      <a href="#top" class="back-to-top">
        <span>{{ $content['footer']['back_to_top'] }}</span>
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="12" y1="19" x2="12" y2="5"></line>
          <polyline points="5 12 12 5 19 12"></polyline>
        </svg>
      </a>
    </div>
  </footer>

  <!-- PROJECT DETAIL MODAL -->
  <div id="project-modal" class="modal no-print" role="dialog" aria-modal="true" aria-labelledby="modal-title" hidden>
    <div class="modal__backdrop" data-modal-close></div>
    <div class="modal__dialog" tabindex="-1">
      <button type="button" class="icon-btn modal__close" data-modal-close aria-label="{{ $locale === 'id' ? 'Tutup detail proyek' : 'Close project details' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="18" y1="6" x2="6" y2="18"></line>
          <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
      </button>
      <div id="modal-body" class="modal__body"></div>
    </div>
  </div>

  <!-- TOAST NOTIFICATION -->
  <div id="toast" class="toast no-print" role="status" aria-live="polite" hidden></div>

  @stack('scripts')
  <script src="{{ asset('js/portfolio.js') }}"></script>
</body>
</html>

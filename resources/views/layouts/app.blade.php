<!DOCTYPE html>
<html lang="{{ $locale }}" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Muhamad Affan Febryan Tanjung — ' . ($isEn ? 'Portfolio & CV' : 'Portofolio & CV'))</title>
  <meta
    name="description"
    content="{{ $isEn
      ? 'Portfolio and CV of Muhamad Affan Febryan Tanjung, Information Systems student at Telkom University Jakarta focusing on data management, DWBI, digital innovation, and web development.'
      : 'Portofolio dan CV Muhamad Affan Febryan Tanjung, Mahasiswa Sistem Informasi Telkom University Jakarta dengan minat di pengelolaan data, DWBI, inovasi digital, dan pengembangan web.' }}"
  />

  <!-- Google Fonts dengan fallback font sistem jika offline -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
  />

  <!-- Mencegah kedipan tema saat halaman dimuat -->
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

  <!-- NAVBAR -->
  <header class="site-header no-print" id="site-header">
    <div class="container header-inner">
      {{-- Edit nama / logo pojok kiri atas di sini --}}
      <a href="#top" class="brand" aria-label="Home">
        <span class="brand__name">Affan</span><span class="brand__dot" aria-hidden="true">.</span>
      </a>

      <nav class="nav-desktop" aria-label="{{ $isEn ? 'Primary navigation' : 'Navigasi utama' }}">
        <a href="#about" class="nav-link">{{ $isEn ? 'About' : 'Tentang' }}</a>
        <a href="#experience" class="nav-link">{{ $isEn ? 'Experience' : 'Pengalaman' }}</a>
        <a href="#projects" class="nav-link">{{ $isEn ? 'Projects' : 'Portofolio' }}</a>
        <a href="#skills" class="nav-link">{{ $isEn ? 'Skills' : 'Keahlian' }}</a>
        <a href="#education" class="nav-link">{{ $isEn ? 'Education' : 'Pendidikan' }}</a>
        <a href="#contact" class="nav-link">{{ $isEn ? 'Contact' : 'Kontak' }}</a>
      </nav>

      <div class="header-actions">
        <!-- Pengalih Bahasa ID / EN -->
        <div class="lang-switch" role="group" aria-label="Language switcher">
          <a
            href="{{ route('portfolio.locale', ['locale' => 'id']) }}"
            class="lang-switch__btn {{ !$isEn ? 'is-active' : '' }}"
            aria-current="{{ !$isEn ? 'true' : 'false' }}"
          >ID</a>
          <a
            href="{{ route('portfolio.locale', ['locale' => 'en']) }}"
            class="lang-switch__btn {{ $isEn ? 'is-active' : '' }}"
            aria-current="{{ $isEn ? 'true' : 'false' }}"
          >EN</a>
        </div>

        <!-- Tombol Mode Terang / Gelap -->
        <button
          type="button"
          id="theme-toggle"
          class="icon-btn"
          aria-label="{{ $isEn ? 'Toggle light or dark theme' : 'Ubah tema terang/gelap' }}"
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

        <!-- Tombol Cetak / Simpan PDF CV -->
        <button type="button" class="btn btn--sm btn--outline header-cv-btn" data-cv-trigger>
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
            <polyline points="7 10 12 15 17 10"></polyline>
            <line x1="12" y1="15" x2="12" y2="3"></line>
          </svg>
          <span>{{ $isEn ? 'Print / PDF CV' : 'Cetak / PDF CV' }}</span>
        </button>

        <!-- Tombol Menu Mobile -->
        <button
          type="button"
          id="mobile-menu-toggle"
          class="icon-btn mobile-menu-btn"
          aria-expanded="false"
          aria-controls="mobile-drawer"
          aria-label="{{ $isEn ? 'Open navigation menu' : 'Buka menu navigasi' }}"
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

    <!-- Drawer Navigasi Mobile -->
    <div id="mobile-drawer" class="mobile-drawer" hidden>
      <nav class="container mobile-drawer__nav" aria-label="{{ $isEn ? 'Mobile navigation' : 'Navigasi mobile' }}">
        <a href="#about" class="mobile-nav-link">{{ $isEn ? 'About' : 'Tentang' }}</a>
        <a href="#experience" class="mobile-nav-link">{{ $isEn ? 'Experience' : 'Pengalaman' }}</a>
        <a href="#projects" class="mobile-nav-link">{{ $isEn ? 'Projects' : 'Portofolio' }}</a>
        <a href="#skills" class="mobile-nav-link">{{ $isEn ? 'Skills' : 'Keahlian' }}</a>
        <a href="#education" class="mobile-nav-link">{{ $isEn ? 'Education' : 'Pendidikan' }}</a>
        <a href="#contact" class="mobile-nav-link">{{ $isEn ? 'Contact' : 'Kontak' }}</a>
        <button type="button" class="btn btn--primary mobile-cv-btn" data-cv-trigger>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
            <polyline points="7 10 12 15 17 10"></polyline>
            <line x1="12" y1="15" x2="12" y2="3"></line>
          </svg>
          <span>{{ $isEn ? 'Print / PDF CV' : 'Cetak / PDF CV' }}</span>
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
      <p class="footer-copy">
        &copy; {{ date('Y') }} Muhamad Affan Febryan Tanjung. {{ $isEn ? 'All rights reserved.' : 'Hak cipta dilindungi.' }}
      </p>
      <a href="#top" class="back-to-top">
        <span>{{ $isEn ? 'Back to top' : 'Kembali ke atas' }}</span>
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="12" y1="19" x2="12" y2="5"></line>
          <polyline points="5 12 12 5 19 12"></polyline>
        </svg>
      </a>
    </div>
  </footer>

  <!-- MODAL DETAIL PROYEK -->
  <div id="project-modal" class="modal no-print" role="dialog" aria-modal="true" aria-labelledby="modal-title" hidden>
    <div class="modal__backdrop" data-modal-close></div>
    <div class="modal__dialog" tabindex="-1">
      <button type="button" class="icon-btn modal__close" data-modal-close aria-label="{{ $isEn ? 'Close project details' : 'Tutup detail proyek' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="18" y1="6" x2="6" y2="18"></line>
          <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
      </button>
      <div id="modal-body" class="modal__body"></div>
    </div>
  </div>

  <!-- NOTIFIKASI TOAST -->
  <div id="toast" class="toast no-print" role="status" aria-live="polite" hidden></div>

  <script src="{{ asset('js/portfolio.js') }}"></script>
</body>
</html>

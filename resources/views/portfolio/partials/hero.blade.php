<!-- HERO SECTION (Bagian Pembuka & Kartu Profil) -->
<section id="top" class="hero section">
  <div class="container hero-grid">
    <div class="hero-content reveal">
      {{-- Badge status di bagian atas --}}
      <div class="status-pill no-print">
        <span class="status-pill__dot" aria-hidden="true"></span>
        <span>
          {{ $isEn
            ? 'Information Systems Student • Open to Internships & Collaborations'
            : 'Mahasiswa Sistem Informasi • Terbuka untuk Magang & Kolaborasi' }}
        </span>
      </div>

      <p class="hero-greeting">{{ $isEn ? "Hello, I'm" : 'Halo, saya' }}</p>
      <h1 class="hero-name">Muhamad Affan Febryan Tanjung</h1>
      <p class="hero-role">
        {{ $isEn
          ? 'Information Systems Student • Data, DWBI & Web Development'
          : 'Mahasiswa Sistem Informasi • Data, DWBI & Pengembangan Web' }}
      </p>

      {{-- Deskripsi singkat di bawah nama --}}
      <p class="hero-summary">
        {{ $isEn
          ? '5th-semester Information Systems student at Telkom University Jakarta with a strong interest in technology-driven business development, data management (Pentaho & MySQL), digital innovation, project management, and web application development.'
          : 'Mahasiswa semester 5 Program Studi Sistem Informasi di Telkom University Jakarta dengan minat besar pada pengembangan ide bisnis berbasis teknologi, pengelolaan data (Pentaho & MySQL), inovasi digital, manajemen proyek, dan pengembangan aplikasi web.' }}
      </p>

      <div class="hero-actions no-print">
        <a href="#contact" class="btn btn--primary">{{ $isEn ? 'Contact Me' : 'Hubungi Saya' }}</a>
        <a href="#projects" class="btn btn--secondary">{{ $isEn ? 'View Web Projects' : 'Lihat Proyek Web' }}</a>
        <button type="button" class="btn btn--ghost" data-cv-trigger>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="6 9 6 2 18 2 18 9"></polyline>
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
            <rect x="6" y="14" width="12" height="8"></rect>
          </svg>
          <span>{{ $isEn ? 'Save CV (PDF)' : 'Simpan CV (PDF)' }}</span>
        </button>
      </div>

      {{-- Tautan kontak & media sosial --}}
      <div class="social-row no-print" aria-label="{{ $isEn ? 'Social links' : 'Tautan sosial' }}">
        <a class="social-chip" href="mailto:Affanfebriantanjung03@gmail.com">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect width="20" height="16" x="2" y="4" rx="2"></rect>
            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
          </svg>
          <span>Email</span>
        </a>

        <a class="social-chip" href="https://www.linkedin.com/in/affan-febriantanjung-66b27428b" target="_blank" rel="noopener noreferrer">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
            <rect x="2" y="9" width="4" height="12"></rect>
            <circle cx="4" cy="4" r="2"></circle>
          </svg>
          <span>LinkedIn</span>
        </a>

        {{-- Jika ingin menambah GitHub, hapus komentar di bawah dan isi username Anda --}}
        {{--
        <a class="social-chip" href="https://github.com/USERNAME-ANDA" target="_blank" rel="noopener noreferrer">
          <span>GitHub</span>
        </a>
        --}}
      </div>
    </div>

    <!-- Kartu Profil Samping -->
    <aside class="hero-card reveal" aria-label="{{ $isEn ? 'Profile summary' : 'Ringkasan profil' }}">
      <div class="avatar-frame">
        {{-- Jika sudah punya foto di public/images/foto.jpg, ganti baris monogram di bawah dengan:
             <img src="{{ asset('images/foto.jpg') }}" alt="Muhamad Affan Febryan Tanjung" /> --}}
        <div class="avatar-monogram" aria-hidden="true">AF</div>
        <span class="avatar-caption">{{ $isEn ? 'Ready for profile photo' : 'Siap diisi foto profil' }}</span>
      </div>

      <dl class="quick-info-grid">
        <div class="quick-info-item">
          <dt>{{ $isEn ? 'Location' : 'Domisili' }}</dt>
          <dd>{{ $isEn ? 'Cibitung, Bekasi Regency' : 'Cibitung, Kab. Bekasi' }}</dd>
        </div>
        <div class="quick-info-item">
          <dt>{{ $isEn ? 'University' : 'Kampus' }}</dt>
          <dd>Telkom University Jakarta</dd>
        </div>
        <div class="quick-info-item">
          <dt>{{ $isEn ? 'Core Focus' : 'Fokus Utama' }}</dt>
          <dd>Data, DWBI &amp; Web Dev</dd>
        </div>
        <div class="quick-info-item">
          <dt>{{ $isEn ? 'Languages' : 'Bahasa' }}</dt>
          <dd>ID, EN, JP (Basic)</dd>
        </div>
      </dl>
    </aside>
  </div>
</section>

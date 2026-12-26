<!-- 04. KEAHLIAN & BAHASA -->
<section id="skills" class="section">
  <div class="container">
    <div class="section-header reveal">
      <div class="section-meta">
        <span class="section-number">04</span>
        <span class="section-eyebrow">{{ $isEn ? 'Capabilities' : 'Kompetensi' }}</span>
      </div>
      <h2 class="section-title">{{ $isEn ? 'Skills & Languages' : 'Keahlian & Bahasa' }}</h2>
      <p class="section-subtitle">
        {{ $isEn
          ? 'Summary of technical hard skills, interpersonal soft skills, and language proficiencies.'
          : 'Rangkuman kemampuan teknis (hard skills), keahlian interpersonal (soft skills), dan penguasaan bahasa.' }}
      </p>
    </div>

    <div class="skills-grid">
      <!-- Kelompok 1: Data & Web -->
      <div class="skill-group reveal">
        <h3 class="skill-group__title">{{ $isEn ? 'Data & Web Development' : 'Data & Pengembangan Web' }}</h3>
        <p class="skill-group__desc">
          {{ $isEn
            ? 'Data management tools, foundational analytics, and web application development.'
            : 'Perangkat pengelolaan data, analitik dasar, dan pembuatan aplikasi web.' }}
        </p>
        <ul class="skill-list">
          <li class="skill-item">
            <span class="skill-item__name">MySQL</span>
            <span class="skill-item__level">Hard Skill</span>
          </li>
          <li class="skill-item">
            <span class="skill-item__name">Pentaho (DWBI)</span>
            <span class="skill-item__level">Hard Skill</span>
          </li>
          <li class="skill-item">
            <span class="skill-item__name">Python</span>
            <span class="skill-item__level">Hard Skill</span>
          </li>
          <li class="skill-item">
            <span class="skill-item__name">Web Development (Laravel)</span>
            <span class="skill-item__level">{{ $isEn ? 'Web Projects' : 'Proyek Web' }}</span>
          </li>
        </ul>
      </div>

      <!-- Kelompok 2: Desain & Produktivitas -->
      <div class="skill-group reveal">
        <h3 class="skill-group__title">{{ $isEn ? 'Design & Productivity' : 'Desain & Produktivitas' }}</h3>
        <p class="skill-group__desc">
          {{ $isEn
            ? 'Interface design, office productivity, and project management focus.'
            : 'Desain antarmuka, dokumentasi, dan dukungan manajemen proyek.' }}
        </p>
        <ul class="skill-list">
          <li class="skill-item">
            <span class="skill-item__name">UI/UX Design (Figma)</span>
            <span class="skill-item__level">Basic</span>
          </li>
          <li class="skill-item">
            <span class="skill-item__name">Microsoft Office</span>
            <span class="skill-item__level">Hard Skill</span>
          </li>
          <li class="skill-item">
            <span class="skill-item__name">{{ $isEn ? 'Digital Innovation & IT Business' : 'Inovasi Digital & Bisnis TI' }}</span>
            <span class="skill-item__level">{{ $isEn ? 'Focus Area' : 'Fokus Minat' }}</span>
          </li>
          <li class="skill-item">
            <span class="skill-item__name">{{ $isEn ? 'Project Management' : 'Manajemen Proyek' }}</span>
            <span class="skill-item__level">{{ $isEn ? 'Focus Area' : 'Fokus Minat' }}</span>
          </li>
        </ul>
      </div>

      <!-- Kelompok 3: Soft Skills & Bahasa -->
      <div class="skill-group reveal">
        <h3 class="skill-group__title">{{ $isEn ? 'Soft Skills & Languages' : 'Soft Skills & Bahasa' }}</h3>
        <p class="skill-group__desc">
          {{ $isEn
            ? 'Communication, teamwork, and working languages.'
            : 'Komunikasi, kolaborasi tim, serta kemampuan bahasa kerja.' }}
        </p>
        <ul class="skill-list">
          <li class="skill-item">
            <span class="skill-item__name">{{ $isEn ? 'Effective Communication' : 'Komunikasi yang Baik' }}</span>
            <span class="skill-item__level">Soft Skill</span>
          </li>
          <li class="skill-item">
            <span class="skill-item__name">{{ $isEn ? 'Teamwork & Collaboration' : 'Kerja Sama Tim' }}</span>
            <span class="skill-item__level">Soft Skill</span>
          </li>
          <li class="skill-item">
            <span class="skill-item__name">{{ $isEn ? 'Discipline & Responsibility' : 'Disiplin & Tanggung Jawab' }}</span>
            <span class="skill-item__level">Soft Skill</span>
          </li>
          <li class="skill-item">
            <span class="skill-item__name">{{ $isEn ? 'Indonesian' : 'Bahasa Indonesia' }}</span>
            <span class="skill-item__level">Native</span>
          </li>
          <li class="skill-item">
            <span class="skill-item__name">English</span>
            <span class="skill-item__level">Intermediate</span>
          </li>
          <li class="skill-item">
            <span class="skill-item__name">Japanese</span>
            <span class="skill-item__level">Basic</span>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

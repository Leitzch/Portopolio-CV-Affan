<!-- 05. PENDIDIKAN & AKTIVITAS UTAMA -->
<section id="education" class="section section--tinted">
  <div class="container">
    <div class="section-header reveal">
      <div class="section-meta">
        <span class="section-number">05</span>
        <span class="section-eyebrow">{{ $isEn ? 'Background' : 'Latar Belakang' }}</span>
      </div>
      <h2 class="section-title">{{ $isEn ? 'Education & Key Highlights' : 'Pendidikan & Aktivitas Utama' }}</h2>
    </div>

    <div class="education-grid">
      <!-- Pendidikan Formal -->
      <div class="reveal">
        <h3 class="subsection-title">{{ $isEn ? 'Formal Education' : 'Pendidikan Formal' }}</h3>
        <div class="edu-list">
          <article class="edu-card">
            <div class="edu-card__top">
              <h4 class="edu-card__degree">
                {{ $isEn ? 'B.Sc. in Information Systems (Semester 5)' : 'S1 Sistem Informasi (Semester 5)' }}
              </h4>
              <span class="edu-card__period">{{ $isEn ? 'June 2023 — Present' : 'Juni 2023 — Sekarang' }}</span>
            </div>
            <p class="edu-card__inst">{{ $isEn ? 'Telkom University Jakarta' : 'Universitas Telkom Jakarta' }}</p>
            <span class="edu-card__meta">{{ $isEn ? 'GPA: 3.75 / 4.00' : 'IPK: 3.75 / 4.00' }}</span>
            <p class="edu-card__details">
              {{ $isEn
                ? 'Active as a DWBI (Data Warehouse & Business Intelligence) Practicum Assistant. Focused on data management, tech-driven business ideation, digital innovation, and IT project management.'
                : 'Aktif sebagai Asisten Praktikum DWBI (Data Warehouse & Business Intelligence). Berfokus pada pengelolaan data, pengembangan ide bisnis berbasis teknologi, inovasi digital, dan manajemen proyek TI.' }}
            </p>
          </article>
        </div>
      </div>

      <!-- Peran Akademik & Sorotan -->
      <div class="reveal">
        <h3 class="subsection-title">{{ $isEn ? 'Academic Roles & Highlights' : 'Peran Akademik & Sorotan' }}</h3>
        <div class="cert-list">
          <article class="cert-card">
            <div>
              <h4 class="cert-card__name">
                {{ $isEn
                  ? 'DWBI Practicum Assistant (Data Warehouse & Business Intelligence)'
                  : 'Asisten Praktikum DWBI (Data Warehouse & Business Intelligence)' }}
              </h4>
              <p class="cert-card__issuer">{{ $isEn ? 'Telkom University Jakarta' : 'Universitas Telkom Jakarta' }}</p>
            </div>
            <span class="cert-card__year">{{ $isEn ? 'Active' : 'Aktif' }}</span>
          </article>

          <article class="cert-card">
            <div>
              <h4 class="cert-card__name">
                {{ $isEn
                  ? 'Web Development Projects: Fruvit, Siar & Si-Kokin'
                  : 'Pengembangan Proyek Web: Fruvit, Siar & Si-Kokin' }}
              </h4>
              <p class="cert-card__issuer">{{ $isEn ? 'Web Portfolio Projects' : 'Portofolio Pengembangan Web' }}</p>
            </div>
            <span class="cert-card__year">Web Dev</span>
          </article>

          <article class="cert-card">
            <div>
              <h4 class="cert-card__name">
                {{ $isEn ? 'Second Treasurer — Basketball Club (UKM Basket)' : 'Bendahara II — UKM Basket' }}
              </h4>
              <p class="cert-card__issuer">{{ $isEn ? 'Telkom University Jakarta' : 'Universitas Telkom Jakarta' }}</p>
            </div>
            <span class="cert-card__year">2025</span>
          </article>

          <article class="cert-card">
            <div>
              <h4 class="cert-card__name">{{ $isEn ? 'Industrial Internship' : 'Magang Industri' }}</h4>
              <p class="cert-card__issuer">PT Indalex — Bekasi, Indonesia</p>
            </div>
            <span class="cert-card__year">2023</span>
          </article>
        </div>
      </div>
    </div>
  </div>
</section>

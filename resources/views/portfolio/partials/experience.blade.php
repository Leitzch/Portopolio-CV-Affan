<!-- 02. PENGALAMAN KERJA, AKADEMIK & ORGANISASI -->
<section id="experience" class="section">
  <div class="container">
    <div class="section-header reveal">
      <div class="section-meta">
        <span class="section-number">02</span>
        <span class="section-eyebrow">{{ $isEn ? 'Track Record' : 'Rekam Jejak' }}</span>
      </div>
      <h2 class="section-title">
        {{ $isEn ? 'Work, Academic & Organization Experience' : 'Pengalaman Kerja, Akademik & Organisasi' }}
      </h2>
      <p class="section-subtitle">
        {{ $isEn
          ? 'Industrial internship, laboratory assistantship, and student organization leadership that shape my discipline, teamwork, and technical capabilities.'
          : 'Pengalaman industri, peran asisten praktikum, dan kepengurusan organisasi yang membentuk disiplin, kerja sama tim, dan kemampuan teknis saya.' }}
      </p>
    </div>

    <div class="timeline">
      <!-- Pengalaman 1: Asprak DWBI -->
      <article class="timeline-item reveal">
        <div class="timeline-item__top">
          <div>
            <h3 class="timeline-item__role">
              {{ $isEn ? 'DWBI Practicum Assistant (Asprak)' : 'Asisten Praktikum (Asprak) DWBI' }}
            </h3>
            <p class="timeline-item__org">
              {{ $isEn ? 'Telkom University Jakarta' : 'Universitas Telkom Jakarta' }}
            </p>
          </div>
          <div class="timeline-item__meta">
            <span class="meta-badge">{{ $isEn ? 'Sep 2025 - Des 2026' : 'Sep 2025 - Des 2026' }}</span>
            <span>Jakarta, Indonesia</span>
            <span class="meta-badge">{{ $isEn ? 'Academic' : 'Akademik' }}</span>
          </div>
        </div>
        <p class="timeline-item__summary">
          {{ $isEn
            ? 'Serving as a Practicum Assistant for Data Warehouse & Business Intelligence (DWBI) in the Information Systems program.'
            : 'Berperan sebagai Asisten Praktikum mata kuliah Data Warehouse & Business Intelligence (DWBI) di Program Studi Sistem Informasi.' }}
        </p>
        <ul class="timeline-item__bullets">
          @if ($isEn)
            <li>Guide students during hands-on labs covering data management, ETL workflows, and data-driven business decision-making.</li>
            <li>Support practical exercises using data tooling such as Pentaho and MySQL.</li>
          @else
            <li>Mendampingi mahasiswa dalam praktikum pengelolaan data, proses ETL, dan pemanfaatan data untuk pengambilan keputusan bisnis.</li>
            <li>Mendukung pemahaman penggunaan perangkat pengelolaan data seperti Pentaho dan MySQL.</li>
          @endif
        </ul>
        <div class="tag-list">
          <span class="tag">DWBI</span>
          <span class="tag">Pentaho</span>
          <span class="tag">MySQL</span>
          <span class="tag">Data Management</span>
        </div>
      </article>

      <!-- Pengalaman 2: Bendahara II UKM Basket -->
      <article class="timeline-item reveal">
        <div class="timeline-item__top">
          <div>
            <h3 class="timeline-item__role">
              {{ $isEn ? 'Second Treasurer (Bendahara II)' : 'Bendahara II' }}
            </h3>
            <p class="timeline-item__org">
              {{ $isEn ? 'Basketball Student Activity Unit (UKM Basket) — Telkom University Jakarta' : 'UKM Basket — Universitas Telkom Jakarta' }}
            </p>
          </div>
          <div class="timeline-item__meta">
            <span class="meta-badge">{{ $isEn ? 'Feb 2025 — Aug 2025' : 'Feb 2025 — Agu 2025' }}</span>
            <span>Jakarta, Indonesia</span>
            <span class="meta-badge">{{ $isEn ? 'Organization' : 'Organisasi' }}</span>
          </div>
        </div>
        <p class="timeline-item__summary">
          {{ $isEn
            ? 'Managed operational cash records and procurement budgeting for the university basketball club.'
            : 'Mengelola pencatatan keuangan operasional dan pengadaan kebutuhan perlengkapan kegiatan UKM Basket.' }}
        </p>
        <ul class="timeline-item__bullets">
          @if ($isEn)
            <li>Recorded and maintained monthly membership cash funds accurately.</li>
            <li>Tracked financial records for basketball jersey production.</li>
            <li>Researched and compared item pricing for equipment and supplies needed during events.</li>
          @else
            <li>Mencatat uang kas bulanan secara tertib dan transparan.</li>
            <li>Mencatat dan mengelola administrasi pembayaran pembuatan jersey basket.</li>
            <li>Mencarikan serta membandingkan harga barang yang dibutuhkan saat penyelenggaraan event.</li>
          @endif
        </ul>
        <div class="tag-list">
          <span class="tag">{{ $isEn ? 'Financial Recording' : 'Administrasi Keuangan' }}</span>
          <span class="tag">{{ $isEn ? 'Teamwork' : 'Kerja Sama Tim' }}</span>
          <span class="tag">{{ $isEn ? 'Discipline' : 'Disiplin' }}</span>
        </div>
      </article>

      <!-- Pengalaman 3: Magang Industri PT Indalex -->
      <article class="timeline-item reveal">
        <div class="timeline-item__top">
          <div>
            <h3 class="timeline-item__role">
              {{ $isEn ? 'Industrial Intern' : 'Magang Industri' }}
            </h3>
            <p class="timeline-item__org">PT Indalex</p>
          </div>
          <div class="timeline-item__meta">
            <span class="meta-badge">Apr 2023 — Jun 2023</span>
            <span>Bekasi, Indonesia</span>
            <span class="meta-badge">{{ $isEn ? 'Internship' : 'Magang' }}</span>
          </div>
        </div>
        <p class="timeline-item__summary">
          {{ $isEn
            ? 'Supported aluminum frame and glass assembly for apartment construction projects, warehouse logistics, and daily production operations.'
            : 'Terlibat langsung dalam dukungan perakitan material proyek konstruksi apartemen, logistik gudang, dan operasional produksi harian.' }}
        </p>
        <ul class="timeline-item__bullets">
          @if ($isEn)
            <li>Assisted in assembling aluminum window frames and glass materials for apartment construction projects.</li>
            <li>Delivered assembled materials to the warehouse and ensured proper, organized storage.</li>
            <li>Retrieved required materials from the warehouse and supported daily on-site production activities.</li>
          @else
            <li>Membantu proses perakitan kusen aluminium dan material kaca untuk proyek pembangunan apartemen.</li>
            <li>Mengantarkan material yang telah selesai dirakit ke gudang serta memastikan penyimpanannya tertata dengan baik.</li>
            <li>Mengambil material yang dibutuhkan dari gudang serta membantu kelancaran kegiatan produksi harian di lapangan.</li>
          @endif
        </ul>
        <div class="tag-list">
          <span class="tag">{{ $isEn ? 'Production Support' : 'Operasional Produksi' }}</span>
          <span class="tag">{{ $isEn ? 'Material Handling' : 'Manajemen Material' }}</span>
          <span class="tag">{{ $isEn ? 'Responsibility' : 'Tanggung Jawab' }}</span>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- 03. PORTOFOLIO PROYEK WEB (Fruvit, Siar, Si-Kokin) -->
<section id="projects" class="section section--tinted">
  <div class="container">
    <div class="section-header section-header--split reveal">
      <div>
        <div class="section-meta">
          <span class="section-number">03</span>
          <span class="section-eyebrow">{{ $isEn ? 'Web Development Work' : 'Karya Pengembangan Web' }}</span>
        </div>
        <h2 class="section-title">{{ $isEn ? 'Featured Web Projects' : 'Portofolio Proyek Web' }}</h2>
        <p class="section-subtitle">
          {{ $isEn
            ? 'Selected web development projects built so far. Click any card for details.'
            : 'Beberapa proyek pembuatan website yang pernah dikerjakan. Klik kartu untuk melihat detail proyek.' }}
        </p>
      </div>

      <div class="filter-bar no-print" id="project-filters" role="tablist" aria-label="{{ $isEn ? 'Filter projects' : 'Filter proyek' }}">
        <button type="button" role="tab" class="filter-btn is-active" aria-selected="true" data-filter="ALL">
          {{ $isEn ? 'All' : 'Semua' }}
        </button>
        <button type="button" role="tab" class="filter-btn" aria-selected="false" data-filter="web-app">
          {{ $isEn ? 'Web App' : 'Aplikasi Web' }}
        </button>
        <button type="button" role="tab" class="filter-btn" aria-selected="false" data-filter="info-system">
          {{ $isEn ? 'Information System' : 'Sistem Informasi' }}
        </button>
      </div>
    </div>

    <div class="projects-grid" id="projects-grid">
      <!-- PROYEK 1: WEB FRUVIT -->
      <article class="project-card reveal" data-category="web-app">
        <div class="project-cover project-cover--teal">
          {{-- Jika sudah ada screenshot di public/images/fruvit.jpg, ganti wireframe dengan:
               <img src="{{ asset('images/fruvit.jpg') }}" alt="Web Fruvit" loading="lazy" /> --}}
          <div class="project-cover__wireframe" aria-hidden="true">
            <div class="wireframe-bar"><span></span><span></span><span></span></div>
            <div class="wireframe-line wireframe-line--accent"></div>
            <div class="wireframe-line"></div>
            <div class="wireframe-line wireframe-line--short"></div>
          </div>
        </div>

        <div class="project-card__body">
          <div class="project-card__meta">
            <span class="project-card__cat">{{ $isEn ? 'Web App' : 'Aplikasi Web' }}</span>
            <span>{{ $isEn ? 'Web Project' : 'Proyek Web' }}</span>
          </div>
          <h3 class="project-card__title">{{ $isEn ? 'Fruvit Web' : 'Web Fruvit' }}</h3>
          <p class="project-card__desc">
            {{ $isEn
              ? 'Web development project for Fruvit focused on a clean user interface, structured data management, and accessible user flows.'
              : 'Proyek pembuatan website Fruvit yang berfokus pada penyajian tampilan antarmuka yang bersih, pengelolaan data terstruktur, dan kemudahan akses pengguna.' }}
          </p>

          <div class="tag-list">
            <span class="tag">Web Development</span>
            <span class="tag">Laravel</span>
            <span class="tag">MySQL</span>
            <span class="tag">UI/UX</span>
          </div>

          <div class="project-card__footer">
            <button type="button" class="project-detail-trigger" data-open-modal>
              {{ $isEn ? 'View Details' : 'Lihat Detail' }}
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </button>
          </div>
        </div>

        {{-- Isi popup modal detail Web Fruvit --}}
        <template class="project-modal-template">
          <h3 class="modal__title" id="modal-title">{{ $isEn ? 'Fruvit Web' : 'Web Fruvit' }}</h3>
          <div class="modal__meta-grid">
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Role' : 'Peran' }}</span>
              <strong>Web Developer</strong>
            </div>
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Status' : 'Status' }}</span>
              <strong>{{ $isEn ? 'Web Project' : 'Proyek Web' }}</strong>
            </div>
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Category' : 'Kategori' }}</span>
              <strong>{{ $isEn ? 'Web App' : 'Aplikasi Web' }}</strong>
            </div>
          </div>
          <div class="modal__section-label">{{ $isEn ? 'Project Overview' : 'Ringkasan Proyek' }}</div>
          <p>
            {{ $isEn
              ? 'Development of the Fruvit web application designed to support digital information delivery and structured operations.'
              : 'Pengembangan aplikasi web Fruvit yang dirancang untuk mendukung kebutuhan informasi dan operasional secara digital.' }}
          </p>
          <div class="modal__section-label">{{ $isEn ? 'Development Focus' : 'Fokus Pengembangan' }}</div>
          <ul>
            @if ($isEn)
              <li>Designed clean, responsive web pages and structured user journeys.</li>
              <li>Integrated relational database management (MySQL).</li>
              <li>Focused on clear navigation and streamlined digital workflows.</li>
            @else
              <li>Perancangan struktur halaman web dan alur pengguna yang rapi dan responsif.</li>
              <li>Integrasi pengelolaan data berbasis database relasional (MySQL).</li>
              <li>Fokus pada kemudahan navigasi dan efisiensi proses bisnis digital.</li>
            @endif
          </ul>
          <div class="modal__section-label">{{ $isEn ? 'Tech / Tools' : 'Teknologi / Perangkat' }}</div>
          <div class="tag-list">
            <span class="tag">Web Development</span>
            <span class="tag">Laravel</span>
            <span class="tag">MySQL</span>
            <span class="tag">UI/UX</span>
          </div>
        </template>
      </article>

      <!-- PROYEK 2: WEB SIAR -->
      <article class="project-card reveal" data-category="web-app">
        <div class="project-cover project-cover--slate">
          {{-- Jika sudah ada screenshot di public/images/siar.jpg, ganti wireframe dengan <img> --}}
          <div class="project-cover__wireframe" aria-hidden="true">
            <div class="wireframe-bar"><span></span><span></span><span></span></div>
            <div class="wireframe-line wireframe-line--accent"></div>
            <div class="wireframe-line"></div>
            <div class="wireframe-line wireframe-line--short"></div>
          </div>
        </div>

        <div class="project-card__body">
          <div class="project-card__meta">
            <span class="project-card__cat">{{ $isEn ? 'Web App' : 'Aplikasi Web' }}</span>
            <span>{{ $isEn ? 'Web Project' : 'Proyek Web' }}</span>
          </div>
          <h3 class="project-card__title">{{ $isEn ? 'Siar Web' : 'Web Siar' }}</h3>
          <p class="project-card__desc">
            {{ $isEn
              ? 'Web platform development for Siar aimed at centralized content organization and clear information delivery.'
              : 'Proyek pembuatan website Siar untuk mendukung pengelolaan serta penyampaian informasi secara terpusat melalui platform web modern.' }}
          </p>

          <div class="tag-list">
            <span class="tag">Web Development</span>
            <span class="tag">Laravel</span>
            <span class="tag">MySQL</span>
            <span class="tag">Figma</span>
          </div>

          <div class="project-card__footer">
            <button type="button" class="project-detail-trigger" data-open-modal>
              {{ $isEn ? 'View Details' : 'Lihat Detail' }}
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </button>
          </div>
        </div>

        {{-- Isi popup modal detail Web Siar --}}
        <template class="project-modal-template">
          <h3 class="modal__title" id="modal-title">{{ $isEn ? 'Siar Web' : 'Web Siar' }}</h3>
          <div class="modal__meta-grid">
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Role' : 'Peran' }}</span>
              <strong>Web Developer</strong>
            </div>
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Status' : 'Status' }}</span>
              <strong>{{ $isEn ? 'Web Project' : 'Proyek Web' }}</strong>
            </div>
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Category' : 'Kategori' }}</span>
              <strong>{{ $isEn ? 'Web App' : 'Aplikasi Web' }}</strong>
            </div>
          </div>
          <div class="modal__section-label">{{ $isEn ? 'Project Overview' : 'Ringkasan Proyek' }}</div>
          <p>
            {{ $isEn
              ? 'Development of the Siar web platform emphasizing clear information hierarchy, intuitive UI, and structured system-managed content.'
              : 'Pengembangan platform web Siar dengan fokus pada keteraturan struktur informasi, antarmuka yang mudah dipahami, dan pengelolaan konten berbasis sistem.' }}
          </p>
          <div class="modal__section-label">{{ $isEn ? 'Development Focus' : 'Fokus Pengembangan' }}</div>
          <ul>
            @if ($isEn)
              <li>Built a clean, consistent web interface across screen sizes.</li>
              <li>Structured data and content handling for fast, organized access.</li>
              <li>Followed organized web application development practices.</li>
            @else
              <li>Penyusunan antarmuka web yang bersih dan konsisten di berbagai ukuran layar.</li>
              <li>Pengelolaan data dan konten secara terstruktur untuk mendukung akses informasi yang cepat.</li>
              <li>Penerapan alur kerja pengembangan web yang terorganisir.</li>
            @endif
          </ul>
          <div class="modal__section-label">{{ $isEn ? 'Tech / Tools' : 'Teknologi / Perangkat' }}</div>
          <div class="tag-list">
            <span class="tag">Web Development</span>
            <span class="tag">Laravel</span>
            <span class="tag">MySQL</span>
            <span class="tag">Figma</span>
          </div>
        </template>
      </article>

      <!-- PROYEK 3: WEB SI-KOKIN -->
      <article class="project-card reveal" data-category="info-system">
        <div class="project-cover project-cover--amber">
          {{-- Jika sudah ada screenshot di public/images/si-kokin.jpg, ganti wireframe dengan <img> --}}
          <div class="project-cover__wireframe" aria-hidden="true">
            <div class="wireframe-bar"><span></span><span></span><span></span></div>
            <div class="wireframe-line wireframe-line--accent"></div>
            <div class="wireframe-line"></div>
            <div class="wireframe-line wireframe-line--short"></div>
          </div>
        </div>

        <div class="project-card__body">
          <div class="project-card__meta">
            <span class="project-card__cat">{{ $isEn ? 'Information System' : 'Sistem Informasi' }}</span>
            <span>{{ $isEn ? 'Web Project' : 'Proyek Web' }}</span>
          </div>
          <h3 class="project-card__title">{{ $isEn ? 'Si-Kokin Web' : 'Web Si-Kokin' }}</h3>
          <p class="project-card__desc">
            {{ $isEn
              ? 'Web-based Information System project Si-Kokin integrating structured record keeping, operational flows, and a modern web interface.'
              : 'Proyek pembuatan website Sistem Informasi Si-Kokin yang mengintegrasikan pencatatan data, alur operasional, dan antarmuka pengguna berbasis web.' }}
          </p>

          <div class="tag-list">
            <span class="tag">{{ $isEn ? 'Information System' : 'Sistem Informasi' }}</span>
            <span class="tag">Laravel</span>
            <span class="tag">MySQL</span>
            <span class="tag">Web App</span>
          </div>

          <div class="project-card__footer">
            <button type="button" class="project-detail-trigger" data-open-modal>
              {{ $isEn ? 'View Details' : 'Lihat Detail' }}
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </button>
          </div>
        </div>

        {{-- Isi popup modal detail Web Si-Kokin --}}
        <template class="project-modal-template">
          <h3 class="modal__title" id="modal-title">{{ $isEn ? 'Si-Kokin Web' : 'Web Si-Kokin' }}</h3>
          <div class="modal__meta-grid">
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Role' : 'Peran' }}</span>
              <strong>Web Developer</strong>
            </div>
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Status' : 'Status' }}</span>
              <strong>{{ $isEn ? 'Web Project' : 'Proyek Web' }}</strong>
            </div>
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Category' : 'Kategori' }}</span>
              <strong>{{ $isEn ? 'Information System' : 'Sistem Informasi' }}</strong>
            </div>
          </div>
          <div class="modal__section-label">{{ $isEn ? 'Project Overview' : 'Ringkasan Proyek' }}</div>
          <p>
            {{ $isEn
              ? 'Development of the Si-Kokin web information system to support effective, well-documented tracking and operational management.'
              : 'Pengembangan aplikasi web Sistem Informasi Si-Kokin untuk membantu pencatatan, pemantauan, dan pengelolaan proses secara lebih efektif dan terdokumentasi.' }}
          </p>
          <div class="modal__section-label">{{ $isEn ? 'Development Focus' : 'Fokus Pengembangan' }}</div>
          <ul>
            @if ($isEn)
              <li>Analyzed system requirements and modeled web-based data workflows.</li>
              <li>Implemented integrated frontend views and relational database management.</li>
              <li>Built to support accurate record keeping and informed decision-making.</li>
            @else
              <li>Analisis kebutuhan sistem dan pemodelan alur data berbasis web.</li>
              <li>Implementasi halaman antarmuka serta pengelolaan database yang terintegrasi.</li>
              <li>Dirancang untuk mendukung efisiensi pengelolaan data dan pengambilan keputusan.</li>
            @endif
          </ul>
          <div class="modal__section-label">{{ $isEn ? 'Tech / Tools' : 'Teknologi / Perangkat' }}</div>
          <div class="tag-list">
            <span class="tag">{{ $isEn ? 'Information System' : 'Sistem Informasi' }}</span>
            <span class="tag">Laravel</span>
            <span class="tag">MySQL</span>
            <span class="tag">Web App</span>
          </div>
        </template>
      </article>
    </div>
  </div>
</section>

<!-- 03. PORTOFOLIO PROYEK WEB (Fruvit, SIAR, SIKOKIN) -->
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
          {{ $isEn ? 'E-Commerce / Web App' : 'E-Commerce / Web' }}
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
          <img src="{{ asset('images/Fruvit.png') }}" alt="Web Fruvit — Fresh Fruit, Better Mood!" loading="lazy" />
        </div>

        <div class="project-card__body">
          <div class="project-card__meta">
            <span class="project-card__cat">{{ $isEn ? 'E-Commerce / Web App' : 'E-Commerce / Web' }}</span>
            <span>Fruvit</span>
          </div>
          <h3 class="project-card__title">{{ $isEn ? 'Fruvit — Fresh Fruit Ordering Web' : 'Web Fruvit' }}</h3>
          <p class="project-card__desc">
            {{ $isEn
              ? 'Online ordering website for Fruvit fresh fruit products (Creamy Cheese Fruit Salad, Milk Jelly, and Fresh Cut Fruit) with menu catalog, shopping cart, order tracking, and QRIS/Cash options for pickup & delivery.'
              : 'Website pemesanan produk buah segar Fruvit (Salad Buah Creamy Cheese, Susu Jelly, dan Buah Potong) yang dilengkapi katalog menu, keranjang belanja, cek pesanan, serta opsi pembayaran QRIS/Cash untuk pickup dan delivery.' }}
          </p>

          <div class="tag-list">
            <span class="tag">E-Commerce</span>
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
          <h3 class="modal__title" id="modal-title">{{ $isEn ? 'Fruvit — Fresh Fruit Ordering Web' : 'Web Fruvit — Pemesanan Buah Segar' }}</h3>
          <div class="modal__meta-grid">
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Role' : 'Peran' }}</span>
              <strong>Web Developer</strong>
            </div>
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Brand' : 'Produk' }}</span>
              <strong>Fruvit</strong>
            </div>
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Category' : 'Kategori' }}</span>
              <strong>{{ $isEn ? 'E-Commerce / Web App' : 'E-Commerce / Web' }}</strong>
            </div>
          </div>
          <div class="modal__section-label">{{ $isEn ? 'Project Overview' : 'Ringkasan Proyek' }}</div>
          <p>
            {{ $isEn
              ? 'Fruvit ("100% Fresh Fruit • Fresh Fruit, Better Mood!") is an online ordering website designed to make ordering fresh fruit desserts—such as Creamy Cheese Fruit Salad, Milk Jelly, and Fresh Cut Fruit—fast, hygienic, and convenient.'
              : 'Fruvit ("100% Buah Segar • Fresh Fruit, Better Mood!") adalah website pemesanan online yang memudahkan pelanggan memesan olahan buah segar—seperti Salad Buah Creamy Cheese, Susu Jelly, dan Buah Potong—secara praktis, cepat, dan higienis.' }}
          </p>
          <div class="modal__section-label">{{ $isEn ? 'Key Features' : 'Fitur Utama' }}</div>
          <ul>
            @if ($isEn)
              <li>Interactive menu catalog showcasing Creamy Cheese Fruit Salad, Milk Jelly, and Fresh Cut Fruit with clear starting prices.</li>
              <li>End-to-end ordering flow featuring Shopping Cart, Quick Order CTA, and an Order Tracking ("Cek Pesanan") page.</li>
              <li>Flexible payment and fulfillment info supporting QRIS/Cash payments as well as Pickup &amp; Delivery services.</li>
            @else
              <li>Katalog menu interaktif untuk Salad Buah Creamy Cheese, Susu Jelly, dan Buah Potong dengan informasi harga yang jelas.</li>
              <li>Alur pemesanan praktis dilengkapi fitur Keranjang, tombol Pesan Sekarang, dan halaman Cek Pesanan.</li>
              <li>Dukungan opsi pembayaran QRIS / Cash serta layanan Pickup &amp; Delivery.</li>
            @endif
          </ul>
          <div class="modal__section-label">{{ $isEn ? 'Tech / Tools' : 'Teknologi / Perangkat' }}</div>
          <div class="tag-list">
            <span class="tag">E-Commerce</span>
            <span class="tag">Laravel</span>
            <span class="tag">MySQL</span>
            <span class="tag">UI/UX</span>
          </div>
        </template>
      </article>

      <!-- PROYEK 2: SIAR (SISTEM INFORMASI ARSIP & ROUTING) -->
      <article class="project-card reveal" data-category="info-system">
        <div class="project-cover project-cover--slate">
          <img src="{{ asset('images/Siar.png') }}" alt="SIAR — Sistem Informasi Arsip & Routing Fakultas Psikologi UI" loading="lazy" />
        </div>

        <div class="project-card__body">
          <div class="project-card__meta">
            <span class="project-card__cat">{{ $isEn ? 'Information System' : 'Sistem Informasi' }}</span>
            <span>2026 • F.Psi UI</span>
          </div>
          <h3 class="project-card__title">{{ $isEn ? 'SIAR — Archive & Routing System' : 'SIAR — Sistem Informasi Arsip & Routing' }}</h3>
          <p class="project-card__desc">
            {{ $isEn
              ? 'Web-based archive and correspondence platform for the Faculty of Psychology, Universitas Indonesia featuring automatic numbering, document creation, document routing, and Faculty SSO & email login.'
              : 'Platform pengelolaan arsip dan surat untuk Fakultas Psikologi Universitas Indonesia dengan fitur penomoran otomatis, pembuatan naskah, routing distribusi naskah, serta autentikasi Login SSO Fakultas dan email.' }}
          </p>

          <div class="tag-list">
            <span class="tag">{{ $isEn ? 'Information System' : 'Sistem Informasi' }}</span>
            <span class="tag">Laravel</span>
            <span class="tag">SSO Fakultas</span>
            <span class="tag">{{ $isEn ? 'Archive & Routing' : 'Arsip & Routing' }}</span>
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

        {{-- Isi popup modal detail SIAR --}}
        <template class="project-modal-template">
          <h3 class="modal__title" id="modal-title">{{ $isEn ? 'SIAR — Archive & Document Routing System' : 'SIAR — Sistem Informasi Arsip & Routing' }}</h3>
          <div class="modal__meta-grid">
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Role' : 'Peran' }}</span>
              <strong>Web Developer</strong>
            </div>
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Institution' : 'Instansi' }}</span>
              <strong>{{ $isEn ? 'Faculty of Psychology UI' : 'Fakultas Psikologi UI' }}</strong>
            </div>
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Year' : 'Tahun' }}</span>
              <strong>2026</strong>
            </div>
          </div>
          <div class="modal__section-label">{{ $isEn ? 'Project Overview' : 'Ringkasan Proyek' }}</div>
          <p>
            {{ $isEn
              ? 'SIAR (Sistem Informasi Arsip & Routing) is a digital correspondence and archiving platform built for the Faculty of Psychology, Universitas Indonesia to manage automated numbering and document distribution.'
              : 'SIAR (Sistem Informasi Arsip & Routing) adalah platform digital pengelolaan arsip dan persuratan untuk Fakultas Psikologi Universitas Indonesia guna menangani penomoran otomatis serta distribusi naskah dinas.' }}
          </p>
          <div class="modal__section-label">{{ $isEn ? 'Key Features' : 'Fitur Utama' }}</div>
          <ul>
            @if ($isEn)
              <li>Automated document numbering, document drafting, and structured routing/distribution across faculty units.</li>
              <li>Dual authentication supporting Faculty SSO Login (for academic members &amp; staff) alongside email login.</li>
              <li>Streamlined administrative workflow improving archive traceability and document governance.</li>
            @else
              <li>Fitur Penomoran Otomatis, Pembuatan Naskah, dan Routing Naskah untuk distribusi surat secara terstruktur.</li>
              <li>Autentikasi ganda melalui Login SSO Fakultas (akses utama civitas &amp; staf) serta login menggunakan email.</li>
              <li>Membantu ketertiban tata kelola arsip digital dan percepatan alur administrasi surat di lingkungan fakultas.</li>
            @endif
          </ul>
          <div class="modal__section-label">{{ $isEn ? 'Tech / Tools' : 'Teknologi / Perangkat' }}</div>
          <div class="tag-list">
            <span class="tag">{{ $isEn ? 'Information System' : 'Sistem Informasi' }}</span>
            <span class="tag">Laravel</span>
            <span class="tag">MySQL</span>
            <span class="tag">SSO Fakultas</span>
          </div>
        </template>
      </article>

      <!-- PROYEK 3: SIKOKIN (SISTEM INFORMASI KONTRAK KINERJA) -->
      <article class="project-card reveal" data-category="info-system">
        <div class="project-cover project-cover--amber">
          <img src="{{ asset('images/Si-kokin.png') }}" alt="SIKOKIN — Sistem Informasi Kontrak Kinerja Fakultas Psikologi UI" loading="lazy" />
        </div>

        <div class="project-card__body">
          <div class="project-card__meta">
            <span class="project-card__cat">{{ $isEn ? 'Information System' : 'Sistem Informasi' }}</span>
            <span>2026 • F.Psi UI</span>
          </div>
          <h3 class="project-card__title">{{ $isEn ? 'SIKOKIN — Performance Contract System' : 'SIKOKIN — Sistem Informasi Kontrak Kinerja' }}</h3>
          <p class="project-card__desc">
            {{ $isEn
              ? 'Integrated web portal for the Faculty of Psychology, Universitas Indonesia supporting performance contract planning, target cascading, and unit performance realization evaluation with SSO UI login.'
              : 'Portal terpadu untuk Fakultas Psikologi Universitas Indonesia yang mendukung perencanaan kontrak kinerja, penurunan target, serta evaluasi realisasi kinerja unit kerja dengan akses Login SSO UI.' }}
          </p>

          <div class="tag-list">
            <span class="tag">{{ $isEn ? 'Information System' : 'Sistem Informasi' }}</span>
            <span class="tag">Laravel</span>
            <span class="tag">SSO UI</span>
            <span class="tag">{{ $isEn ? 'Performance Monitoring' : 'Monitoring Kinerja' }}</span>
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

        {{-- Isi popup modal detail SIKOKIN --}}
        <template class="project-modal-template">
          <h3 class="modal__title" id="modal-title">{{ $isEn ? 'SIKOKIN — Performance Contract Information System' : 'SIKOKIN — Sistem Informasi Kontrak Kinerja' }}</h3>
          <div class="modal__meta-grid">
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Role' : 'Peran' }}</span>
              <strong>Web Developer</strong>
            </div>
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Institution' : 'Instansi' }}</span>
              <strong>{{ $isEn ? 'Faculty of Psychology UI' : 'Fakultas Psikologi UI' }}</strong>
            </div>
            <div class="modal__meta-box">
              <span>{{ $isEn ? 'Year' : 'Tahun' }}</span>
              <strong>2026</strong>
            </div>
          </div>
          <div class="modal__section-label">{{ $isEn ? 'Project Overview' : 'Ringkasan Proyek' }}</div>
          <p>
            {{ $isEn
              ? 'SIKOKIN (Sistem Informasi Kontrak Kinerja) is an integrated performance management portal for the Faculty of Psychology, Universitas Indonesia ("Measurable Performance. Tangible Impact.") that centralizes contract planning, target cascading, and unit performance evaluation.'
              : 'SIKOKIN (Sistem Informasi Kontrak Kinerja) adalah portal terpadu bagi Fakultas Psikologi Universitas Indonesia ("Kinerja Terukur. Dampak Terasa.") untuk mengelola perencanaan kontrak kinerja, penurunan target, hingga evaluasi realisasi kinerja unit kerja.' }}
          </p>
          <div class="modal__section-label">{{ $isEn ? 'Key Features' : 'Fitur Utama' }}</div>
          <ul>
            @if ($isEn)
              <li>Structured workflow for performance contract planning, target cascading, and realization evaluation across work units.</li>
              <li>Supports SSO UI and email/username authentication backed by PUSDATIN, Faculty of Psychology UI.</li>
              <li>Provides clear, measurable visibility into unit performance indicators to support data-driven evaluation.</li>
            @else
              <li>Alur terpadu untuk perencanaan kontrak kinerja, penurunan target, dan evaluasi realisasi kinerja setiap unit kerja.</li>
              <li>Mendukung autentikasi SSO UI maupun akun email/username terintegrasi dengan PUSDATIN Fakultas Psikologi UI.</li>
              <li>Memberikan pemantauan capaian kinerja yang terukur guna mendukung evaluasi dan pengambilan keputusan berbasis data.</li>
            @endif
          </ul>
          <div class="modal__section-label">{{ $isEn ? 'Tech / Tools' : 'Teknologi / Perangkat' }}</div>
          <div class="tag-list">
            <span class="tag">{{ $isEn ? 'Information System' : 'Sistem Informasi' }}</span>
            <span class="tag">Laravel</span>
            <span class="tag">MySQL</span>
            <span class="tag">SSO UI</span>
          </div>
        </template>
      </article>
    </div>
  </div>
</section>

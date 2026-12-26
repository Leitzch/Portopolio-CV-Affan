<!-- 05. KONTAK & FORMULIR PESAN -->
<section id="contact" class="section section--tinted no-print">
  <div class="container">
    <div class="section-header reveal">
      <div class="section-meta">
        <span class="section-number">05</span>
        <span class="section-eyebrow">{{ $isEn ? 'Get in Touch' : 'Terhubung' }}</span>
      </div>
      <h2 class="section-title">{{ $isEn ? "Let's Connect" : 'Mari Berdiskusi' }}</h2>
      <p class="section-subtitle">
        {{ $isEn
          ? 'Interested in discussing internship opportunities, web or data project collaborations, or connecting further? Feel free to reach out below.'
          : 'Tertarik berdiskusi mengenai peluang magang, kolaborasi proyek web atau data, maupun kerja sama lainnya? Silakan hubungi saya melalui kontak di bawah ini.' }}
      </p>
    </div>

    <div class="contact-grid">
      <!-- Info Kontak Langsung -->
      <div class="contact-panel reveal">
        <h3 class="subsection-title">{{ $isEn ? 'Direct Contact' : 'Kontak Langsung' }}</h3>
        <div class="contact-cards">
          <div class="contact-card">
            <div>
              <div class="contact-card__label">Email</div>
              <div class="contact-card__value">
                <a href="mailto:Affanfebriantanjung03@gmail.com">Affanfebriantanjung03@gmail.com</a>
              </div>
            </div>
            <button
              type="button"
              class="btn btn--sm btn--outline"
              id="copy-email-btn"
              data-copy-text="Affanfebriantanjung03@gmail.com"
              data-copy-toast="{{ $isEn ? 'Email address copied to clipboard!' : 'Alamat email berhasil disalin!' }}"
            >{{ $isEn ? 'Copy Email' : 'Salin Email' }}</button>
          </div>

          <div class="contact-card">
            <div>
              <div class="contact-card__label">{{ $isEn ? 'Phone / WhatsApp' : 'Telepon / WhatsApp' }}</div>
              <div class="contact-card__value">
                <a href="tel:+628880819518">+62 888-0819-518</a>
              </div>
            </div>
          </div>

          <div class="contact-card">
            <div>
              <div class="contact-card__label">{{ $isEn ? 'Location' : 'Domisili' }}</div>
              <div class="contact-card__value">
                {{ $isEn ? 'Cibitung, Bekasi Regency, Indonesia' : 'Cibitung, Kab. Bekasi, Indonesia' }}
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Formulir Pesan (Divalidasi StoreContactMessageRequest & Disimpan ke Database) -->
      <form method="POST" action="{{ route('portfolio.contact') }}" class="contact-form reveal" novalidate>
        @csrf
        <h3 class="subsection-title">{{ $isEn ? 'Send a Quick Message' : 'Kirim Pesan Cepat' }}</h3>

        @if (session('contact_success'))
          <div class="alert alert--success" role="status">
            {{ session('contact_success') }}
          </div>
        @endif

        <div class="form-row">
          <div class="field">
            <label for="input-name">{{ $isEn ? 'Your Name' : 'Nama Anda' }}</label>
            <input
              type="text"
              id="input-name"
              name="name"
              value="{{ old('name') }}"
              placeholder="{{ $isEn ? 'Enter your full name' : 'Masukkan nama lengkap' }}"
              required
              autocomplete="name"
            />
            @error('name')
              <span class="field-error">{{ $message }}</span>
            @enderror
          </div>

          <div class="field">
            <label for="input-email">{{ $isEn ? 'Your Email' : 'Email Anda' }}</label>
            <input
              type="email"
              id="input-email"
              name="email"
              value="{{ old('email') }}"
              placeholder="{{ $isEn ? 'name@email.com' : 'nama@email.com' }}"
              required
              autocomplete="email"
            />
            @error('email')
              <span class="field-error">{{ $message }}</span>
            @enderror
          </div>
        </div>

        <div class="field">
          <label for="input-subject">{{ $isEn ? 'Subject' : 'Subjek' }}</label>
          <input
            type="text"
            id="input-subject"
            name="subject"
            value="{{ old('subject') }}"
            placeholder="{{ $isEn ? 'Internship opportunity / Project collaboration' : 'Peluang magang / Kolaborasi proyek' }}"
            required
          />
          @error('subject')
            <span class="field-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="field">
          <label for="input-message">{{ $isEn ? 'Message' : 'Pesan' }}</label>
          <textarea
            id="input-message"
            name="message"
            rows="4"
            placeholder="{{ $isEn ? 'Write a short message here...' : 'Tuliskan pesan singkat Anda di sini...' }}"
            required
          >{{ old('message') }}</textarea>
          @error('message')
            <span class="field-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-footer">
          <button type="submit" class="btn btn--primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <line x1="22" y1="2" x2="11" y2="13"></line>
              <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
            </svg>
            <span>{{ $isEn ? 'Send Message' : 'Kirim Pesan' }}</span>
          </button>
          <p class="form-note">
            {{ $isEn
              ? 'Messages are validated by Laravel and safely stored in the local SQLite database.'
              : 'Pesan akan divalidasi oleh Laravel dan tersimpan aman di database lokal (SQLite).' }}
          </p>
        </div>
      </form>
    </div>
  </div>
</section>

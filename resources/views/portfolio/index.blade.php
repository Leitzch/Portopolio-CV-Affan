@extends('layouts.app')

@section('content')
  @php
    $socials = $meta['socials'] ?? [];
    $hero = $content['hero'];
    $about = $content['about'];
    $experience = $content['experience'];
    $projects = $content['projects'];
    $skills = $content['skills'];
    $education = $content['education'];
    $contact = $content['contact'];
    $externalCv = !empty($meta['external_cv_pdf_url']) ? asset($meta['external_cv_pdf_url']) : '';
  @endphp

  <!-- Print-only compact CV header strip -->
  <div class="print-header print-only">
    @if (!empty($meta['email']))
      <span><strong>Email:</strong> {{ $meta['email'] }}</span>
    @endif
    @if (!empty($meta['phone']))
      <span><strong>Tel:</strong> {{ $meta['phone'] }}</span>
    @endif
    @if (!empty($contact['location_value']))
      <span><strong>{{ $contact['location_label'] }}:</strong> {{ $contact['location_value'] }}</span>
    @endif
    @if (!empty($socials['linkedin']))
      <span><strong>LinkedIn:</strong> {{ $socials['linkedin'] }}</span>
    @endif
    @if (!empty($socials['github']))
      <span><strong>GitHub:</strong> {{ $socials['github'] }}</span>
    @endif
  </div>

  <!-- HERO SECTION -->
  <section id="top" class="hero section">
    <div class="container hero-grid">
      <div class="hero-content reveal">
        <div class="status-pill no-print">
          <span class="status-pill__dot" aria-hidden="true"></span>
          <span>{{ $hero['availability'] }}</span>
        </div>

        <p class="hero-greeting">{{ $hero['greeting'] }}</p>
        <h1 class="hero-name">{{ $hero['full_name'] }}</h1>
        <p class="hero-role">{{ $hero['role'] }}</p>
        <p class="hero-summary">{{ $hero['summary'] }}</p>

        <div class="hero-actions no-print">
          <a href="#contact" class="btn btn--primary">{{ $hero['cta_primary'] }}</a>
          <a href="#projects" class="btn btn--secondary">{{ $hero['cta_secondary'] }}</a>
          <button type="button" class="btn btn--ghost" data-cv-trigger>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polyline points="6 9 6 2 18 2 18 9"></polyline>
              <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
              <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
            <span>{{ $hero['cta_cv'] }}</span>
          </button>
        </div>

        <div class="social-row no-print" aria-label="{{ $locale === 'id' ? 'Tautan sosial' : 'Social links' }}">
          @if (!empty($meta['email']))
            <a class="social-chip" href="mailto:{{ $meta['email'] }}">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
              </svg>
              <span>Email</span>
            </a>
          @endif

          @if (!empty($socials['linkedin']))
            <a class="social-chip" href="{{ $socials['linkedin'] }}" target="_blank" rel="noopener noreferrer">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                <rect x="2" y="9" width="4" height="12"></rect>
                <circle cx="4" cy="4" r="2"></circle>
              </svg>
              <span>LinkedIn</span>
            </a>
          @endif

          @if (!empty($socials['github']))
            <a class="social-chip" href="{{ $socials['github'] }}" target="_blank" rel="noopener noreferrer">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.403 5.403 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4"></path>
                <path d="M9 18c-4.51 2-5-2-7-2"></path>
              </svg>
              <span>GitHub</span>
            </a>
          @endif

          @if (!empty($socials['instagram']))
            <a class="social-chip" href="{{ $socials['instagram'] }}" target="_blank" rel="noopener noreferrer">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line>
              </svg>
              <span>Instagram</span>
            </a>
          @endif

          @if (!empty($socials['website']))
            <a class="social-chip" href="{{ $socials['website'] }}" target="_blank" rel="noopener noreferrer">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="2" x2="22" y1="12" y2="12"></line>
                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
              </svg>
              <span>Website</span>
            </a>
          @endif
        </div>
      </div>

      <aside class="hero-card reveal" aria-label="{{ $locale === 'id' ? 'Ringkasan profil' : 'Profile summary' }}">
        <div class="avatar-frame">
          @if (!empty($meta['avatar_url']))
            <img src="{{ asset($meta['avatar_url']) }}" alt="{{ $hero['full_name'] }}" />
          @else
            <div class="avatar-monogram" aria-hidden="true">{{ $meta['initials'] ?? 'AF' }}</div>
            <span class="avatar-caption">{{ $hero['photo_caption'] }}</span>
          @endif
        </div>

        <dl class="quick-info-grid">
          @foreach ($hero['quick_info'] as $info)
            <div class="quick-info-item">
              <dt>{{ $info['label'] }}</dt>
              <dd>{{ $info['value'] }}</dd>
            </div>
          @endforeach
        </dl>
      </aside>
    </div>
  </section>

  <!-- 01. ABOUT SECTION -->
  <section id="about" class="section section--tinted">
    <div class="container">
      <div class="section-header reveal">
        <div class="section-meta">
          <span class="section-number">{{ $about['number'] }}</span>
          <span class="section-eyebrow">{{ $about['eyebrow'] }}</span>
        </div>
        <h2 class="section-title">{{ $about['title'] }}</h2>
      </div>

      <div class="about-grid">
        <div class="about-prose reveal">
          @foreach ($about['paragraphs'] as $paragraph)
            <p>{{ $paragraph }}</p>
          @endforeach
        </div>

        <div class="stats-grid reveal">
          @foreach ($about['highlights'] as $item)
            <div class="stat-card">
              <div class="stat-card__value">{{ $item['value'] }}</div>
              <div class="stat-card__label">{{ $item['label'] }}</div>
              <div class="stat-card__note">{{ $item['note'] }}</div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <!-- 02. EXPERIENCE SECTION -->
  <section id="experience" class="section">
    <div class="container">
      <div class="section-header reveal">
        <div class="section-meta">
          <span class="section-number">{{ $experience['number'] }}</span>
          <span class="section-eyebrow">{{ $experience['eyebrow'] }}</span>
        </div>
        <h2 class="section-title">{{ $experience['title'] }}</h2>
        <p class="section-subtitle">{{ $experience['subtitle'] }}</p>
      </div>

      <div class="timeline">
        @foreach ($experience['items'] as $item)
          <article class="timeline-item reveal">
            <div class="timeline-item__top">
              <div>
                <h3 class="timeline-item__role">{{ $item['role'] }}</h3>
                <p class="timeline-item__org">{{ $item['organization'] }}</p>
              </div>
              <div class="timeline-item__meta">
                <span class="meta-badge">{{ $item['period'] }}</span>
                @if (!empty($item['location']))
                  <span>{{ $item['location'] }}</span>
                @endif
                @if (!empty($item['type']))
                  <span class="meta-badge">{{ $item['type'] }}</span>
                @endif
              </div>
            </div>

            @if (!empty($item['summary']))
              <p class="timeline-item__summary">{{ $item['summary'] }}</p>
            @endif

            @if (!empty($item['achievements']))
              <ul class="timeline-item__bullets">
                @foreach ($item['achievements'] as $bullet)
                  <li>{{ $bullet }}</li>
                @endforeach
              </ul>
            @endif

            @if (!empty($item['tags']))
              <div class="tag-list">
                @foreach ($item['tags'] as $tag)
                  <span class="tag">{{ $tag }}</span>
                @endforeach
              </div>
            @endif
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- 03. PROJECTS SECTION -->
  <section id="projects" class="section section--tinted">
    <div class="container">
      <div class="section-header section-header--split reveal">
        <div>
          <div class="section-meta">
            <span class="section-number">{{ $projects['number'] }}</span>
            <span class="section-eyebrow">{{ $projects['eyebrow'] }}</span>
          </div>
          <h2 class="section-title">{{ $projects['title'] }}</h2>
          <p class="section-subtitle">{{ $projects['subtitle'] }}</p>
        </div>

        <div class="filter-bar no-print" id="project-filters" role="tablist" aria-label="{{ $locale === 'id' ? 'Filter proyek' : 'Filter projects' }}">
          <button type="button" role="tab" class="filter-btn is-active" aria-selected="true" data-filter="ALL">
            {{ $projects['all_filter'] }}
          </button>
          @foreach ($categories as $cat)
            <button type="button" role="tab" class="filter-btn" aria-selected="false" data-filter="{{ $cat }}">
              {{ $cat }}
            </button>
          @endforeach
        </div>
      </div>

      <div class="projects-grid" id="projects-grid">
        @foreach ($projects['items'] as $proj)
          <article class="project-card reveal" data-category="{{ $proj['category'] }}">
            <div class="project-cover project-cover--{{ $proj['accent_tone'] ?? 'teal' }}">
              @if (!empty($proj['image_url']))
                <img src="{{ asset($proj['image_url']) }}" alt="{{ $proj['title'] }}" loading="lazy" />
              @else
                <div class="project-cover__wireframe" aria-hidden="true">
                  <div class="wireframe-bar"><span></span><span></span><span></span></div>
                  <div class="wireframe-line wireframe-line--accent"></div>
                  <div class="wireframe-line"></div>
                  <div class="wireframe-line wireframe-line--short"></div>
                </div>
              @endif
            </div>

            <div class="project-card__body">
              <div class="project-card__meta">
                <span class="project-card__cat">{{ $proj['category'] }}</span>
                <span>{{ $proj['year'] }}</span>
              </div>
              <h3 class="project-card__title">{{ $proj['title'] }}</h3>
              <p class="project-card__desc">{{ $proj['short_desc'] }}</p>

              @if (!empty($proj['tags']))
                <div class="tag-list">
                  @foreach ($proj['tags'] as $tag)
                    <span class="tag">{{ $tag }}</span>
                  @endforeach
                </div>
              @endif

              <div class="project-card__footer">
                <button type="button" class="project-detail-trigger" data-project-id="{{ $proj['id'] }}">
                  {{ $projects['view_detail'] }}
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                  </svg>
                </button>

                @if (!empty($proj['demo_url']) || !empty($proj['repo_url']))
                  <div class="project-links">
                    @if (!empty($proj['demo_url']))
                      <a class="project-ext-link" href="{{ $proj['demo_url'] }}" target="_blank" rel="noopener noreferrer">{{ $projects['live_demo'] }} &#8599;</a>
                    @endif
                    @if (!empty($proj['repo_url']))
                      <a class="project-ext-link" href="{{ $proj['repo_url'] }}" target="_blank" rel="noopener noreferrer">{{ $projects['source_code'] }} &#8599;</a>
                    @endif
                  </div>
                @endif
              </div>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- 04. SKILLS SECTION -->
  <section id="skills" class="section">
    <div class="container">
      <div class="section-header reveal">
        <div class="section-meta">
          <span class="section-number">{{ $skills['number'] }}</span>
          <span class="section-eyebrow">{{ $skills['eyebrow'] }}</span>
        </div>
        <h2 class="section-title">{{ $skills['title'] }}</h2>
        <p class="section-subtitle">{{ $skills['subtitle'] }}</p>
      </div>

      <div class="skills-grid">
        @foreach ($skills['groups'] as $group)
          <div class="skill-group reveal">
            <h3 class="skill-group__title">{{ $group['title'] }}</h3>
            <p class="skill-group__desc">{{ $group['description'] }}</p>
            <ul class="skill-list">
              @foreach ($group['items'] as $skill)
                <li class="skill-item">
                  <span class="skill-item__name">{{ $skill['name'] }}</span>
                  @if (!empty($skill['level']))
                    <span class="skill-item__level">{{ $skill['level'] }}</span>
                  @endif
                </li>
              @endforeach
            </ul>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- 05. EDUCATION & CERTIFICATIONS SECTION -->
  <section id="education" class="section section--tinted">
    <div class="container">
      <div class="section-header reveal">
        <div class="section-meta">
          <span class="section-number">{{ $education['number'] }}</span>
          <span class="section-eyebrow">{{ $education['eyebrow'] }}</span>
        </div>
        <h2 class="section-title">{{ $education['title'] }}</h2>
      </div>

      <div class="education-grid">
        <div class="reveal">
          <h3 class="subsection-title">{{ $education['education_heading'] }}</h3>
          <div class="edu-list">
            @foreach ($education['items'] as $edu)
              <article class="edu-card">
                <div class="edu-card__top">
                  <h4 class="edu-card__degree">{{ $edu['degree'] }}</h4>
                  <span class="edu-card__period">{{ $edu['period'] }}</span>
                </div>
                <p class="edu-card__inst">{{ $edu['institution'] }}</p>
                @if (!empty($edu['meta']))
                  <span class="edu-card__meta">{{ $edu['meta'] }}</span>
                @endif
                @if (!empty($edu['details']))
                  <p class="edu-card__details">{{ $edu['details'] }}</p>
                @endif
              </article>
            @endforeach
          </div>
        </div>

        <div class="reveal">
          <h3 class="subsection-title">{{ $education['certifications_heading'] }}</h3>
          <div class="cert-list">
            @foreach ($education['certifications'] as $cert)
              <article class="cert-card">
                <div>
                  <h4 class="cert-card__name">
                    @if (!empty($cert['credential_url']))
                      <a href="{{ $cert['credential_url'] }}" target="_blank" rel="noopener noreferrer">{{ $cert['name'] }} &#8599;</a>
                    @else
                      {{ $cert['name'] }}
                    @endif
                  </h4>
                  <p class="cert-card__issuer">{{ $cert['issuer'] }}</p>
                </div>
                <span class="cert-card__year">{{ $cert['year'] }}</span>
              </article>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 06. CONTACT SECTION -->
  <section id="contact" class="section no-print">
    <div class="container">
      <div class="section-header reveal">
        <div class="section-meta">
          <span class="section-number">{{ $contact['number'] }}</span>
          <span class="section-eyebrow">{{ $contact['eyebrow'] }}</span>
        </div>
        <h2 class="section-title">{{ $contact['title'] }}</h2>
        <p class="section-subtitle">{{ $contact['subtitle'] }}</p>
      </div>

      <div class="contact-grid">
        <div class="contact-panel reveal">
          <h3 class="subsection-title">{{ $contact['direct_heading'] }}</h3>
          <div class="contact-cards">
            @if (!empty($meta['email']))
              <div class="contact-card">
                <div>
                  <div class="contact-card__label">{{ $contact['email_label'] }}</div>
                  <div class="contact-card__value">
                    <a href="mailto:{{ $meta['email'] }}">{{ $meta['email'] }}</a>
                  </div>
                </div>
                <button
                  type="button"
                  class="btn btn--sm btn--outline"
                  id="copy-email-btn"
                  data-copy-text="{{ $meta['email'] }}"
                  data-copy-toast="{{ $contact['copied_toast'] }}"
                >{{ $contact['copy_email_label'] }}</button>
              </div>
            @endif

            @if (!empty($meta['phone']))
              <div class="contact-card">
                <div>
                  <div class="contact-card__label">{{ $contact['phone_label'] }}</div>
                  <div class="contact-card__value">
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $meta['phone']) }}">{{ $meta['phone'] }}</a>
                  </div>
                </div>
              </div>
            @endif

            @if (!empty($contact['location_value']))
              <div class="contact-card">
                <div>
                  <div class="contact-card__label">{{ $contact['location_label'] }}</div>
                  <div class="contact-card__value">{{ $contact['location_value'] }}</div>
                </div>
              </div>
            @endif
          </div>
        </div>

        <form method="POST" action="{{ route('portfolio.contact') }}" class="contact-form reveal" novalidate>
          @csrf
          <h3 class="subsection-title">{{ $contact['form']['heading'] }}</h3>

          @if (session('contact_success'))
            <div class="alert alert--success" role="status">
              {{ session('contact_success') }}
            </div>
          @endif

          <div class="form-row">
            <div class="field">
              <label for="input-name">{{ $contact['form']['name_label'] }}</label>
              <input
                type="text"
                id="input-name"
                name="name"
                value="{{ old('name') }}"
                placeholder="{{ $contact['form']['name_placeholder'] }}"
                required
                autocomplete="name"
              />
              @error('name')
                <span class="field-error">{{ $message }}</span>
              @enderror
            </div>

            <div class="field">
              <label for="input-email">{{ $contact['form']['email_label'] }}</label>
              <input
                type="email"
                id="input-email"
                name="email"
                value="{{ old('email') }}"
                placeholder="{{ $contact['form']['email_placeholder'] }}"
                required
                autocomplete="email"
              />
              @error('email')
                <span class="field-error">{{ $message }}</span>
              @enderror
            </div>
          </div>

          <div class="field">
            <label for="input-subject">{{ $contact['form']['subject_label'] }}</label>
            <input
              type="text"
              id="input-subject"
              name="subject"
              value="{{ old('subject') }}"
              placeholder="{{ $contact['form']['subject_placeholder'] }}"
              required
            />
            @error('subject')
              <span class="field-error">{{ $message }}</span>
            @enderror
          </div>

          <div class="field">
            <label for="input-message">{{ $contact['form']['message_label'] }}</label>
            <textarea
              id="input-message"
              name="message"
              rows="4"
              placeholder="{{ $contact['form']['message_placeholder'] }}"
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
              <span>{{ $contact['form']['submit_btn'] }}</span>
            </button>
            <p class="form-note">{{ $contact['form']['helper_note'] }}</p>
          </div>
        </form>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
  <script>
    window.PORTFOLIO_RUNTIME = @json([
      'externalCvUrl' => $externalCv,
      'projects' => $projects,
    ]);
  </script>
@endpush

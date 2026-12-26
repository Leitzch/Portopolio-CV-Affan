<!-- 01. TENTANG SAYA -->
<section id="about" class="section section--tinted">
  <div class="container">
    <div class="section-header reveal">
      <div class="section-meta">
        <span class="section-number">01</span>
        <span class="section-eyebrow">{{ $isEn ? 'Profile Overview' : 'Profil Singkat' }}</span>
      </div>
      <h2 class="section-title">{{ $isEn ? 'About Me' : 'Tentang Saya' }}</h2>
    </div>

    <div class="about-grid">
      <div class="about-prose reveal">
        @if ($isEn)
          <p>
            I am a 5th-semester Information Systems undergraduate at Telkom University Jakarta with a strong passion for developing technology-based business ideas and managing data. I am eager to explore how data can be leveraged to support effective decision-making using tools such as Pentaho and MySQL.
          </p>
          <p>
            Alongside technical work—including building web projects such as Fruvit, Siar, and Si-Kokin and serving as a Data Warehouse &amp; Business Intelligence (DWBI) Teaching Assistant—I have a keen interest in digital innovation and project management, particularly IT-enabled solutions for modern businesses.
          </p>
        @else
          <p>
            Saya merupakan mahasiswa semester 5 Program Studi Sistem Informasi di Telkom University Jakarta yang memiliki minat besar dalam bidang pengembangan ide bisnis berbasis teknologi dan pengelolaan data. Saya tertarik mempelajari lebih dalam bagaimana data dapat dimanfaatkan untuk mendukung pengambilan keputusan yang efektif melalui tools seperti Pentaho dan MySQL.
          </p>
          <p>
            Selain fokus pada aspek teknis—termasuk pengalaman membangun beberapa proyek web seperti Fruvit, Siar, dan Si-Kokin serta berperan aktif sebagai Asisten Praktikum DWBI—saya juga memiliki ketertarikan terhadap inovasi digital dan manajemen proyek, terutama yang berkaitan dengan solusi teknologi informasi di dunia bisnis modern.
          </p>
        @endif
      </div>

      <div class="stats-grid reveal">
        <div class="stat-card">
          <div class="stat-card__value">3.75</div>
          <div class="stat-card__label">{{ $isEn ? 'Current GPA' : 'IPK Saat Ini' }}</div>
          <div class="stat-card__note">{{ $isEn ? 'Out of 4.00 • Semester 5' : 'Skala 4.00 • Semester 5' }}</div>
        </div>
        <div class="stat-card">
          <div class="stat-card__value">3</div>
          <div class="stat-card__label">{{ $isEn ? 'Web Projects' : 'Proyek Web' }}</div>
          <div class="stat-card__note">Fruvit, Siar &amp; Si-Kokin</div>
        </div>
        <div class="stat-card">
          <div class="stat-card__value">DWBI</div>
          <div class="stat-card__label">{{ $isEn ? 'Lab Assistant' : 'Asisten Praktikum' }}</div>
          <div class="stat-card__note">Telkom University Jakarta</div>
        </div>
        <div class="stat-card">
          <div class="stat-card__value">{{ $isEn ? '3 Langs' : '3 Bahasa' }}</div>
          <div class="stat-card__label">{{ $isEn ? 'Languages' : 'Kemampuan Bahasa' }}</div>
          <div class="stat-card__note">ID, English &amp; Japanese</div>
        </div>
      </div>
    </div>
  </div>
</section>

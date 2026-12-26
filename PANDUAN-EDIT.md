# Panduan Struktur & Cara Edit Website Portofolio (Laravel MVC Standar)

Website ini disusun mengikuti struktur **MVC standar Laravel**: seluruh **UI/tampilan** berada di `resources/views/`, sedangkan **logika aplikasi** berada di `routes/`, `app/Http/`, dan `app/Models/`.

## 1. Cara Menjalankan
```powershell
php artisan serve
```
Lalu buka **http://127.0.0.1:8000**

## 2. Letak UI / Tampilan (`resources/views/`)
Semua teks dan tampilan halaman bisa langsung diedit di sini:
- **`resources/views/layouts/app.blade.php`** — Kerangka utama, Navbar (logo `Affan.`, menu navigasi, tombol ID/EN, Dark Mode, Cetak CV) & Footer.
- **`resources/views/portfolio/index.blade.php`** — Halaman utama yang menggabungkan seluruh bagian.
- **`resources/views/portfolio/partials/hero.blade.php`** — Badge status, nama, peran, deskripsi singkat, tombol aksi, media sosial, & kartu foto profil.
- **`resources/views/portfolio/partials/about.blade.php`** — Bagian 01 Tentang Saya & 4 kartu ringkasan (IPK 3.75, 3 Proyek Web, Asprak DWBI, 3 Bahasa).
- **`resources/views/portfolio/partials/experience.blade.php`** — Bagian 02 Pengalaman (Asprak DWBI, Bendahara II UKM Basket, Magang Industri PT Indalex).
- **`resources/views/portfolio/partials/projects.blade.php`** — Bagian 03 Portofolio Proyek Web (**Web Fruvit**, **Web Siar**, **Web Si-Kokin**) termasuk isi popup detailnya.
- **`resources/views/portfolio/partials/skills.blade.php`** — Bagian 04 Keahlian & Bahasa.
- **`resources/views/portfolio/partials/education.blade.php`** — Bagian 05 Pendidikan & Aktivitas Utama.
- **`resources/views/portfolio/partials/contact.blade.php`** — Bagian 06 Kontak Langsung & Formulir Pesan.

## 3. Letak Logika Aplikasi
- **Routing (URL):** `routes/web.php`
- **Controller (alur halaman, ganti bahasa session, simpan pesan):** `app/Http/Controllers/PortfolioController.php`
- **Validasi Form (Form Request):** `app/Http/Requests/StoreContactMessageRequest.php`
- **Model & Database:** `app/Models/ContactMessage.php` + `database/migrations/2026_12_26_000001_create_contact_messages_table.php`
- **Gaya & Interaksi Frontend:** `public/css/portfolio.css` & `public/js/portfolio.js`

## 4. Menambah Foto Profil & Screenshot Proyek
Simpan gambar di **`public/images/`**, lalu pasang tag `<img>` di:
- Foto profil → `resources/views/portfolio/partials/hero.blade.php`
- Screenshot proyek → `resources/views/portfolio/partials/projects.blade.php`

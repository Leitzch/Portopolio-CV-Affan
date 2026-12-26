# Panduan Menjalankan & Mengisi Website Portofolio CV (Laravel)

Website portofolio dan CV ini dibangun dengan **Laravel 13** sehingga bisa langsung dijalankan menggunakan `php artisan serve` tanpa perlu menjalankan Vite/npm terlebih dahulu.

## 1. Cara Menjalankan Website
Buka terminal di folder `PORTOPILIO AFFAN`, lalu jalankan seperti biasa:
```powershell
php artisan serve
```
Buka browser ke: **http://127.0.0.1:8000**

## 2. Cara Mengisi Deskripsi & Data CV Nanti
Seluruh isi teks (versi **Indonesia** dan **Inggris**), pengalaman, proyek, pendidikan, keahlian, dan kontak terpusat di satu file:
- **`config/portfolio.php`**

Anda bisa:
- **Opsi A (Paling Mudah):** Kirimkan deskripsi/CV Anda lewat chat, nanti langsung diisikan ke `config/portfolio.php`.
- **Opsi B (Edit Sendiri):** Ubah bagian bertanda `[...]` di `config/portfolio.php`. Setelah selesai, ubah `'show_draft_banner' => false` untuk menghilangkan banner Mode Draf.

## 3. Menambahkan Foto Profil & Gambar Proyek
1. Simpan gambar di folder **`public/images/`** (misalnya `public/images/foto.jpg`).
2. Di `config/portfolio.php`, isi `'avatar_url' => 'images/foto.jpg'` (dan `'image_url' => 'images/proyek-1.jpg'` untuk gambar proyek).

## 4. Melihat Pesan Masuk dari Formulir Kontak
Formulir kontak menyimpan pesan ke database SQLite (`database/database.sqlite`, tabel `contact_messages`). Untuk melihat pesan masuk lewat terminal:
```powershell
php artisan tinker --execute="App\Models\ContactMessage::latest()->get()->toArray()"
```

## 5. Cetak / Simpan CV (PDF)
Klik tombol **Cetak / PDF CV** (atau **Simpan CV (PDF)**) di website lalu pilih **Save as PDF**. Format cetak otomatis berubah menjadi tata letak CV A4 rapi sesuai bahasa (ID / EN) yang sedang aktif.

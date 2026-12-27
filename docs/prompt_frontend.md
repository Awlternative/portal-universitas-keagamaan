# Prompt Frontend — Portal Universitas Muslim Nusantara (UMN)

Simpan berkas ini di **`docs/prompt-frontend.md`**. Salin blok prompt di bawah ke **OpenCode** atau chat agen **Antigravity IDE** untuk membangun seluruh halaman publik portal sesuai `docs/PRD.md`, `AGENTS.md`, dan hasil ekspor desain Stitch di folder `design/`.

---

## Prompt Implementasi Frontend (Kopas ke OpenCode / Antigravity IDE)

```text
Baca AGENTS.md, docs/PRD.md, design/DESIGN.md, design/tokens.json, dan komponen di design/components/ terlebih dahulu.

Bangun seluruh antarmuka publik Portal "Universitas Muslim Nusantara (UMN)" (Banjarmasin, Kalimantan Selatan) menggunakan Laravel 13, Blade, Tailwind CSS, dan Alpine.js — tanpa mengubah stack ke React/Vue/Inertia.

Identitas dan arah visual (selaras hasil desain Google Stitch):
- Nama kampus: Universitas Muslim Nusantara (UMN)
- Tagline: Unggul dalam Ilmu, Kokoh dalam Nilai Keagamaan
- Rektor / Pimpinan: Mohammad Habibie
- Alamat: Banjarmasin, Kalimantan Selatan
- Kontak demo: info@umn-banjarmasin.example | (0511) 000-0000 | @umn.banjarmasin
- Palet warna: hijau zamrud tua (#0F4C3A), emas lembut (#C5A059), latar putih gading (#FAF9F6) dan putih (#FFFFFF), teks utama (#1F2937).
- Tipografi: Crimson Pro (heading serif) dan PT Sans (body sans-serif), muat melalui Google Fonts di layout utama.

Tugas yang harus dibuat:

1. Konfigurasi aset frontend
   - Pastikan resources/js/app.js mengimpor dan menjalankan Alpine.js (window.Alpine = Alpine; Alpine.start();).
   - Konfigurasikan theme warna & font di resources/css/app.css (Tailwind CSS v4) agar utilitas kelas selaras dengan token di design/.

2. Layout utama & komponen Blade reusable
   - resources/views/layouts/app.blade.php:
     - Navbar atas sticky/bersih: logo & nama UMN, menu (Beranda, Agenda Kajian, Berita, Pengumuman, Program Studi, Fasilitas), tombol "Login Admin".
     - Menu mobile hamburger interaktif menggunakan Alpine.js (rapi di lebar 360 px).
     - Slot konten utama (`@yield('content')`).
     - Footer kampus lengkap (profil singkat, alamat, kontak, tautan cepat, hak cipta UMN).
   - Komponen/partial reusable untuk kartu Agenda Kajian, badge status (Terjadwal: hijau lembut teks gelap, Selesai: abu-abu netral teks gelap, Dibatalkan: merah lembut teks gelap), badge kategori, dan tampilan paginasi.

3. Semua halaman publik wajib (dengan Blade & data dummy sementara jika backend/DB belum dibuat di Langkah 9, namun terstruktur agar mudah disambung ke Eloquent/Controller):
   - Beranda (resources/views/home.blade.php, route /):
     - Hero section dengan tagline dan 2 tombol aksi ("Lihat Agenda Kajian" & "Jelajahi Program Studi").
     - Sambutan Rektor (Mohammad Habibie).
     - Visi & Misi universitas berbasis nilai keagamaan dan akademik.
     - Highlight 3 Agenda Kajian terdekat berstatus Terjadwal.
     - Highlight Berita terbaru & Pengumuman aktif dengan tautan "Lihat semua".
     - Ringkasan Program Studi & Fasilitas Kampus.
   - Modul Khusus — Agenda Kajian & Jadwal Kegiatan:
     - resources/views/events/index.blade.php (route /kajian): header, bilah pencarian (judul/penceramah), filter dropdown Kategori (Semua, Kajian, Seminar, Peringatan, Kegiatan) dan Status (Semua, Terjadwal, Selesai, Dibatalkan) yang bertumpuk rapi di mobile 360 px, grid kartu 3 kolom (desktop 1366 px) / 1 kolom (mobile 360 px), tanggal & jam jadi badge terpisah, ikon kecil pada penceramah/lokasi, tombol "Lihat Detail" sejajar di bawah kartu, dan paginasi.
     - resources/views/events/show.blade.php (route /kajian/{slug}): breadcrumb kembali ke /kajian, poster besar proporsional (object-cover), badge kategori & status, panel info (Penceramah, Tanggal, Waktu mulai–selesai, Lokasi), dan deskripsi lengkap.
   - Berita: resources/views/news/index.blade.php (/berita) & show.blade.php (/berita/{slug}) dengan paginasi.
   - Pengumuman: resources/views/announcements/index.blade.php (/pengumuman) & show.blade.php (/pengumuman/{slug}) dengan paginasi.
   - Program Studi: resources/views/programs/index.blade.php (/program-studi) & show.blade.php (/program-studi/{slug}) dengan paginasi.
   - Fasilitas: resources/views/facilities/index.blade.php (/fasilitas) & show.blade.php (/fasilitas/{slug}) dengan paginasi.

4. Controller publik & rute (routes/web.php)
   - Daftarkan named routes untuk seluruh halaman di atas (home, events.index, events.show, news.index, news.show, announcements.index, announcements.show, programs.index, programs.show, facilities.index, facilities.show).
   - Gunakan controller publik yang rapi dan siap disambungkan ke Model + migration pada Langkah 9.

5. Kualitas & responsivitas
   - Pastikan tidak ada horizontal overflow pada lebar 360 px (mobile) maupun 1366 px (desktop).
   - Semua gambar wajib memiliki atribut alt dan rasio proporsional (object-cover).
   - Setelah selesai, jalankan `npm run build` untuk memastikan tidak ada error kompilasi Vite/Tailwind.
```

---

## Checklist Bukti Langkah 8
- [ ] Simpan file ini di `docs/prompt-frontend.md`.
- [ ] Jalankan prompt di OpenCode / Antigravity IDE sampai semua halaman publik selesai dan `npm run build` sukses.
- [ ] Jalankan server lokal (`php artisan serve`), buka di browser, lalu uji via DevTools pada dua ukuran wajib:
  - **Desktop (`1366 px`)**: simpan SS ke `docs/screenshots/08a-frontend-desktop-1366.png` (Beranda & `/kajian`).
  - **Mobile (`360 px`)**: simpan SS ke `docs/screenshots/08b-frontend-mobile-360.png` (Beranda & `/kajian`).

# AGENTS.md — Panduan Kerja Agen AI

Panduan ini wajib diikuti oleh agen AI (Antigravity IDE, OpenCode, dan asisten kode lainnya) selama membangun **Portal Institusi Universitas Muslim Nusantara — Project Nomor 6 (Universitas Berbasis Keagamaan)**.

## 1. Sumber Kebenaran
- Rujukan utama fitur, skema data, hak akses, dan kriteria selesai adalah **`docs/PRD.md`**.
- Referensi visual antarmuka berasal dari hasil ekspor Google Stitch di folder **`design/`**.
- Jika terjadi perbedaan asumsi dengan kebutuhan baru, utamakan `docs/PRD.md` dan tanyakan konfirmasi sebelum mengubah skema inti.

## 2. Stack Teknologi Wajib
- **Backend:** Laravel 13 (PHP)
- **Frontend:** Blade templating, Tailwind CSS, Alpine.js (dilarang mengganti dengan React/Vue/Inertia SPA)
- **Database Lokal:** MySQL
- **Database Produksi:** PostgreSQL di Supabase (**Data API nonaktif**)
- **Penyimpanan Media Produksi:** Supabase Storage (public bucket untuk gambar/poster)
- **Deployment:** Vercel

## 3. Aturan Keamanan & Kerahasiaan
- **Dilarang keras** menulis API key, password, token, atau isi `.env` ke dalam kode, dokumentasi, maupun riwayat Git.
- Pastikan `.env`, `vendor/`, dan kredensial lokal selalu terdaftar di `.gitignore`.
- Gunakan `.env.example` tanpa nilai rahasia untuk mendokumentasikan nama variabel environment yang diperlukan.
- Saat menyimpan screenshot API key Google Stitch di `docs/`, bagian key wajib disamarkan.

## 4. Konvensi Arsitektur & Kode
1. **Kompatibilitas Lintas Database (MySQL → PostgreSQL)**
   - Hindari tipe kolom `ENUM` khusus MySQL pada migration. Gunakan `string` (`VARCHAR`) lalu validasi nilainya di aplikasi (`in:admin,editor`, `in:kajian,seminar,peringatan,kegiatan`, `in:terjadwal,selesai,dibatalkan`).
   - Hindari query raw SQL yang hanya jalan di MySQL (seperti `DATE_FORMAT`, `IFNULL`, atau backtick literal). Gunakan Eloquent/Query Builder standar Laravel.
2. **Validasi Server, Slug, dan Paginasi**
   - Semua form autentikasi dan CRUD wajib divalidasi di sisi server menggunakan FormRequest atau `$request->validate()`.
   - Semua konten publik (`religious_events`, `news`, `announcements`, `study_programs`, `facilities`) wajib memakai **slug unik** otomatis (`Str::slug()` dengan penanganan duplikasi) dan diakses lewat URL `/modul/{slug}`.
   - Semua daftar konten publik dan tabel admin wajib menggunakan **paginasi** (`->paginate()`).
3. **Hak Akses (RBAC)**
   - Dua role pada kolom `users.role`: `admin` dan `editor`.
   - Rute `/admin/*` wajib dilindungi middleware `auth`.
   - `admin`: akses penuh ke semua modul termasuk `study_programs`, `facilities`, dan manajemen pengguna (`/admin/users`).
   - `editor`: hanya boleh mengelola `news`, `announcements`, dan `religious_events`.
   - Akses `editor` ke `/admin/users` (serta `study_programs` dan `facilities`) **wajib menghasilkan HTTP `403 Forbidden`**.
4. **Modul Khusus (`religious_events`)**
   - Pertahankan nama tabel **`religious_events`** untuk modul Agenda Kajian dan Jadwal Kegiatan.
   - Mendukung filter `category`, filter `status`, pencarian judul/penceramah (`speaker`), urutan agenda `terjadwal` terdekat di atas, serta unggah poster (`jpg`, `jpeg`, `png`, `webp`, maks. 2 MB).
5. **Penyimpanan Gambar**
   - Abstraksikan upload gambar melalui Laravel Filesystem disk agar mudah berpindah dari disk lokal saat pengembangan ke disk S3/Supabase Storage di produksi.
   - Hapus file lama saat data diperbarui dengan gambar baru atau saat data dihapus.
6. **Frontend & Responsivitas**
   - Semua halaman publik dan admin wajib rapi tanpa *horizontal overflow* pada lebar **`360 px`** (mobile) dan **`1366 px`** (desktop).
   - Gunakan Alpine.js untuk interaksi ringan (toggle menu mobile, filter dropdown, modal konfirmasi hapus).
   - Sertakan atribut `alt` pada gambar dan gunakan `object-cover` agar rasio gambar tidak terdistorsi.

## 5. Daftar Pengujian Wajib
Setiap perubahan besar pada backend atau modul khusus wajib tetap meluluskan pengujian otomatis berikut:
- `PublicPortalTest`: akses `/`, `/kajian`, dan `/kajian/{slug}` mengembalikan `200`.
- `AuthRedirectTest`: tamu yang mengakses `/admin` diarahkan ke `/login`.
- `EditorForbiddenOnUsersTest`: user dengan role `editor` ditolak `403` saat mengakses `/admin/users`.
- `AdminCrudReligiousEventTest`: `admin` dapat create/update/delete `religious_events` dan validasi server menolak input kosong.
- `SlugUniquenessAndPaginationTest`: slug unik terbuat otomatis dan paginasi berjalan benar.

Jalankan perintah berikut sebelum menyelesaikan tugas backend:
```bash
php artisan test
```

## 6. Format Perubahan & Penjelasan
- Tulis kode yang bersih, terstruktur, dan mudah dijelaskan mahasiswa saat demo ujian.
- Jangan memasang dependency/library tambahan yang tidak dibutuhkan oleh `docs/PRD.md`.
- Saat mengubah migration, controller, atau middleware, sertakan ringkasan singkat alasan perubahan dan file yang disentuh.

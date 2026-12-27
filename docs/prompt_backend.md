# Prompt Backend — Portal Universitas Muslim Nusantara (UMN)

Simpan berkas ini di **`docs/prompt-backend.md`**. Salin blok prompt di bawah ke **Antigravity IDE** atau **OpenCode** untuk membangun seluruh backend, database, autentikasi, RBAC (`admin` & `editor`), CRUD admin, serta pengujian otomatis (**bobot 30%**).

---

## Prompt Implementasi Backend (Kopas ke Antigravity IDE / OpenCode)

```text
Baca AGENTS.md dan docs/PRD.md terlebih dahulu.

Bangun seluruh backend untuk Portal "Universitas Muslim Nusantara (UMN)" pada proyek Laravel 13 ini (tanpa mengubah stack frontend Blade + Tailwind CSS + Alpine.js, dan tanpa memasang starter kit React/Vue/Inertia).

Pastikan seluruh kode kompatibel dengan MySQL (lokal) sekaligus PostgreSQL (Supabase untuk produksi):
- JANGAN gunakan kolom enum khusus MySQL di migration. Gunakan tipe string() (VARCHAR) dan validasi nilainya di sisi server (in:...).
- JANGAN gunakan raw query SQL khusus MySQL. Gunakan Eloquent / Query Builder standar Laravel.

Tugas yang harus dikerjakan:

1. Migration & Model (6 tabel: users + 5 tabel utama)
   - Update migration `users`: tambahkan kolom `role` string(20) default 'editor' (nilai valid: 'admin' atau 'editor').
   - Buat migration & model untuk:
     a. `religious_events` (modul khusus): id, title (150), slug (180, unique), speaker (120), category (30: kajian|seminar|peringatan|kegiatan), event_date (date), start_time (time), end_time (time, nullable), location (150), description (text), poster_path (255, nullable), status (20: terjadwal|selesai|dibatalkan), user_id (nullable FK -> users.id nullOnDelete), timestamps.
     b. `news`: id, title (180), slug (200, unique), excerpt (300), content (text), thumbnail_path (255, nullable), published_at (timestamp, nullable), user_id (nullable FK -> users.id nullOnDelete), timestamps.
     c. `announcements`: id, title (180), slug (200, unique), content (text), start_date (date, nullable), end_date (date, nullable), is_active (boolean, default true), timestamps.
     d. `study_programs`: id, name (150), slug (180, unique), faculty (150), degree (20), accreditation (30, nullable), description (text), image_path (255, nullable), timestamps.
     e. `facilities`: id, name (150), slug (180, unique), description (text), image_path (255, nullable), timestamps.
   - Tambahkan helper/boot logic agar slug unik terbentuk otomatis dari judul/nama (Str::slug dengan penambahan akhiran angka jika sudah dipakai).
   - Tambahkan relasi Eloquent (User hasMany ReligiousEvent/News, dll.) dan helper URL gambar agar mudah dipakai baik untuk penyimpanan lokal (`public`) maupun Supabase Storage (URL publik penuh / disk S3) di Langkah 11.

2. Seeder realistis (`DatabaseSeeder`)
   - 1 akun `admin` (contoh: admin@umn-banjarmasin.example, password di-hash) dan 1 akun `editor` (contoh: editor@umn-banjarmasin.example, password di-hash).
   - Data contoh realistis bertema Universitas Muslim Nusantara (Banjarmasin):
     - Minimal 12 data `religious_events` (campuran kategori kajian/seminar/peringatan/kegiatan dan status terjadwal/selesai/dibatalkan) agar paginasi langsung tampil.
     - Minimal 6 data `news`, 4 data `announcements`, 4 data `study_programs`, dan 4 data `facilities`.

3. Autentikasi & Proteksi Role (RBAC)
   - Halaman & controller `/login` (GET/POST) dan `/logout` (POST) bergaya selaras design system UMN (Blade + Tailwind, tampilkan pesan error validasi server).
   - Setelah login, arahkan ke `/admin`. Saat logout, invalidate session & regenerate CSRF token.
   - Buat middleware `role` (misalnya `EnsureUserHasRole`) dan daftarkan di `bootstrap/app.php`.
   - Aturan akses wajib:
     - Tamu (guest) akses `/admin/*` -> redirect ke `/login`.
     - `admin`: akses penuh ke semua modul (`/admin`, `kajian`, `berita`, `pengumuman`, `program-studi`, `fasilitas`, `users`).
     - `editor`: hanya boleh mengakses Dashboard, `kajian` (`religious_events`), `berita` (`news`), dan `pengumuman` (`announcements`).
     - `editor` yang mencoba mengakses `/admin/users` (serta `/admin/program-studi` dan `/admin/fasilitas`) WAJIB ditolak dengan HTTP **403 Forbidden**.

4. Dashboard & CRUD Admin Panel (Blade + Tailwind + Alpine.js)
   - Buat layout `resources/views/layouts/admin.blade.php` dengan sidebar responsif (drawer hamburger di mobile 360 px), header atas berisi badge peran ("Admin" / "Editor") dan tautan "Lihat Portal Publik".
   - Dashboard `/admin`: kartu statistik jumlah data tiap tabel + tabel ringkas agenda kajian terdekat.
   - CRUD lengkap dengan validasi server (FormRequest / `$request->validate()`), slug unik, paginasi, pesan flash sukses/error, dan konfirmasi hapus untuk:
     a. `/admin/kajian` (`religious_events`) — lengkap dengan filter sederhana & unggah poster (validasi jpg/jpeg/png/webp, maks. 2 MB), hapus file lama saat ganti/hapus.
     b. `/admin/berita` (`news`) — dengan unggah thumbnail.
     c. `/admin/pengumuman` (`announcements`) — dengan toggle `is_active`.
     d. `/admin/program-studi` (`study_programs`) — khusus `admin`, dengan unggah gambar.
     e. `/admin/fasilitas` (`facilities`) — khusus `admin`, dengan unggah gambar.
     f. `/admin/users` (`users`) — khusus `admin`; cegah admin menghapus akun dirinya sendiri yang sedang login.
   - Gunakan `Storage::disk(config('filesystems.uploads_disk', 'public'))` (atau konfigurasi disk serupa) agar nanti di Langkah 11 upload gambar mudah diarahkan ke disk `supabase` (S3) tanpa membongkar ulang controller.

5. Sambungkan Frontend Publik ke Database Eloquent
   - Ubah seluruh controller publik (`/`, `/kajian`, `/kajian/{slug}`, `/berita`, `/berita/{slug}`, `/pengumuman`, `/pengumuman/{slug}`, `/program-studi`, `/program-studi/{slug}`, `/fasilitas`, `/fasilitas/{slug}`) agar membaca data asli dari MySQL/Eloquent (bukan data dummy array).
   - Pastikan `/kajian` mendukung filter `category`, filter `status`, pencarian judul/penceramah (`q`), urutan agenda `terjadwal` terdekat di atas, dan `->paginate(9)->withQueryString()`.

6. Pengujian Otomatis (Minimal 5 Feature Test wajib)
   Buat minimal 5 feature test di `tests/Feature/`:
   1. `PublicPortalTest`: akses `/`, `/kajian`, dan `/kajian/{slug}` mengembalikan status 200 dan menampilkan data.
   2. `AuthRedirectTest`: guest yang mengakses `/admin` diarahkan ke `/login`.
   3. `EditorForbiddenOnUsersTest`: user dengan role `editor` ditolak dengan status HTTP **403** saat mengakses `/admin/users`.
   4. `AdminCrudReligiousEventTest`: `admin` berhasil create, update, dan delete `religious_events`, serta validasi server gagal saat field wajib kosong.
   5. `SlugUniquenessAndPaginationTest`: dua konten dengan judul sama menghasilkan slug unik berbeda dan daftar publik terpaginasi dengan benar.

7. Verifikasi Akhir
   - Jalankan `php artisan storage:link`.
   - Jalankan `php artisan migrate:fresh --seed`.
   - Jalankan `php artisan test` dan pastikan SEMUA test PASS (0 failed).
```

---

## Checklist Bukti Langkah 9
- [ ] Simpan file ini di `docs/prompt-backend.md`.
- [ ] Semua 6 tabel terbuat, seed berhasil, halaman publik & admin sudah memakai data database asli.
- [ ] Uji manual di browser: login `admin` (semua menu jalan), login `editor` (ditolak `403` saat membuka `/admin/users`), CRUD + upload poster di `/admin/kajian`.
- [ ] Jalankan `php artisan test` sampai semua test **PASS**, lalu **SS hasilnya** ke `docs/screenshots/09-php-artisan-test.png`.

# Riwayat Prompt — Portal Universitas Muslim Nusantara (UMN)

Catatan ini merangkum prompt/sesi pengerjaan proyek. Entri terbaru ditambahkan di bagian bawah.

---

## 28 Desember 2026 — Langkah 8: Frontend Publik (Laravel 13 + Blade + Tailwind CSS v4 + Alpine.js)

### Tujuan / Ringkasan Prompt
Membangun seluruh antarmuka publik Portal Universitas Muslim Nusantara sesuai `docs/PRD.md`, `AGENTS.md`, `design/DESIGN.md`, `design/tokens.json`, `design/components/`, dan `docs/prompt_frontend.md`, meliputi:
- Layout utama (navbar sticky, drawer mobile Alpine.js, footer kampus) dan komponen/partial Blade reusable (kartu agenda, badge status revisi 2, badge kategori, paginasi, header halaman, breadcrumb, tab modul).
- Seluruh halaman publik: Beranda (`/`), Agenda Kajian (`/kajian`, `/kajian/{slug}`), Berita (`/berita`, `/berita/{slug}`), Pengumuman (`/pengumuman`, `/pengumuman/{slug}`), Program Studi (`/program-studi`, `/program-studi/{slug}`), dan Fasilitas (`/fasilitas`, `/fasilitas/{slug}`).
- Controller publik dan 11 named route, paginasi, slug unik, filter/pencarian, pengumuman hanya yang aktif & dalam rentang tanggal, serta aset gambar SVG lokal.
- Verifikasi build, pengujian, responsivitas 360 px & 1366 px, dan penyimpanan bukti tangkapan layar Langkah 8.

### Daftar File Utama yang Dibuat / Diubah
**Backend & rute**
- `app/Support/PortalContent.php` (baru) — dataset dummy terpusat untuk 5 modul, siap diganti Eloquent.
- `app/Http/Controllers/PublicController.php` (baru) — seluruh aksi publik, filter, urutan, paginasi, dekorasi data tampilan, dan 404.
- `routes/web.php` — 11 named route dengan constraint slug `[a-z0-9-]+`.

**Konfigurasi & layout**
- `resources/views/layouts/app.blade.php` — layout utama, navbar aktif berbasis `routeIs()`, drawer mobile Alpine.js, footer.
- `resources/css/app.css`, `resources/js/app.js` — token tema Tailwind CSS v4, tipografi, pola dekoratif, inisialisasi Alpine.js.
- `resources/views/home.blade.php` — Beranda.

**Halaman publik**
- `resources/views/events/index.blade.php`, `resources/views/events/show.blade.php`
- `resources/views/news/index.blade.php`, `resources/views/news/show.blade.php`
- `resources/views/announcements/index.blade.php`, `resources/views/announcements/show.blade.php`
- `resources/views/programs/index.blade.php`, `resources/views/programs/show.blade.php`
- `resources/views/facilities/index.blade.php`, `resources/views/facilities/show.blade.php`

**Komponen & partial**
- `resources/views/components/icon.blade.php`, `badge-status.blade.php`, `badge-category.blade.php`, `event-card.blade.php`
- `resources/views/partials/page-header.blade.php`, `breadcrumb.blade.php`, `module-tabs.blade.php`, `pagination.blade.php`

**Aset & bukti Langkah 8**
- `public/images/*.svg` — total 34 ilustrasi lokal (24 di antaranya dibuat pada tahap ini: 9 `berita-*.svg`, 9 `prodi-*.svg`, 6 `fasilitas-*.svg`).
- `docs/screenshots/08a-frontend-desktop-1366.png`
- `docs/screenshots/08b-frontend-mobile-360.png`

### Error / Masalah yang Muncul dan Cara Perbaikannya
- **Format kode controller belum sesuai Pint** (`unary_operator_spaces`, `not_operator_with_successor_space`, `single_line_empty_body` pada `PublicController.php`) → dijalankan `vendor/bin/pint`.
- **Tautan Beranda masih hardcode** `url('/berita/'.$item['slug'])` → diganti menjadi `route('news.show', $item['slug'])`; seluruh tautan modul memakai named route.
- **Generator SVG sempat melebihi batas output tool** saat ditulis dalam satu file besar → dipecah menjadi beberapa skrip generator (berita, prodi, fasilitas A, fasilitas B).
- **Judul pada ilustrasi SVG prodi/berita bertumpuk dengan motif** (mis. PGMI dan Komunikasi–Penyiaran Islam) → perhitungan ukuran huruf disesuaikan dan SVG diregenerasi.
- **Gambar detail berita terpotong di bagian bawah** karena rasio tampilan `16/9` sementara viewBox SVG `800×500` (16/10) dengan `object-cover` → rasio diubah ke `aspect-[16/10]`.
- **Excerpt terpotong di tengah kata** → `Str::limit()` diberi opsi `preserveWords: true`.
- **Audit browser sempat melaporkan gambar lazy "broken" dan tangkapan layar tidak di posisi atas** karena skrip melakukan scroll cepat sementara CSS memakai `scroll-behavior: smooth` → skrip audit diperbaiki agar scroll per gambar, menunggu gambar selesai dimuat, dan memaksa perilaku scroll instan saat pengambilan bukti.
- **Error assertion undici (Node 24) saat sweep tautan internal** → permintaan memakai header `Connection: close` dan body respons dikonsumsi.
- **Server lokal dengan konfigurasi `.env` default gagal terhubung ke database MySQL lokal** saat smoke test → pengujian server memakai variabel environment CLI `SESSION_DRIVER=cookie` dan `CACHE_STORE=array` tanpa mengubah isi `.env`.

### Hasil Verifikasi
- `npm run build` — sukses (Vite 7 + Tailwind CSS v4).
- `php artisan test` — 2 passed (2 assertions).
- `vendor/bin/pint --test` — lolos.
- `php artisan view:cache` — seluruh template Blade berhasil dikompilasi.
- Validasi 34 file SVG di `public/images/` — semuanya XML valid.
- Audit browser headless pada 19 halaman × 2 lebar (1366 px dan 360 px), termasuk halaman 2, filter/pencarian, empty state, detail, dan 404:
  - 0 horizontal overflow, seluruh gambar termuat dan memiliki `alt`, tanpa error console/request gagal.
  - Pengumuman kedaluwarsa & nonaktif tidak tampil di daftar dan mengembalikan 404 di detail.
  - 50 tautan internal mengembalikan HTTP 200.
  - Drawer mobile Alpine.js (buka/tutup via Escape), filter auto-submit `/kajian`, dan filter kategori berita berfungsi.
- Bukti tangkapan layar Langkah 8 tersimpan di `docs/screenshots/08a-frontend-desktop-1366.png` (Beranda & `/kajian`, 1366 px) dan `docs/screenshots/08b-frontend-mobile-360.png` (Beranda & `/kajian`, 360 px).



---

## 28 Desember 2026 — Langkah 9: Backend, Database, Auth/RBAC, CRUD & Testing

### Tujuan / Ringkasan Prompt
Membangun seluruh backend Portal Universitas Muslim Nusantara sesuai `AGENTS.md`, `docs/PRD.md`, dan `docs/prompt-backend.md`, meliputi:
- Migration & Model lintas database (MySQL lokal & PostgreSQL Supabase) untuk 6 tabel (`users` + kolom `role`, `religious_events`, `news`, `announcements`, `study_programs`, `facilities`) dengan `string()` (bukan `enum` khusus MySQL).
- `DatabaseSeeder` realistis (akun `admin` dan `editor`, data agenda kajian, berita, pengumuman, program studi, dan fasilitas).
- Autentikasi `/login` & `/logout`, middleware RBAC (`guest` → `/login`, `editor` ditolak `403` pada `/admin/users`, `/admin/program-studi`, dan `/admin/fasilitas`).
- Dashboard dan CRUD admin lengkap (validasi server, slug unik otomatis, paginasi) serta menyambungkan halaman publik ke data Eloquent asli.
- Pembuatan minimal 5 feature test wajib termasuk pengujian penolakan `403` bagi `editor` di manajemen pengguna.

### Daftar File Utama yang Dibuat / Diubah
- Migration, Model, dan `DatabaseSeeder` untuk `users`, `religious_events`, `news`, `announcements`, `study_programs`, dan `facilities`.
- Auth controller, middleware role (`EnsureUserHasRole`), dan konfigurasi `bootstrap/app.php`.
- Admin controller & Blade view (`layouts/admin.blade.php`, `/admin`, `/admin/kajian`, `/admin/berita`, `/admin/pengumuman`, `/admin/program-studi`, `/admin/fasilitas`, `/admin/users`).
- `PublicController.php` & `routes/web.php` yang disambungkan ke Eloquent.
- Feature test di `tests/Feature/` (`PublicPortalTest`, `AuthRedirectTest`, `EditorForbiddenOnUsersTest`, `AdminCrudReligiousEventTest`, `SlugUniquenessAndPaginationTest`).

### Error / Masalah yang Muncul dan Cara Perbaikannya
- Sesi agen sebelumnya mencapai batas konteks/limit sehingga pencatatan histori dilakukan manual di entri ini.
- Fitur unggah gambar belum berfungsi penuh dan masih memerlukan perbaikan/penyesuaian akhir (ditindaklanjuti pada sesi polish upload gambar).

### Hasil Verifikasi
- `php artisan migrate:fresh --seed` — `[berhasil / catatan]`
- `php artisan test` — `[jumlah test passed, contoh: 5 passed]`
- Bukti tangkapan layar Langkah 9: `docs/screenshots/09-php-artisan-test.png`

---

## 28 Desember 2026 — Langkah 10: Perbaikan Fitur Upload Gambar (Disk `public` Lokal & Siap Supabase Storage)

### Tujuan / Ringkasan Prompt
Memastikan fitur unggah gambar poster `religious_events`, thumbnail `news`, serta foto `study_programs` dan `facilities` berfungsi penuh di lokal (disk `public`) dan siap dipindahkan ke Supabase Storage pada Langkah 11, meliputi:
- Pemeriksaan seluruh form create/edit admin: atribut `enctype="multipart/form-data"` serta kesesuaian nama input file (`poster`, `thumbnail`, `image`) dengan aturan validasi controller.
- Penyimpanan file melalui abstraksi `MediaStorage` berbasis `config('filesystems.uploads_disk', 'public')`, termasuk penghapusan file lama saat gambar diganti atau data dihapus.
- Resolusi URL gambar yang benar pada view publik dan admin untuk file hasil unggahan baru (tidak jatuh ke path hardcoded `public/images/`).
- Verifikasi symlink `php artisan storage:link`.
- Uji unggah 1 poster melalui `/admin/kajian` pada server lokal, lalu memastikan `php artisan test` tetap PASS.

### Daftar File Utama yang Diubah / Ditambahkan
- `app/Support/MediaStorage.php` — penyimpanan memakai `storePublicly()` dengan opsi `disk` dari `uploads_disk`; `url()` untuk disk lokal (`driver = local`) memakai `asset('storage/...')` agar host/port mengikuti request aktif, sedangkan disk non-lokal (Supabase/S3) tetap memakai `Storage::disk(...)->url()`.
- `tests/Concerns/CreatesFakeImages.php` (baru) — trait fixture `fakePngUpload()` berbasis byte PNG valid via `UploadedFile::fake()->createWithContent()` agar pengujian unggah tidak bergantung pada ekstensi GD.
- `tests/Feature/AdminCrudReligiousEventTest.php` — memakai trait fixture `CreatesFakeImages` tanpa GD; menambah assertion URL poster hasil unggahan pada halaman publik.
- `tests/Feature/MediaUploadTest.php` (baru) — pengujian unggah, ganti (file lama terhapus), hapus, dan tampilan URL gambar pada halaman admin & publik untuk `news`, `study_programs`, serta `facilities`, termasuk pemeriksaan `enctype` dan nama input.
- `.env.example` — menambahkan `FILESYSTEM_UPLOADS_DISK=public` serta nama variabel kosong `SUPABASE_S3_*` dan `SUPABASE_STORAGE_PUBLIC_URL` untuk persiapan Langkah 11 tanpa kredensial.
- `tests/Feature/ExampleTest.php` — perapian format sesuai Pint.

Catatan pemeriksaan (tanpa perubahan kode karena sudah sesuai): 8 form create/edit admin (`events`, `news`, `programs`, `facilities`) sudah memakai `enctype="multipart/form-data"` dan nama input yang cocok dengan validasi; keempat admin controller sudah memakai `MediaStorage` untuk `store`, `replace`, dan `delete`.

### Error / Masalah yang Muncul dan Cara Perbaikannya
- **`php artisan test` gagal dengan `LogicException: GD extension is not installed`** pada `AdminCrudReligiousEventTest` karena `UploadedFile::fake()->image()` membutuhkan ekstensi GD yang tidak terpasang di PHP lokal → diganti dengan `UploadedFile::fake()->createWithContent()` memakai byte PNG 1×1 valid sehingga pengujian unggah gambar tidak bergantung pada GD.
- **URL gambar lokal berpotensi salah host/port** karena `Storage::disk('public')->url()` memakai `APP_URL` statis (`http://localhost`), sementara server lokal berjalan di `http://127.0.0.1:8000`/port lain → `MediaStorage::url()` untuk disk lokal diubah memakai `asset('storage/'.ltrim($path, '/'))` sehingga mengikuti host/port request; disk Supabase tetap memakai URL dari konfigurasi disk S3.
- **`vendor/bin/pint --test` melaporkan format** pada `MediaStorage.php` dan `ExampleTest.php` → dijalankan `vendor/bin/pint`.
- **`php artisan storage:link` melaporkan tautan sudah ada** → diverifikasi junction `public/storage` mengarah ke `storage/app/public` dan gambar unggahan dapat diakses lewat `/storage/...`.

### Hasil Verifikasi
- `php artisan storage:link` — tautan `public/storage` → `storage/app/public` tersedia (sudah dibuat sebelumnya, valid).
- `php artisan test` — **16 passed (171 assertions)**, termasuk `AdminCrudReligiousEventTest` dan 3 test baru `MediaUploadTest`.
- `vendor/bin/pint --test` — PASS.
- Uji unggah nyata via `php artisan serve --host=127.0.0.1 --port=8123`:
  - Login admin lalu `POST` multipart ke `/admin/kajian` → redirect `302` ke `/admin/kajian`.
  - Event id `14` (`kajian-uji-poster-upload-2026`) tersimpan dengan `poster_path = events/ceZBg3iYbuu7syOrg7rLq3IOVwq9ua9FdEG8zSNu.png` di `storage/app/public/events/` (68 byte, PNG valid).
  - URL poster di halaman publik detail `http://127.0.0.1:8123/kajian/kajian-uji-poster-upload-2026` adalah `http://127.0.0.1:8123/storage/events/ceZBg3iYbuu7syOrg7rLq3IOVwq9ua9FdEG8zSNu.png` dan mengembalikan **HTTP 200 `image/png`**.
  - Gambar juga tampil di halaman admin `/admin/kajian` dan event tampil di daftar publik `/kajian`.
- Siap Langkah 11: ubah `FILESYSTEM_UPLOADS_DISK=supabase` dan isi variabel `SUPABASE_S3_*` + `SUPABASE_STORAGE_PUBLIC_URL` di environment produksi; tidak perlu mengubah controller/view.
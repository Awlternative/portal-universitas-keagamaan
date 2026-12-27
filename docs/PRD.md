# Product Requirements Document (PRD)
## Portal Institusi Universitas Muslim Nusantara — Project Nomor 6 (Universitas Berbasis Keagamaan)

| Atribut | Detail |
| :--- | :--- |
| Mata Kuliah | WEB (Praktik Berbasis Project / UAS) |
| Program Studi / Semester | Teknik Informatika — Semester III |
| Dosen Pengampu | Arifin Noor Asyikin |
| Nomor & Tema Project | Project 6 — Universitas Berbasis Keagamaan |
| Modul Khusus | Agenda Kajian dan Jadwal Kegiatan (`religious_events`) |
| Stack Teknologi | Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL & Storage (Supabase), Vercel |
| Alat Bantu Pengembangan | Google Stitch, Antigravity IDE (MCP Stitch), OpenCode |
| Nama / NIM Mahasiswa | Muhammad Awla Ridhani / C030325021 |

---

## 1. Latar Belakang dan Tujuan Produk

Portal institusi **Universitas Muslim Nusantara** adalah aplikasi web informasi perguruan tinggi berbasis keagamaan yang dibangun secara penuh (*end-to-end*) mulai dari perancangan PRD, desain antarmuka, implementasi frontend dan backend, migrasi basis data, hingga *deployment* daring.

Tujuan utama produk ini adalah:
1. Menyediakan pusat informasi resmi kampus bagi calon mahasiswa, mahasiswa aktif, dosen, dan masyarakat umum melalui tampilan yang rapi dan responsif pada perangkat *mobile* (`360 px`) maupun desktop (`1366 px`).
2. Menyediakan panel admin berbasis peran (*role-based access control*) agar tim pengelola dapat memperbarui konten portal secara mandiri, aman, dan tervalidasi di sisi server.
3. Menghadirkan **modul khusus Agenda Kajian dan Jadwal Kegiatan (`religious_events`)** sebagai pembeda utama portal universitas berbasis keagamaan, baik pada halaman publik maupun manajemen CRUD di panel admin.

---

## 2. Identitas Singkat Institusi (Konfigurasi Konten)

Nilai di dalam tanda kurung siku dapat disesuaikan dengan identitas universitas yang dipilih:
- **Nama Institusi:** `Universitas Muslim Nusantara`
- **Singkatan:** `UMN`
- **Tagline:** `Unggul dalam Ilmu, Kokoh dalam Nilai Keagamaan`
- **Alamat:** `Banjarmasin, Kalimantan Selatan`
- **Email & Telepon:** `info@umn-banjarmasin.example` | `(0511) 000-0000`
- **Media Sosial:** `@umn.banjarmasin`

---

## 3. Peran Pengguna dan Matriks Hak Akses (RBAC)

Aplikasi menerapkan tiga kelompok pengguna: **Publik (Tamu)**, **`editor`**, dan **`admin`**.

| Modul / Fitur | Publik (Tanpa Login) | Editor (`role = editor`) | Admin (`role = admin`) |
| :--- | :---: | :---: | :---: |
| Halaman Beranda & Visi-Misi | Baca | Baca | Baca |
| Berita (`news`) — Daftar & Detail | Baca | Lihat, Tambah, Ubah, Hapus | Lihat, Tambah, Ubah, Hapus |
| Pengumuman (`announcements`) | Baca | Lihat, Tambah, Ubah, Hapus | Lihat, Tambah, Ubah, Hapus |
| Agenda Kajian (`religious_events`) *(Modul Khusus)* | Baca & Filter | Lihat, Tambah, Ubah, Hapus | Lihat, Tambah, Ubah, Hapus |
| Program Studi (`study_programs`) | Baca | Tidak Ada Akses (`403`) | Lihat, Tambah, Ubah, Hapus |
| Fasilitas Kampus (`facilities`) | Baca | Tidak Ada Akses (`403`) | Lihat, Tambah, Ubah, Hapus |
| Manajemen Pengguna (`users`) | Tidak Ada Akses (Redirect Login) | **Ditolak (`403 Forbidden`)** | Lihat, Tambah, Ubah, Hapus |

Aturan akses wajib:
- Pengguna yang belum login dan mengakses rute `/admin/*` wajib diarahkan ke halaman `/login`.
- Pengguna dengan `role = editor` yang mencoba mengakses manajemen pengguna (`/admin/users`) **wajib mendapatkan respons HTTP `403 Forbidden`**.

---

## 4. Kebutuhan Fungsional

### 4.1 Fitur Publik (Frontend)

Semua halaman publik dibangun dengan Laravel Blade, Tailwind CSS, dan Alpine.js, menggunakan layout utama yang konsisten (navbar responsif, area konten, dan footer kampus).

1. **Beranda (`/`)**
   - **Hero Section:** judul utama, tagline kampus, tombol aksi cepat menuju Agenda Kajian dan Program Studi.
   - **Sambutan Pimpinan:** foto, nama pimpinan (`Mohammad Habibie`), jabatan, dan ringkasan sambutan.
   - **Visi & Misi:** visi universitas dan daftar misi berbasis nilai keagamaan dan akademik.
   - **Highlight Agenda Kajian Terdekat:** maksimal 3–4 agenda berstatus `terjadwal` dari tabel `religious_events`.
   - **Highlight Berita & Pengumuman Terbaru:** artikel terbaru dari `news` dan pengumuman aktif dari `announcements`.
   - **Ringkasan Program Studi & Fasilitas:** cuplikan kartu dari `study_programs` dan `facilities`.
   - **Footer:** informasi singkat kampus, tautan navigasi, kontak resmi, dan hak cipta.

2. **Modul Khusus: Agenda Kajian dan Jadwal Kegiatan (`/kajian` & `/kajian/{slug}`)**
   - **Halaman Daftar (`/kajian`):**
     - Menampilkan daftar kajian/kegiatan dengan **paginasi** (misalnya 9 item per halaman).
     - **Filter kategori** (`kajian`, `seminar`, `peringatan`, `kegiatan`).
     - **Filter status** (`terjadwal`, `selesai`, `dibatalkan`).
     - **Pencarian** berdasarkan judul kajian atau nama penceramah (`speaker`).
     - Urutan bawaan: agenda `terjadwal` terdekat di posisi paling atas.
   - **Halaman Detail (`/kajian/{slug}`):**
     - Diakses menggunakan **slug unik**.
     - Menampilkan poster/gambar (dari Supabase Storage saat produksi), judul, kategori, status, nama penceramah, tanggal, jam mulai–selesai, lokasi, dan deskripsi lengkap.
     - Tombol kembali ke daftar agenda kajian.

3. **Berita (`/berita` & `/berita/{slug}`)**
   - Daftar berita terbit dengan thumbnail, ringkasan (`excerpt`), tanggal terbit, dan **paginasi**.
   - Halaman detail berita menggunakan **slug unik**.

4. **Pengumuman (`/pengumuman` & `/pengumuman/{slug}`)**
   - Daftar pengumuman yang sedang aktif (`is_active = true`) dengan rentang tanggal dan **paginasi**.
   - Halaman detail pengumuman menggunakan **slug unik**.

5. **Program Studi (`/program-studi` & `/program-studi/{slug}`)**
   - Daftar program studi lengkap dengan fakultas, jenjang, dan akreditasi.
   - Halaman detail program studi menggunakan **slug unik**.

6. **Fasilitas (`/fasilitas` & `/fasilitas/{slug}`)**
   - Daftar fasilitas kampus (masjid kampus, perpustakaan, laboratorium, asrama, dll.) beserta foto.
   - Halaman detail fasilitas menggunakan **slug unik**.

### 4.2 Fitur Admin Panel (Backend)

1. **Autentikasi (`/login`, `/logout`)**
   - Login menggunakan `email` dan `password` yang ter-hash.
   - Validasi input di server dan pesan kesalahan yang jelas bila kredensial salah.
   - Logout yang menginvalidasi sesi dan meregenerasi CSRF token.

2. **Dashboard (`/admin`)**
   - Kartu ringkasan jumlah data: Agenda Kajian, Berita, Pengumuman, Program Studi, Fasilitas, dan (khusus `admin`) jumlah Pengguna.
   - Tabel ringkas jadwal kajian terdekat.

3. **CRUD Modul Khusus — Agenda Kajian (`religious_events`)**
   - **Create & Update:** input judul, penceramah, kategori, tanggal, jam mulai, jam selesai, lokasi, status, deskripsi, dan unggah poster (validasi tipe `jpg/jpeg/png/webp`, maks. 2 MB).
   - **Slug otomatis & unik** dari judul saat data dibuat (dan diperbarui atau dijaga unik jika diedit).
   - **Delete:** hapus data beserta file poster terkait di penyimpanan.
   - Daftar data di admin menggunakan **paginasi** dan filter sederhana.

4. **CRUD Berita (`news`)**
   - Kelola judul, slug unik, ringkasan, isi lengkap, thumbnail, dan tanggal terbit (`published_at`).

5. **CRUD Pengumuman (`announcements`)**
   - Kelola judul, slug unik, isi pengumuman, tanggal mulai (`start_date`), tanggal berakhir (`end_date`), dan toggle status aktif (`is_active`).

6. **CRUD Program Studi (`study_programs`) — Khusus `admin`**
   - Kelola nama prodi, slug unik, fakultas, jenjang, akreditasi, deskripsi, dan gambar.

7. **CRUD Fasilitas (`facilities`) — Khusus `admin`**
   - Kelola nama fasilitas, slug unik, deskripsi, dan gambar.

8. **Manajemen Pengguna (`/admin/users`) — Khusus `admin`**
   - Tambah, lihat, ubah nama/email/role (`admin` atau `editor`)/password, serta hapus pengguna.
   - Validasi email unik dan pencegahan penghapusan akun yang sedang dipakai login.
   - Setiap percobaan akses oleh `editor` wajib mengembalikan **`403 Forbidden`**.

---

## 5. Rancangan Struktur Data (Skema Basis Data)

Skema terdiri dari **6 tabel utama** (5 tabel selain `users`, memenuhi syarat minimal 4 tabel selain `users`). Seluruh tipe kolom dirancang agar kompatibel di **MySQL (lokal)** maupun **PostgreSQL (Supabase)**.

### 5.1 Tabel `users`

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `BIGINT` (PK, Auto) | ID unik pengguna |
| `name` | `VARCHAR(100)` | Nama lengkap |
| `email` | `VARCHAR(150)` (UNIQUE) | Email login |
| `password` | `VARCHAR(255)` | Kata sandi ter-hash |
| `role` | `VARCHAR(20)` | Nilai: `admin` atau `editor` (default: `editor`) |
| `remember_token` | `VARCHAR(100)` (NULL) | Token sesi |
| `created_at` / `updated_at` | `TIMESTAMP` | Waktu pembuatan & pembaruan |

### 5.2 Tabel `religious_events` *(Modul Khusus)*

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `BIGINT` (PK, Auto) | ID unik agenda kajian |
| `title` | `VARCHAR(150)` | Judul kajian atau kegiatan |
| `slug` | `VARCHAR(180)` (UNIQUE) | Slug URL unik |
| `speaker` | `VARCHAR(120)` | Nama penceramah / pemateri / penanggung jawab |
| `category` | `VARCHAR(30)` | `kajian`, `seminar`, `peringatan`, atau `kegiatan` |
| `event_date` | `DATE` | Tanggal pelaksanaan |
| `start_time` | `TIME` | Waktu mulai |
| `end_time` | `TIME` (NULL) | Waktu selesai (opsional) |
| `location` | `VARCHAR(150)` | Lokasi fisik atau tautan daring |
| `description` | `TEXT` | Deskripsi lengkap kegiatan |
| `poster_path` | `VARCHAR(255)` (NULL) | Path/URL poster (lokal atau Supabase Storage) |
| `status` | `VARCHAR(20)` | `terjadwal`, `selesai`, atau `dibatalkan` |
| `user_id` | `BIGINT` (FK → `users.id`, NULL) | Pembuat/editor data |
| `created_at` / `updated_at` | `TIMESTAMP` | Waktu pembuatan & pembaruan |

### 5.3 Tabel `news` (Berita)

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `BIGINT` (PK, Auto) | ID unik berita |
| `title` | `VARCHAR(180)` | Judul berita |
| `slug` | `VARCHAR(200)` (UNIQUE) | Slug URL unik |
| `excerpt` | `VARCHAR(300)` | Ringkasan singkat berita |
| `content` | `TEXT` | Isi lengkap berita |
| `thumbnail_path` | `VARCHAR(255)` (NULL) | Path/URL gambar thumbnail |
| `published_at` | `TIMESTAMP` (NULL) | Waktu publikasi |
| `user_id` | `BIGINT` (FK → `users.id`, NULL) | Penulis berita |
| `created_at` / `updated_at` | `TIMESTAMP` | Waktu pembuatan & pembaruan |

### 5.4 Tabel `announcements` (Pengumuman)

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `BIGINT` (PK, Auto) | ID unik pengumuman |
| `title` | `VARCHAR(180)` | Judul pengumuman |
| `slug` | `VARCHAR(200)` (UNIQUE) | Slug URL unik |
| `content` | `TEXT` | Isi pengumuman |
| `start_date` | `DATE` (NULL) | Tanggal mulai tampil |
| `end_date` | `DATE` (NULL) | Tanggal berakhir |
| `is_active` | `BOOLEAN` | Status tampil di publik (default: `true`) |
| `created_at` / `updated_at` | `TIMESTAMP` | Waktu pembuatan & pembaruan |

### 5.5 Tabel `study_programs` (Program Studi)

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `BIGINT` (PK, Auto) | ID unik program studi |
| `name` | `VARCHAR(150)` | Nama program studi |
| `slug` | `VARCHAR(180)` (UNIQUE) | Slug URL unik |
| `faculty` | `VARCHAR(150)` | Nama fakultas |
| `degree` | `VARCHAR(20)` | Jenjang (mis. `D3`, `S1`, `S2`) |
| `accreditation` | `VARCHAR(30)` (NULL) | Status akreditasi |
| `description` | `TEXT` | Profil singkat & prospek lulusan |
| `image_path` | `VARCHAR(255)` (NULL) | Path/URL foto program studi |
| `created_at` / `updated_at` | `TIMESTAMP` | Waktu pembuatan & pembaruan |

### 5.6 Tabel `facilities` (Fasilitas Kampus)

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `BIGINT` (PK, Auto) | ID unik fasilitas |
| `name` | `VARCHAR(150)` | Nama fasilitas |
| `slug` | `VARCHAR(180)` (UNIQUE) | Slug URL unik |
| `description` | `TEXT` | Deskripsi fasilitas |
| `image_path` | `VARCHAR(255)` (NULL) | Path/URL foto fasilitas |
| `created_at` / `updated_at` | `TIMESTAMP` | Waktu pembuatan & pembaruan |

Catatan kompatibilitas lintas database:
- Gunakan tipe `VARCHAR` dengan validasi enum di aplikasi (`in:admin,editor`, `in:kajian,seminar,peringatan,kegiatan`, `in:terjadwal,selesai,dibatalkan`) agar migrasi dari MySQL ke PostgreSQL berjalan mulus tanpa kendala sintaks enum khusus.

---

## 6. Persyaratan Non-Fungsional dan Keamanan

1. **Responsivitas:** Tampilan publik dan admin rapi tanpa *horizontal overflow* pada lebar layar **`360 px`** (mobile) dan **`1366 px`** (desktop).
2. **Validasi Server:** Seluruh form CRUD dan autentikasi divalidasi di sisi server menggunakan FormRequest atau `$request->validate()`.
3. **Keamanan Repositori:** File `.env`, API key Stitch, kredensial Supabase, dan kata sandi dilarang masuk ke repositori GitHub. Screenshot API key Stitch pada dokumentasi wajib disamarkan.
4. **Konfigurasi Supabase:** **Data API** pada proyek Supabase dinonaktifkan sesuai ketentuan tugas; akses data hanya melalui koneksi PostgreSQL dari backend Laravel.
5. **Penyimpanan Media:** Unggahan gambar (`poster_path`, `thumbnail_path`, `image_path`) disimpan di **Supabase Storage** pada lingkungan produksi dan ditampilkan menggunakan URL publik yang valid.
6. **Performa & UX:** Daftar konten publik maupun tabel admin menggunakan paginasi; gambar diberi atribut `alt` dan rasio proporsional (`object-cover`).

---

## 7. Rencana Pengujian Otomatis (`php artisan test`)

Target minimal **5 feature test** yang wajib lulus:

1. **`PublicPortalTest`** — Halaman beranda (`/`), daftar kajian (`/kajian`), dan detail kajian (`/kajian/{slug}`) dapat diakses dengan status HTTP `200` dan menampilkan data yang sesuai.
2. **`AuthRedirectTest`** — Pengunjung yang belum login diarahkan ke `/login` saat mencoba mengakses rute `/admin`.
3. **`EditorForbiddenOnUsersTest`** — Pengguna dengan `role = editor` yang mengakses rute manajemen pengguna (`/admin/users`) **ditolak dengan status HTTP `403 Forbidden`**.
4. **`AdminCrudReligiousEventTest`** — Pengguna `admin` dapat membuat, memperbarui, dan menghapus data `religious_events`, serta validasi server gagal ketika kolom wajib dikosongkan.
5. **`SlugUniquenessAndPaginationTest`** — Konten publik (`religious_events` dan `news`) menghasilkan slug unik meskipun judul sama dan menampilkan paginasi dengan benar.

---

## 8. Kriteria Selesai (Definition of Done)

Proyek dianggap selesai apabila seluruh butir berikut terpenuhi:
- [ ] `docs/PRD.md`, `AGENTS.md`, `docs/prompt-desain.md`, `docs/prompt-frontend.md`, dan `docs/prompt-backend.md` tersimpan rapi di repositori.
- [ ] Desain selesai di Google Stitch dengan minimal 2 kali revisi tercatat, API key tersamarkan di bukti screenshot, dan file desain terekspor ke `design/` melalui MCP Stitch di Antigravity IDE.
- [ ] OpenCode terinstal (`opencode --version` terdokumentasi) dan kode berada di repositori GitHub tanpa `.env` atau API key.
- [ ] Semua fitur dasar portal publik dan modul khusus **`religious_events`** berfungsi dengan slug unik, filter, paginasi, serta rapi di lebar `360 px` dan `1366 px`.
- [ ] Minimal 4 tabel utama selain `users` tersedia (PRD ini merancang 5 tabel selain `users`).
- [ ] Login, role `admin` & `editor`, CRUD admin, validasi server, dan seluruh 5 feature test lulus (`php artisan test` PASS).
- [ ] Proyek Supabase aktif dengan Data API nonaktif, `php artisan migrate --seed` berhasil di PostgreSQL, dan unggahan gambar masuk ke Supabase Storage.
- [ ] Aplikasi berhasil di-deploy ke Vercel, URL publik dapat diakses tanpa login, serta fitur publik dan admin telah diuji langsung di internet.
- [ ] Laporan PDF (`Laporan_UAS_WEB_NAMA_NIM.pdf`), folder `docs/`, video demo YouTube (5–8 menit, Unlisted/Public), tautan GitHub, dan akun admin uji (dikirim terpisah) siap dikumpulkan.

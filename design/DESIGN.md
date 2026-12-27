# Design System & Panduan Layout — Portal Universitas Muslim Nusantara (UMN)

Sumber desain: Google Stitch — Proyek **Portal Universitas Muslim Nusantara (UMN)** (`projects/10713864757958926627`), *Design System Asset*: `assets/canvas_node_node_9931087695510071153`.
Selaras dengan **`docs/PRD.md`** dan catatan revisi di **`docs/prompt-desain.md`** (Revisi 1 & Revisi 2, 28 Desember 2026).

> **Status Ekspor:** Seluruh informasi *design system* (`design-system.json`, `manifest.json`, `tokens.json`, `stitch-designMd.md`), referensi kode HTML komponen (`components/*.html`), metadata proyek (`project.json`), inventaris layar (`screens.json`), serta **seluruh 14 berkas HTML mentah layar individual (`screens/*.html`)** telah berhasil diunduh dan diverifikasi dari Stitch MCP.

---

## 1. Filosofi & Arah Visual

Portal resmi **Universitas Muslim Nusantara (UMN)** memadukan **Minimalisme Editorial** dengan **Keteraturan Akademik Modern**:
- **Karakter:** Formal, hangat, berwibawa, tenang, dan mudah dipindai oleh civitas akademika maupun masyarakat umum.
- **Aksen Arsitektural:** Sentuhan geometris halus bernuansa arsitektur Islam yang terkendali (tidak ramai/berlebihan).
- **Kenyamanan Baca:** Ruang napas (*whitespace*) lega, hierarki tipografi *serif–sans* yang tegas, dan kontras teks standar **WCAG AA**.
- **Stack Implementasi:** Laravel 13 Blade + Tailwind CSS + Alpine.js (responsif tanpa *horizontal overflow* di lebar **`360 px`** dan **`1366 px`**).

---

## 2. Palet Warna

Warna utama berpusat pada **Hijau Zamrud Tua** (`#0F4C3A`), dipadukan dengan **Emas Lembut** (`#C5A059`) sebagai aksen kehormatan, di atas kanvas **Putih Gading** (`#FAF9F6`) dan **Putih** (`#FFFFFF`) dengan teks **Abu-Abu Gelap** (`#1F2937`).

### 2.1 Warna Identitas & Permukaan

| Token | Hex | Peran & Penggunaan |
| :--- | :--- | :--- |
| `hijau-zamrud` / `primary` | `#0F4C3A` | Warna utama institusi: navbar aksen, tombol aksi utama, penanda tab/navigasi aktif, heading penekanan |
| `on-primary` | `#FFFFFF` | Teks dan ikon di atas latar `primary` |
| `primary-container` | `#C2FDE4` | Latar kontainer aksen hijau lembut / highlight aktif |
| `on-primary-container` | `#002117` | Teks kontras tinggi di atas `primary-container` |
| `emas-lembut` / `accent` | `#C5A059` | Aksen selektif: garis pemisah halus, indikator tab aktif, lencana istimewa, sorotan arsitektural |
| `on-accent` | `#261900` | Teks gelap di atas latar `accent` |
| `secondary` | `#775A19` | Warna sekunder hangat untuk tautan aksen atau ikon pendukung |
| `on-secondary` | `#FFFFFF` | Teks di atas `secondary` |
| `secondary-container` | `#FFEFD7` | Latar lencana kategori (mis. *Kajian*) dan kotak sorotan hangat |
| `on-secondary-container` | `#412D00` | Teks di atas `secondary-container` |
| `putih-gading` / `surface` | `#FAF9F6` | Latar kanvas utama halaman publik dan area konten |
| `surface-container-lowest` | `#FFFFFF` | Latar kartu konten, input form, tabel, dan header |
| `surface-container-low` | `#EAF3ED` | Wadah aksen hijau sangat lembut (mis. panel info, Visi & Misi, sidebar/section highlight) |
| `surface-container` | `#DCE5DE` | Latar pemisah tonal / hover halus |
| `abu-gelap` / `on-surface` | `#1F2937` | Warna teks utama berstandar kontras tinggi |
| `on-surface-variant` | `#3D4756` | Warna teks sekunder, caption, metadata, label pendukung |
| `outline` | `#57605C` | Garis tegas elemen interaktif / border fokus |
| `outline-variant` | `#BFC9C3` | Garis pemisah tipis & border kartu bernuansa *low-contrast outline* |
| `error` | `#BA1A1A` | Pesan error validasi server & aksi destruktif |
| `on-error` | `#FFFFFF` | Teks di atas latar `error` |

### 2.2 Warna Badge Status (`religious_events`) — Standar Revisi 2

| Status | Latar (`bg`) | Teks (`text`) | Penggunaan |
| :--- | :--- | :--- | :--- |
| **Terjadwal** | `#C2FDE4` (`status-scheduled-bg`) | `#003829` (`status-scheduled-text`) | Agenda aktif yang akan berlangsung |
| **Selesai** | `#D9E3F6` (`status-completed-bg`) | `#27313F` (`status-completed-text`) | Agenda yang telah terlaksana |
| **Dibatalkan** | `#FFDAD6` (`status-cancelled-bg`) | `#690005` (`status-cancelled-text`) | Agenda yang dibatalkan |

> **Catatan Konsistensi:** Berkas *sticker sheet* awal [`components/badge.html`](components/badge.html) masih memakai token `surface-container` untuk *Selesai* dan `error` solid untuk *Dibatalkan*. Saat implementasi Blade/Tailwind, **gunakan pasangan token `status-*` Revisi 2 di atas** agar sesuai dengan `stitch-designMd.md` dan `docs/prompt-desain.md` (kontras lembut dan mudah dipindai).

### 2.3 Contoh Konfigurasi Tailwind CSS (`@theme`)

```css
@theme {
  --color-primary: #0F4C3A;
  --color-on-primary: #FFFFFF;
  --color-primary-container: #C2FDE4;
  --color-on-primary-container: #002117;
  --color-accent: #C5A059;
  --color-on-accent: #261900;
  --color-secondary: #775A19;
  --color-on-secondary: #FFFFFF;
  --color-secondary-container: #FFEFD7;
  --color-on-secondary-container: #412D00;

  --color-surface: #FAF9F6;
  --color-surface-container-lowest: #FFFFFF;
  --color-surface-container-low: #EAF3ED;
  --color-surface-container: #DCE5DE;
  --color-on-surface: #1F2937;
  --color-on-surface-variant: #3D4756;
  --color-outline: #57605C;
  --color-outline-variant: #BFC9C3;

  --color-status-scheduled-bg: #C2FDE4;
  --color-status-scheduled-text: #003829;
  --color-status-completed-bg: #D9E3F6;
  --color-status-completed-text: #27313F;
  --color-status-cancelled-bg: #FFDAD6;
  --color-status-cancelled-text: #690005;
  --color-error: #BA1A1A;
  --color-on-error: #FFFFFF;

  --font-display: "Crimson Pro", Georgia, serif;
  --font-body: "PT Sans", ui-sans-serif, system-ui, sans-serif;
  --font-mono: "Spline Sans Mono", ui-monospace, monospace;
}
```

---

## 3. Tipografi

Menggunakan kombinasi tiga keluarga huruf (Google Fonts):
- **Crimson Pro** (*serif* akademik elegan): judul besar (`display`), tajuk halaman, dan judul bagian (`headline`).
- **PT Sans** (*sans-serif* humanis jernih): teks isi (`body`), navigasi, tabel, form, dan label tombol (`title`, `label`).
- **Spline Sans Mono** (*monospace*): kode, angka tabular jadwal/tanggal teknis, dan metadata ID.

| Token | Font Family | Desktop Size / LH | Mobile Size / LH | Weight | Letter Spacing |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | Crimson Pro | `44px / 50px` | `30px / 36px` | `700` | `-0.5px` (desktop), `-0.25px` (mobile) |
| `display-md` | Crimson Pro | `36px / 42px` | `26px / 32px` | `600` | `-0.25px` (desktop), `0px` (mobile) |
| `headline-lg` | Crimson Pro | `28px / 34px` | `22px / 28px` | `600` | `0px` |
| `headline-md` | Crimson Pro | `24px / 30px` | `24px / 30px` | `600` | `0px` |
| `headline-sm` | Crimson Pro | `20px / 26px` | `20px / 26px` | `600` | `0px` |
| `title-lg` | PT Sans | `18px / 24px` | `18px / 24px` | `700` | `0px` |
| `title-md` | PT Sans | `16px / 22px` | `16px / 22px` | `700` | `0px` |
| `body-lg` | PT Sans | `16px / 26px` | `16px / 26px` | `400` | `0px` |
| `body-md` | PT Sans | `14px / 22px` | `14px / 22px` | `400` | `0px` |
| `label-lg` | PT Sans | `14px / 20px` | `14px / 20px` | `700` | `0.1px` |
| `label-md` | PT Sans | `12px / 16px` | `12px / 16px` | `700` | `0.25px` |
| `label-sm` | PT Sans | `12px / 14px` | `12px / 14px` | `700` | `0.25px` |
| `mono-sm` | Spline Sans Mono | `12px / 18px` | `12px / 18px` | `500` | `0px` |

---

## 4. Spasi, Grid, Elevasi, Bentuk & Gerak

### 4.1 Grid & Breakpoint
- **Desktop (`1366px`):** *Fixed-Max-Width Grid* 12 kolom dengan lebar konten maksimum `1200px` terpusat (`mx-auto px-6`).
- **Mobile (`360px` target pengujian; kanvas Stitch `390px`):** *Fluid Grid* 1 kolom dengan margin samping `16px` (`px-4`). Pastikan tidak ada elemen yang menyebabkan *horizontal overflow* di lebar `360px`.
- **Gambar & Rasio:** Semua `<img>` wajib memiliki atribut `alt` bermakna dan kelas `object-cover` (mis. `aspect-video` / `aspect-[4/3]`) agar rasio gambar tidak terdistorsi.

### 4.2 Skala Spasi (`spacing`)
| Token | Nilai | Penggunaan Umum |
| :--- | :--- | :--- |
| `gutter-xs` | `4px` | Jarak ikon–teks rapat, padding vertikal badge |
| `gutter-sm` | `8px` | Padding horizontal badge, jarak antar-label kecil |
| `gutter-md` | `16px` | Padding kartu mobile, margin halaman mobile, gap form |
| `gutter-lg` | `24px` | Gap antar-kartu grid, padding kartu desktop, `page-margin` |
| `gutter-xl` | `32px` | Jarak antar-subbagian besar |
| `section` | `56px` | Jarak vertikal antar-section utama di Beranda |

### 4.3 Elevasi & Kedalaman
- Mengandalkan **Tonal Layers** dan **Low-Contrast Outlines** (`border border-outline-variant`) alih-alih *drop shadow* berat.
- Lapisan permukaan: kanvas dasar `#FAF9F6` → kartu putih `#FFFFFF` → wadah aksen `#EAF3ED`.

### 4.4 Sudut Membulat (`radius`)
- `sm`: `4px`
- `DEFAULT`: `8px` (input, tombol, elemen form)
- `md`: `12px` (kartu konten, panel informasi)
- `lg`: `16px` (hero card, modal konfirmasi)
- `full`: `9999px` (badge status, badge kategori, pill filter)

### 4.5 Gerak & Mikro-interaksi (`motion`)
- **State change (hover/focus tombol & kartu):** `120ms`, `ease-out`.
- **Surface enter (drawer navigasi mobile / modal Alpine.js):** `220ms`, `cubic-bezier(0.2, 0, 0, 1)`.

---

## 5. Gaya Bahasa & Format Konten

- **Bahasa:** Bahasa Indonesia baku yang formal, hangat, dan mengayomi.
- **Judul & Navigasi:** *Title Case* (contoh: *Agenda Kajian*, *Program Studi*, *Fasilitas Kampus*).
- **Label Tombol Aksi:** Kata kerja yang jelas (contoh: *Lihat Agenda Kajian*, *Lihat Detail*, *Jelajahi Program Studi*, *Simpan Agenda*, *Kembali ke Daftar*).
- **Format Tanggal & Waktu:** Tanggal lengkap Indonesia (*28 Desember 2026*) dan waktu 24 jam (*09.00–11.30 WITA*).

---

## 6. Pustaka Komponen (HTML Sticker Sheets)

Referensi markup HTML kanonik dari Stitch telah diekspor ke folder [`components/`](components/):

| Komponen | Berkas | Varian |
| :--- | :--- | :--- |
| **Badge** | [`components/badge.html`](components/badge.html) | `Status & Category` (*Terjadwal*, *Selesai*, *Dibatalkan*, *Kajian*), `Numeric & Dot` |
| **Button** | [`components/button.html`](components/button.html) | `Primary & Secondary`, `Icon`, `With Icon` |
| **Card** | [`components/card.html`](components/card.html) | `Elevated (Outlined Surface)`, `Action Card (Agenda Kajian)`, `Interactive Card` |
| **Input Field** | [`components/input-field.html`](components/input-field.html) | `Text`, `With Icon & Search` |
| **Typography** | [`components/typography.html`](components/typography.html) | `Display`, `Body`, `Label` |

---

## 7. Aturan Layout untuk Semua Halaman

Berikut aturan tata letak setiap halaman untuk **Desktop (`1366px`)** dan **Mobile (`360px` / kanvas Stitch `390px`)**.

### 7.1 Beranda (`/`)
- **Desktop (`1366px`):**
  - Navbar horizontal tunggal *sticky*: logo & nama Universitas Muslim Nusantara di kiri, menu (*Beranda, Agenda Kajian, Berita, Pengumuman, Program Studi, Fasilitas*) di tengah, tombol **Login Admin** di kanan.
  - **Hero Section:** judul utama `Crimson Pro` (`display-lg`), tagline *"Unggul dalam Ilmu, Kokoh dalam Nilai Keagamaan"*, 2 tombol aksi (*Lihat Agenda Kajian* primer `#0F4C3A` & *Jelajahi Program Studi* sekunder/outline), visual latar kampus/masjid akademik yang tenang dengan aksen geometris halus.
  - **Sambutan Pimpinan:** tata letak 2 kolom (foto `Mohammad Habibie` rasio proporsional + nama, jabatan, ringkasan sambutan).
  - **Visi & Misi:** jarak vertikal lega (`section: 56px`), kartu Visi menonjol di atas/samping daftar poin Misi keagamaan & akademik dengan latar tonal `#EAF3ED` / `#FFFFFF`.
  - **Highlight Agenda Kajian Terdekat (`religious_events`):** grid **3 kolom** menampilkan agenda berstatus *Terjadwal* terdekat (maks. 3–4 item). Setiap kartu berisi poster (`object-cover`), badge tanggal & jam, badge kategori (`Kajian`/`Seminar`/`Peringatan`/`Kegiatan`) & status (*Terjadwal*), judul, penceramah dengan ikon kecil, lokasi, dan tombol *Lihat Detail* sejajar di bawah (`flex flex-col` + `mt-auto`).
  - **Berita Terbaru & Pengumuman Aktif:** grid **2 kolom seimbang** dengan tanggal terbit, ringkasan singkat, dan tautan *Lihat semua*.
  - **Ringkasan Program Studi & Fasilitas Kampus:** grid kartu ringkas menuju detail masing-masing modul.
  - **Footer Kampus:** ruang lega, latar gelap zamrud atau tonal tegas, berisi info singkat UMN, alamat *Banjarmasin, Kalimantan Selatan*, kontak resmi (`info@umn-banjarmasin.example`, `(0511) 000-0000`, `@umn.banjarmasin`), tautan cepat, dan hak cipta.
- **Mobile (`360px`):**
  - Navbar ringkas dengan tombol menu **hamburger** yang membuka laci navigasi vertikal (Alpine.js, transisi `220ms`).
  - Hero bertumpuk 1 kolom dengan tombol aksi lebar penuh (*full-width*) atau rata rapi.
  - Semua grid (Sambutan, Visi & Misi, Agenda Kajian, Berita & Pengumuman, Prodi & Fasilitas) berubah menjadi **1 kolom vertikal** dengan margin samping `16px`.

### 7.2 Daftar Agenda Kajian & Jadwal Kegiatan (`/kajian`) — *Modul Khusus*
- **Desktop (`1366px`):**
  - Header halaman dengan judul `Crimson Pro` dan deskripsi singkat.
  - Bilah kontrol horizontal: kolom pencarian (judul / penceramah), dropdown/filter **Kategori** (*Semua, Kajian, Seminar, Peringatan, Kegiatan*), dropdown/filter **Status** (*Semua, Terjadwal, Selesai, Dibatalkan*), dan tombol reset/terapkan.
  - Grid **3 kolom** kartu agenda (paginasi, mis. 9 item per halaman) dengan urutan bawaan `terjadwal` terdekat di posisi teratas.
  - Komponen **paginasi** terpusat di bagian bawah.
- **Mobile (`360px`):**
  - Kolom pencarian dan filter kategori/status **bertumpuk vertikal** penuh (`w-full`) tanpa pemotongan horizontal.
  - Grid **1 kolom** kartu agenda dengan badge tanggal & jam di bagian atas, ikon kecil di samping nama penceramah, dan tombol *Lihat Detail* sejajar rapi di bagian bawah.

### 7.3 Detail Agenda Kajian (`/kajian/{slug}`)
- **Desktop (`1366px`):**
  - Breadcrumb navigasi kembali ke daftar `/kajian`.
  - Poster besar berasio proporsional (`object-cover`, `rounded-md`).
  - Judul kajian (`display-md`), badge kategori & badge status kontras tinggi (Revisi 2).
  - Panel informasi ringkas (grid 2–4 kolom atau sidebar): **Penceramah**, **Tanggal** (format Indonesia), **Waktu** (`mulai–selesai WITA`), dan **Lokasi**.
  - Area deskripsi lengkap nyaman dibaca (`max-w-prose` / `body-lg`) + tombol kembali ke daftar agenda.
- **Mobile (`360px`):**
  - Tata letak 1 kolom: breadcrumb ringkas → poster proporsional → badge & judul → panel info ringkas bertumpuk → deskripsi lengkap → tombol kembali lebar penuh.

### 7.4 Berita (`/berita`), Pengumuman (`/pengumuman`), Program Studi (`/program-studi`), Fasilitas (`/fasilitas`)
- **Desktop (`1366px`):**
  - Konsisten dengan gaya visual `/kajian`: header halaman, indikator tab/navigasi aktif berwarna hijau zamrud (`#0F4C3A`) dengan aksen emas (`#C5A059`) *(Revisi 2)*.
  - Grid kartu bersih (`3 kolom` atau `2 kolom` sesuai konten), thumbnail `object-cover`, metadata jelas (tanggal terbit untuk Berita; rentang tanggal & status aktif untuk Pengumuman; fakultas/jenjang/akreditasi untuk Program Studi; foto & ringkasan untuk Fasilitas).
  - Paginasi di bagian bawah; halaman detail (`/{modul}/{slug}`) menggunakan layout baca artikel yang nyaman dan tombol kembali.
- **Mobile (`360px`):**
  - Tab/filter dapat digulir rapi atau bertumpuk tanpa *overflow* halaman (`body` tetap pas `360px`), daftar kartu **1 kolom vertikal**, detail 1 kolom bersih.

### 7.5 Login Admin (`/login`)
- **Desktop (`1366px`) & Mobile (`360px`):**
  - Latar lembut `#FAF9F6` / `#EAF3ED` dengan aksen geometris halus.
  - Kartu login terpusat (`max-w-md`, `bg-surface-container-lowest`, `border-outline-variant`, `rounded-lg`) berisi logo & nama UMN, input `Email`, input `Password`, ruang pesan error validasi server (latar lembut merah / teks `#BA1A1A`), tombol **Masuk** primer `#0F4C3A` lebar penuh, dan tautan kembali ke portal publik.

### 7.6 Dashboard Admin (`/admin`)
- **Desktop (`1366px`):**
  - **Sidebar navigasi kiri** tetap (*fixed/sticky*, warna hijau zamrud `#0F4C3A` atau permukaan kontras tinggi dengan penanda aktif emas `#C5A059`): *Dashboard, Agenda Kajian, Berita, Pengumuman, Program Studi*, *Fasilitas*, *Manajemen Pengguna* (khusus `admin` — disembunyikan atau ditolak `403` untuk `editor`), dan *Logout*.
  - **Header atas:** judul halaman, **badge peran pengguna aktif** (`Admin` / `Editor` — *Revisi 2*), nama pengguna, serta tautan **"Lihat Portal Publik"**.
  - **5–6 Kartu Statistik Ringkas:** jumlah Agenda Kajian, Berita, Pengumuman, Program Studi, Fasilitas (serta Pengguna khusus `admin`).
  - **Tabel Ringkas Jadwal Kajian Terdekat** dilengkapi badge status Revisi 2 dan aksi cepat edit/detail.
- **Mobile (`360px`):**
  - Sidebar berubah menjadi **menu drawer** yang dibuka melalui tombol **hamburger** di header atas (Alpine.js).
  - Badge peran tetap terlihat di header atas.
  - Kartu statistik tersusun grid 1–2 kolom rapi; tabel dibungkus `overflow-x-auto` agar halaman tidak meluap secara horizontal.

### 7.7 Kelola & Form Agenda Kajian Admin (`/admin/kajian`)
- **Desktop (`1366px`):**
  - Header aksi dengan judul modul dan tombol **"+ Tambah Agenda Kajian"** (`#0F4C3A`).
  - Bilah pencarian dan filter sederhana (kategori/status).
  - Tabel responsif dengan kolom: *Judul*, *Kategori*, *Penceramah*, *Tanggal*, *Status* (badge Revisi 2), dan *Aksi* (*Edit*, *Hapus* dengan modal konfirmasi Alpine.js) + paginasi di bawah.
  - **Form Tambah/Edit:** grid 2 kolom rapi berisi *Judul*, *Penceramah*, *Kategori*, *Tanggal*, *Jam Mulai*, *Jam Selesai*, *Lokasi*, *Status*, *Deskripsi*, area unggah poster (`jpg/jpeg/png/webp`, maks. 2 MB) dengan **pratinjau gambar**, tombol *Simpan* (primer) dan *Batal* (sekunder).
- **Mobile (`360px`):**
  - Header + tombol *+ Tambah* bertumpuk rapi; filter disusun vertikal.
  - Tabel memiliki pembungkus `overflow-x-auto` (atau tampilan kartu ringkas per baris) tanpa menyebabkan overflow layar.
  - Form menjadi **1 kolom vertikal** dengan tombol *Simpan* dan *Batal* mudah ditekan.

---

## 8. Inventaris Layar Google Stitch (`14 Layar`)

Referensi lengkap dalam format JSON tersedia di [`screens.json`](screens.json) dan metadata proyek di [`project.json`](project.json).

| Halaman / Rute | Layar Desktop (`1366px`) | ID Node Desktop | Layar Mobile (`390px`) | ID Node Mobile | Status HTML |
| :--- | :--- | :--- | :--- | :--- | :---: |
| Beranda (`/`) | [`beranda-desktop.html`](screens/beranda-desktop.html) | `node_1129746028422076550` | [`beranda-mobile.html`](screens/beranda-mobile.html) | `node_10419546017498743865` | Terunduh |
| Daftar Agenda (`/kajian`) | [`daftar-agenda-kajian-desktop.html`](screens/daftar-agenda-kajian-desktop.html) | `node_15806294069122143139` | [`daftar-agenda-kajian-mobile.html`](screens/daftar-agenda-kajian-mobile.html) | `node_10164345331528370154` | Terunduh |
| Detail Agenda (`/kajian/{slug}`) | [`detail-agenda-kajian-desktop.html`](screens/detail-agenda-kajian-desktop.html) | `node_5728689680470324649` | [`detail-agenda-kajian-mobile.html`](screens/detail-agenda-kajian-mobile.html) | `node_14351857575711588992` | Terunduh |
| Berita, Pengumuman, Prodi & Fasilitas | [`berita-pengumuman-prodi-fasilitas-desktop.html`](screens/berita-pengumuman-prodi-fasilitas-desktop.html) | `node_1704743969953277555` | [`berita-pengumuman-prodi-fasilitas-mobile.html`](screens/berita-pengumuman-prodi-fasilitas-mobile.html) | `node_4312744386574208351` | Terunduh |
| Login Admin (`/login`) | [`login-admin-desktop.html`](screens/login-admin-desktop.html) | `node_15670729628679734238` | [`login-admin-mobile.html`](screens/login-admin-mobile.html) | `node_7076383624501851024` | Terunduh |
| Dashboard Admin (`/admin`) | [`dashboard-admin-desktop.html`](screens/dashboard-admin-desktop.html) | `node_7261723307300217690` | [`dashboard-admin-mobile.html`](screens/dashboard-admin-mobile.html) | `node_12495772672564627746` | Terunduh |
| Kelola & Form Agenda (`/admin/kajian`) | [`kelola-agenda-kajian-desktop.html`](screens/kelola-agenda-kajian-desktop.html) | `node_6396893629273295163` | [`kelola-agenda-kajian-mobile.html`](screens/kelola-agenda-kajian-mobile.html) | `node_14618843992080306013` | Terunduh |

---

## 9. Daftar Berkas di Folder `design/`

- [`DESIGN.md`](DESIGN.md) — Dokumen ringkasan sistem desain, warna, tipografi, komponen, dan aturan layout semua halaman (berkas ini).
- [`stitch-designMd.md`](stitch-designMd.md) — Salinan *verbatim* `designMd` langsung dari Google Stitch.
- [`design-system.json`](design-system.json) — Respons mentah *design system* dari Stitch MCP (`list_design_systems`).
- [`manifest.json`](manifest.json) — Manifest lengkap *design system* (identitas, token, dan HTML komponen).
- [`tokens.json`](tokens.json) — Ekstraksi terstruktur token warna, tipografi, radius, spasi, dan permukaan.
- [`project.json`](project.json) — Metadata proyek dan tata letak kanvas `screenInstances` dari Stitch (`get_project`).
- [`screens.json`](screens.json) — Daftar 14 layar lengkap dengan `htmlFile` *resource name* dan path target lokal.
- [`components/`](components/) — 5 berkas HTML *sticker sheet* komponen (`badge.html`, `button.html`, `card.html`, `input-field.html`, `typography.html`).
- [`screens/`](screens/) — 14 berkas HTML mentah layar desktop & mobile (termasuk gambar *base64* bawaan Stitch) dan [`screens/README.md`](screens/README.md).

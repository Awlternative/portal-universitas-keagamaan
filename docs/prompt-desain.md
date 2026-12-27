# Prompt Desain Google Stitch — Portal Universitas Muslim Nusantara

Simpan berkas ini di **`docs/prompt-desain.md`**. Salin prompt utama di bawah ke Google Stitch untuk menghasilkan rancangan antarmuka awal, lalu lakukan **minimal 2 kali revisi** dan catat perubahannya di bagian bawah berkas ini.

---

## Prompt Utama

```text
Desain sistem antarmuka portal web resmi perguruan tinggi berbasis keagamaan bernama "Universitas Muslim Nusantara" (UMN) dengan bahasa Indonesia yang formal, hangat, dan modern.

Arah visual dan palet warna:
- Warna utama: hijau zamrud tua (#0F4C3A)
- Warna aksen: emas lembut (#C5A059)
- Latar utama: putih gading bersih (#FAF9F6) dan putih (#FFFFFF)
- Warna teks: abu-abu gelap (#1F2937) dengan kontras tinggi (WCAG AA)
- Nuansa desain: bersih, berwibawa, akademik, sentuhan geometris halus khas arsitektur keagamaan yang tidak berlebihan (tidak ramai).
- Tipografi: kombinasi serif elegan untuk judul besar/heading dan sans-serif bersih untuk isi, menu, tabel, dan label tombol.
- Target ukuran: responsif rapi untuk desktop (1366 px) dan mobile (360 px).

Halaman yang perlu dirancang:

1. Beranda (/)
   - Navbar atas: logo & nama Universitas Muslim Nusantara, menu (Beranda, Agenda Kajian, Berita, Pengumuman, Program Studi, Fasilitas), tombol Login Admin.
   - Hero section: judul utama kampus, tagline "Unggul dalam Ilmu, Kokoh dalam Nilai Keagamaan", dua tombol aksi ("Lihat Agenda Kajian" dan "Jelajahi Program Studi"), visual latar kampus/masjid akademik yang tenang.
   - Sambutan Pimpinan: foto pimpinan, nama Mohammad Habibie, jabatan, dan ringkasan sambutan.
   - Visi & Misi: kartu visi dan poin-poin misi keagamaan & akademik.
   - Highlight Agenda Kajian Terdekat (modul khusus): 3 kartu jadwal kajian berstatus "Terjadwal" berisi poster, badge kategori (Kajian/Seminar/Peringatan/Kegiatan), tanggal & jam, nama penceramah, lokasi, dan tombol detail.
   - Berita Terbaru & Pengumuman Aktif: tata letak seimbang dengan ringkasan tanggal dan tautan "Lihat semua".
   - Ringkasan Program Studi & Fasilitas Kampus.
   - Footer kampus: info singkat, alamat Banjarmasin, Kalimantan Selatan, kontak resmi, tautan cepat, dan hak cipta.

2. Daftar Agenda Kajian & Jadwal Kegiatan (/kajian) — Modul Khusus
   - Header halaman dengan judul dan deskripsi singkat.
   - Bilah pencarian (judul / penceramah) dan filter interaktif: Kategori (Semua, Kajian, Seminar, Peringatan, Kegiatan) dan Status (Semua, Terjadwal, Selesai, Dibatalkan).
   - Grid kartu agenda (3 kolom di desktop 1366 px, 1 kolom di mobile 360 px) dilengkapi badge status warna berbeda, tanggal, jam, lokasi, dan tombol detail.
   - Komponen paginasi di bagian bawah.

3. Detail Agenda Kajian (/kajian/{slug})
   - Breadcrumb navigasi kembali ke daftar.
   - Poster besar berasio proporsional, judul kajian, badge kategori & status.
   - Panel informasi ringkas: Penceramah, Tanggal, Waktu (mulai–selesai), dan Lokasi.
   - Area deskripsi lengkap kegiatan.

4. Halaman Berita (/berita), Pengumuman (/pengumuman), Program Studi (/program-studi), dan Fasilitas (/fasilitas)
   - Gaya konsisten dengan halaman Agenda Kajian: kartu bersih, badge/metadata jelas, paginasi di bagian bawah, dan tata letak detail yang nyaman dibaca.

5. Halaman Login Admin (/login)
   - Kartu login terpusat di latar lembut dengan logo kampus, input email, input password, tombol Masuk, dan ruang pesan error validasi.

6. Dashboard Admin (/admin)
   - Sidebar navigasi kiri (collapsible menjadi menu drawer di mobile 360 px): Dashboard, Agenda Kajian, Berita, Pengumuman, Program Studi, Fasilitas, Manajemen Pengguna (khusus Admin), dan Logout.
   - 5 kartu ringkasan statistik jumlah konten + tabel ringkas jadwal kajian terdekat.

7. Halaman Kelola & Form Tambah/Edit Agenda Kajian (/admin/kajian)
   - Tombol "+ Tambah Agenda Kajian", kolom pencarian/filter sederhana, tabel responsif (judul, kategori, penceramah, tanggal, status, aksi Edit/Hapus), dan paginasi.
   - Form tambah/edit lengkap: judul, penceramah, kategori, tanggal, jam mulai, jam selesai, lokasi, status, deskripsi, area unggah poster dengan pratinjau, tombol Simpan dan Batal.
```

---

## Prompt Pendukung untuk Revisi di Stitch (Minimal 2 Kali)

### Contoh Prompt Revisi 1 (Fokus Mobile 360 px & Kartu Kajian)
```text
Revisi desain halaman Daftar Agenda Kajian dan Beranda agar lebih optimal di lebar mobile 360 px:
- Susun bilah pencarian dan dropdown filter kategori/status menjadi bertumpuk rapi tanpa terpotong horizontal.
- Perjelas hierarki informasi pada kartu agenda kajian: tanggal dan jam diberi badge tersendiri di bagian atas, nama penceramah dilengkapi ikon kecil, dan tombol "Lihat Detail" sejajar di bagian bawah kartu.
- Pastikan navbar di mobile memiliki tombol menu hamburger yang jelas.
```

### Contoh Prompt Revisi 2 (Kontras, Tipografi & Konsistensi Footer/Admin)
```text
Revisi konsistensi visual di seluruh halaman:
- Tingkatkan kontras badge status (Terjadwal: hijau lembut teks gelap, Selesai: abu-abu netral, Dibatalkan: merah lembut teks gelap).
- Rapikan jarak antar-bagian pada Visi & Misi serta Footer agar lebih lega dan mudah dipindai.
- Pada Dashboard Admin, tambahkan indikator label peran pengguna yang sedang login (misalnya badge "Admin" atau "Editor") di bagian header atas.
```

---

## Catatan Daftar Revisi (Bukti Langkah 4)

Isi bagian ini setelah kamu benar-benar menjalankan revisi di Google Stitch:

- **Revisi 1** *(28/12/2026)* — Halaman Detail Agenda Kajian, Dashboard Admin, dan Kelola Agenda Kajian: menambahkan versi mobile 360 px lengkap dengan menu hamburger untuk laci sidebar admin dan penataan tabel/kartu agar tidak terpotong horizontal.
- **Revisi 2** *(28/12/2026)* — Dashboard Admin, Kelola Agenda Kajian, serta layar Berita/Pengumuman/Prodi/Fasilitas: mempertegas badge peran ("Admin"/"Editor") dan tautan "Lihat Portal Publik" di header admin, meningkatkan kontras badge status (Terjadwal, Selesai, Dibatalkan), serta memperjelas indikator tab aktif dengan warna hijau zamrud (#0F4C3A) dan emas (#C5A059).
- *(Opsional)* **Revisi 3** *(Tanggal: `[DD/MM/2026]`)*: `[Catatan]`

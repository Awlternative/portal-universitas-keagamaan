---
name: "Universitas Muslim Nusantara — Portal Akademik"
description: "Sistem desain formal, hangat, dan modern untuk portal resmi Universitas Muslim Nusantara (UMN) dengan palet hijau zamrud tua, emas lembut, dan putih gading."
---

## Overview

Portal resmi Universitas Muslim Nusantara (UMN) dirancang untuk memancarkan wibawa akademik, kehangatan nilai keagamaan, serta keteraturan informasi modern bagi civitas akademika dan masyarakat umum. Gaya visual memadukan **Minimalisme Editorial** dengan **Keteraturan Akademik Modern**: ruang napas yang lega, hierarki tipografi serif-sans yang jelas, serta aksen geometris halus khas arsitektur Islam yang tidak berlebihan.

## Colors

Palet warna berpusat pada **Hijau Zamrud Tua** (`#0F4C3A`) sebagai warna utama institusi, dipadukan dengan **Emas Lembut** (`#C5A059`) sebagai aksen kehormatan, di atas kanvas **Putih Gading Bersih** (`#FAF9F6`) dan **Putih** (`#FFFFFF`) dengan teks **Abu-Abu Gelap** (`#1F2937`) berstandar kontras tinggi (WCAG AA).

- **Hijau Zamrud (`#0F4C3A`):** Warna identitas utama kampus untuk navbar aksen, tombol aksi utama, dan penanda struktural.
- **Emas Lembut (`#C5A059`):** Aksen selektif untuk garis pemisah halus, lencana kategori istimewa, dan sorotan arsitektural.
- **Putih Gading (`#FAF9F6`) & Putih (`#FFFFFF`):** Kanvas utama yang tenang dan bersih untuk kenyamanan membaca jangka panjang.
- **Status Badge Kontras Tinggi:**
  - *Terjadwal*: latar hijau lembut (`#C2FDE4`) dengan teks hijau gelap (`#003829`).
  - *Selesai*: latar abu-abu netral (`#D9E3F6`) dengan teks gelap (`#27313F`).
  - *Dibatalkan*: latar merah lembut (`#FFDAD6`) dengan teks merah gelap (`#690005`).

```yaml
colors:
  hijau-zamrud: "#0F4C3A"
  emas-lembut: "#C5A059"
  putih-gading: "#FAF9F6"
  abu-gelap: "#1F2937"
  accent: "#C5A059"
  on-accent: "#261900"
  primary: "#0F4C3A"
  on-primary: "#FFFFFF"
  primary-container: "#C2FDE4"
  on-primary-container: "#002117"
  secondary: "#775A19"
  on-secondary: "#FFFFFF"
  secondary-container: "#FFEFD7"
  on-secondary-container: "#412D00"
  surface: "#FAF9F6"
  surface-container-lowest: "#FFFFFF"
  surface-container-low: "#EAF3ED"
  surface-container: "#DCE5DE"
  on-surface: "#1F2937"
  on-surface-variant: "#3D4756"
  outline: "#57605C"
  outline-variant: "#BFC9C3"
  status-scheduled-bg: "#C2FDE4"
  status-scheduled-text: "#003829"
  status-completed-bg: "#D9E3F6"
  status-completed-text: "#27313F"
  status-cancelled-bg: "#FFDAD6"
  status-cancelled-text: "#690005"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
```

## Typography

Kombinasi **Crimson Pro** (serif elegan bernuansa akademik) untuk judul besar dan tajuk bagian, dipadukan dengan **PT Sans** (sans-serif humanis yang jernih) untuk teks isi, navigasi, tabel, dan label tombol. **Spline Sans Mono** digunakan untuk kode, angka tabular jadwal, dan metadata teknis.

```yaml
typography:
  display-lg:
    fontFamily: "Crimson Pro"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 50px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Crimson Pro"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  display-md:
    fontFamily: "Crimson Pro"
    fontSize: 36px
    fontWeight: 600
    lineHeight: 42px
    letterSpacing: -0.25px
  display-md-mobile:
    fontFamily: "Crimson Pro"
    fontSize: 26px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: 0px
  headline-lg:
    fontFamily: "Crimson Pro"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: 0px
  headline-lg-mobile:
    fontFamily: "Crimson Pro"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  headline-md:
    fontFamily: "Crimson Pro"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 30px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Crimson Pro"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-lg:
    fontFamily: "PT Sans"
    fontSize: 18px
    fontWeight: 700
    lineHeight: 24px
    letterSpacing: 0px
  title-md:
    fontFamily: "PT Sans"
    fontSize: 16px
    fontWeight: 700
    lineHeight: 22px
    letterSpacing: 0px
  body-lg:
    fontFamily: "PT Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "PT Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "PT Sans"
    fontSize: 14px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "PT Sans"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 16px
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "PT Sans"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 14px
    letterSpacing: 0.25px
  mono-sm:
    fontFamily: "Spline Sans Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** 12 kolom di desktop (`1366px`, konten maksimum `1200px` terpusat) dan **Fluid Grid** 1 kolom di mobile (`360px` dengan margin `16px`). Skala spasi berbasis kelipatan `4px` dan `8px` menjaga ritme vertikal yang lega antar-bagian (Visi & Misi, Agenda Kajian, Berita, dan Footer).

- **Desktop (`1366px`):** Grid 3 kolom untuk kartu agenda kajian, 2 kolom seimbang untuk Berita Terbaru & Pengumuman Aktif, serta navbar horizontal tunggal.
- **Mobile (`360px`):** Bilah pencarian dan filter kategori/status disusun bertumpuk rapi secara vertikal tanpa pemotongan horizontal; navbar menggunakan tombol menu hamburger yang jelas.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 56px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual mengandalkan **Tonal Layers** dan **Low-Contrast Outlines** (`outline-variant`) alih-alih bayangan berat. Permukaan dasar `#FAF9F6` membedakan dirinya dari kartu konten `#FFFFFF` dan wadah aksen `#EAF3ED` secara tenang dan berwibawa.

## Shapes

Sudut membulat yang terkendali (`8px`–`12px`) memberikan kesan modern namun tetap formal dan terstruktur. Lencana kategori dan status menggunakan kapsul penuh (`9999px`) agar mudah dipindai sekilas.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Gerakan bersifat halus, cepat, dan tidak mengganggu kekhusyukan membaca. Perubahan status tombol dan hover kartu berlangsung instan dalam `120ms`, sedangkan laci navigasi mobile meluncur dengan perlambatan lembut `220ms`.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

Bahasa Indonesia baku yang formal, hangat, dan mengayomi.
- **Judul & Navigasi:** Title Case (contoh: *Agenda Kajian*, *Program Studi*).
- **Tombol Aksi:** Kata kerja yang jelas (contoh: *Lihat Agenda Kajian*, *Lihat Detail*, *Jelajahi Program Studi*).
- **Format Tanggal & Waktu:** Tanggal lengkap Indonesia (*28 Desember 2026*) dan waktu 24 jam (*09.00–11.30 WITA*).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`

---
name: "Bimbi — Smart Interaktif Chatbot Edukasi Anak"
description: "Aplikasi web edukasi anak dan tutor percakapan Bimbi untuk siswa usia 10-15 tahun, dengan gaya buku catatan sekolah modern bernuansa putih-biru yang tenang dan nyaman dibaca."
---

# DESIGN.md — Bimbi (Smart Interaktif Chatbot Edukasi Anak)

> Reading this as: Aplikasi web edukasi anak dan tutor percakapan **Bimbi** untuk siswa usia 10-15 tahun, dengan gaya buku catatan sekolah modern bernuansa putih-biru yang tenang dan nyaman dibaca, dial `ENERGY 2 / RHYTHM 2 / MOTION 1`.

Dial: ENERGY 2 / RHYTHM 2 / MOTION 1

---

## 1. Identitas & Karakter Brand
- **Nama Aplikasi**: Bimbi
- **Target Pengguna**: Siswa SD atas dan SMP (usia 10-15 tahun) serta Administrator pengelola materi & prompt.
- **Logo & Maskot**: Kelinci putih di dalam balon chat biru solid (`logoBIMBI.jpg`). Menggantikan seluruh emoji robot generik pada header, sidebar, favicon, dan avatar pesan bot.
- **Kepribadian Visual**: Tenang, rapi, mudah dibaca seperti buku catatan belajar modern, ramah anak usia 10-15 tahun tanpa terkesan seperti mainan balita atau template SaaS gelap/neon.

---

## 2. Palet Warna (WCAG AA Terverifikasi)
Seluruh warna diturunkan langsung dari `logoBIMBI.jpg` (putih dan biru) dengan satu aksen hangat yang terkontrol (`R-01`, `R-29`).

| Token | Hex | Fungsi | Kontras & Alasan |
|---|---|---|---|
| `bg-canvas` | `#F8FAFC` | Latar halaman utama | Mengurangi silau putih murni saat membaca materi lama |
| `bg-surface` | `#FFFFFF` | Card, modal, bubble bot, form | Memisahkan area konten aktif dari canvas secara bersih |
| `border-default` | `#E2E8F0` | Garis tepi card & divider | Menggantikan drop-shadow berlebih agar layout tetap ringan |
| `border-strong` | `#CBD5E1` | Garis input & bubble bot | Memenuhi rasio batas non-teks agar kontrol mudah terlihat |
| `primary` | `#1D4ED8` | CTA utama, bubble user, tombol kirim | Biru utama nyaman di mata; teks putih kontras `6.70:1` (PASS AA) |
| `primary-hover` | `#1E40AF` | State hover tombol utama | Memberi umpan balik klik yang jelas tanpa glow |
| `primary-brand` | `#2563EB` | Aksen warna logo Bimbi | Selaras dengan biru balon logo (`5.17:1` dengan putih, PASS AA) |
| `primary-soft` | `#EFF6FF` | Highlight menu aktif, container kuis | Latar biru lembut; teks `#1E3A8A` kontras `9.52:1` (PASS AA) |
| `text-primary` | `#0F172A` | Heading, isi materi, label utama | Kontras `17.06:1` di `#F8FAFC` dan `17.85:1` di `#FFFFFF` |
| `text-secondary` | `#475569` | Subjudul, metadata, placeholder jelas | Kontras `7.24:1` di `#F8FAFC` (PASS AA) |
| `accent-warm` | `#B45309` | Aksen tunggal untuk Kuis & Favorit | Teks putih `5.02:1` (PASS AA); dipakai terbatas di momen belajar kunci |
| `accent-warm-soft` | `#FEF3C7` | Badge topik/status kuis & favorit | Teks `#92400E` kontras `6.37:1` (PASS AA) |
| `admin-rail` | `#0F172A` | Sidebar navigasi khusus Admin | Membedakan ruang kerja pengelola dari ruang belajar siswa |

**Larangan Warna**:
- Tidak memakai gradasi biru-ungu, biru-cyan, atau oranye-terracotta neon (`R-01`).
- Tidak memakai glowing orbs, backdrop-blur berlapis, atau badge pulse dekoratif (`R-10`, `R-13`).

```yaml
colors:
  bg-canvas: "#F8FAFC"
  bg-surface: "#FFFFFF"
  border-default: "#E2E8F0"
  border-strong: "#CBD5E1"
  primary: "#1D4ED8"
  on-primary: "#FFFFFF"
  primary-hover: "#1E40AF"
  on-primary-hover: "#FFFFFF"
  primary-brand: "#2563EB"
  on-primary-brand: "#FFFFFF"
  primary-soft: "#EFF6FF"
  on-primary-soft: "#1E3A8A"
  text-primary: "#0F172A"
  text-secondary: "#475569"
  accent-warm: "#B45309"
  on-accent-warm: "#FFFFFF"
  accent-warm-soft: "#FEF3C7"
  on-accent-warm-soft: "#92400E"
  admin-rail: "#0F172A"
  on-admin-rail: "#F8FAFC"
  surface: "#FFFFFF"
  on-surface: "#0F172A"
  background: "#F8FAFC"
  on-background: "#0F172A"
  outline: "#CBD5E1"
  outline-variant: "#E2E8F0"
```

---

## 3. Tipografi, Radius, Elevasi & Gerak
- **Font Heading (`R-06`)**: `Plus Jakarta Sans` (700/800) karena geometris, ramah, dan tegas untuk judul materi serta navigasi.
- **Font Body (`R-06`)**: `Source Sans 3` (400/500/600) karena keterbacaan tinggi untuk penjelasan pelajaran berbahasa Indonesia di layar desktop maupun ponsel.
- **Ukuran Teks Responsif**: Menggunakan skala adaptif (`clamp()` atau step per breakpoint) agar judul tidak meluber di layar sempit dan nyaman di-zoom hingga 200%.
- **Border Radius (`R-11`)**:
  - Card & panel: `12px`
  - Tombol utama & badge status: `10px`
  - Input teks & select: `8px`
  - Avatar logo & ikon kotak: `12px`
  - Tidak membuat seluruh elemen berbentuk kapsul/pill.
- **Shadow (`R-12`)**: Permukaan utama flat dengan `1px solid #E2E8F0`. Shadow hanya dipakai pada elemen melayang nyata (drawer mobile, dropdown aksi sesi, modal konfirmasi).
- **Ikon (`R-04`)**: Hanya ikon fungsional yang sesuai konteks materi dan navigasi (tanpa emoji dekoratif di heading, tombol, atau card).
- **Motion (`R-19`)**: `MOTION 1` (transisi hover/focus singkat 150ms dan buka/tutup drawer; tanpa animasi melayang, memantul, atau loop terus-menerus; patuh `prefers-reduced-motion`).

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 44px
    fontWeight: 800
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 30px
    fontWeight: 800
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 32px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 700
    lineHeight: 26px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 700
    lineHeight: 24px
  body-lg:
    fontFamily: "Source Sans 3"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 28px
  body-md:
    fontFamily: "Source Sans 3"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
  body-sm:
    fontFamily: "Source Sans 3"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
  label-lg:
    fontFamily: "Source Sans 3"
    fontSize: 15px
    fontWeight: 600
    lineHeight: 20px
  label-md:
    fontFamily: "Source Sans 3"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
  label-sm:
    fontFamily: "Source Sans 3"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px

rounded:
  sm: 4px
  input: 8px
  DEFAULT: 10px
  button: 10px
  card: 12px
  md: 12px
  lg: 16px
  full: 9999px

motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  drawer-toggle:
    duration: 200ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

---

## 4. Aturan Responsif Lintas Platform (`R-03`, `layoutmobile`)
Desain memiliki 3 state layout yang diuji berurutan:
1. **Mobile (`< 640px`)**:
   - Layout 1 kolom penuh, zero horizontal overflow.
   - Sidebar berubah menjadi slide-over drawer dengan tombol pemicu berlabel **"Menu"** (bisa ditutup dengan `Escape`).
   - Ruang chat memakai `100dvh` agar composer di bawah tetap terlihat dan tidak tertutup keyboard ponsel.
   - Seluruh tombol, radio pilihan kuis, link nav, dan chip contoh prompt memiliki ukuran sentuh minimal `44 x 44 px` dengan jarak antar target.
2. **Tablet / Laptop Kecil (`640px - 1024px`)**:
   - Grid 2 kolom untuk kartu topik, metrik dashboard, dan form profil.
   - Sidebar dapat diciutkan (collapsible dengan `aria-expanded`).
3. **Desktop (`> 1024px`)**:
   - Sidebar permanen (dapat diciutkan) + area konten terstruktur (max-width `768px` khusus feed bacaan chat agar panjang baris tetap nyaman).

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

---

## 5. Spesifikasi Halaman: Role Student (`anak`)

### 5.1 Landing Page (`/`)
- **Header Sticky**: Kiri berisi logo `logoBIMBI.jpg` + wordmark `Bimbi`; kanan berisi tombol nyata `Masuk` (`/login`) dan `Daftar Akun` (`/register`), atau tombol menuju Dashboard bila sudah login.
- **Hero Split Asimetris**:
  - Kiri: H1 *"Belajar Pelajaran Sekolah Lebih Paham Bersama Bimbi"* (tanpa pill eyebrow di atas H1), subjudul ringkas tentang 4 mata pelajaran + kuis interaktif di dalam chat, CTA utama `Mulai Belajar Sekarang`, dan link sekunder `Lihat Pilihan Topik` (`#topics`).
  - Kanan: Cuplikan nyata bubble percakapan Bimbi menjelaskan pecahan beserta kartu kuis 3 soal interaktif (bukan terminal palsu atau skeleton).
- **Eksplorasi 4 Topik (`#topics`)**: Grid 2x2 desktop, 2 kolom tablet, 1 kolom mobile untuk `Matematika`, `Sains / IPA`, `Bahasa Indonesia`, dan `Pengetahuan Umum`, masing-masing menampilkan deskripsi singkat dan 2 contoh pertanyaan klik-langsung ke `/chat`.
- **Footer Ringkas**: Hanya tautan nyata (`Masuk`, `Daftar Akun`, `Tutor Chat`) dan keterangan singkat aplikasi. Tanpa statistik palsu, testimoni fiktif, atau bar logo sponsor.

### 5.2 Autentikasi (`/login`, `/register`)
- Card putih bersih (`max-width: 440px`) di atas canvas `#F8FAFC` dengan logo Bimbi.
- Setiap field memakai `<label for>` yang selalu terlihat (Nama Lengkap, Email, Kata Sandi, Konfirmasi Kata Sandi), pesan validasi jelas berbentuk teks + ikon, serta link pindah antara halaman Masuk dan Daftar.

### 5.3 App Shell Student (Semua Halaman User Login)
- **Sidebar (Biru Utama `#1D4ED8`)**:
  - Header logo Bimbi + wordmark berwarna putih.
  - Tombol primer `+ Chat Baru` (`/chat`) berwarna putih (`#FFFFFF` + teks `#1D4ED8`) agar menonjol di atas sidebar biru.
  - 4 menu utama dengan penanda aktif (`#FFFFFF` + teks `#1E3A8A` + penanda garis `#1D4ED8`): `Dashboard`, `Tutor Chat`, `Jawaban Favorit`, `Profil Saya`; menu tidak aktif berwarna putih/biru lembut (`#EFF6FF`) di atas `#1D4ED8`.
  - Daftar `Riwayat Percakapan` dengan aksi nyata per sesi: **Pin**, **Ubah Judul (Rename)**, dan **Hapus**.
  - Footer sidebar: inisial user, nama, label role (`anak`), tombol `Keluar` (POST `/logout`), dan tautan `Beranda Utama` (`/`).
- **Header Atas**: Tombol drawer `Menu` (mobile) / toggle sidebar (desktop) + sapaan `Halo, [Nama]`. Tidak menampilkan search bar hiasan maupun status dot berkedip.

### 5.4 Dashboard Siswa (`/dashboard`)
- Banner sambutan bersih (`#FFFFFF` dengan border `#E2E8F0`) agar selaras di samping sidebar biru, dilengkapi CTA `Mulai Tanya Bimbi` (`#1D4ED8`) dan `Jelajahi Topik`.
- 4 Kartu Ringkasan Data Nyata dari database (tanpa delta persen palsu): `Total Percakapan (Sesi)`, `Topik Pelajaran`, `Jawaban Disimpan (Favorit)`, `Lencana Belajar` (Level 1-3 berdasarkan jumlah sesi).
- Bagian Pilih Topik (4 topik + contoh pertanyaan klik-langsung) dan daftar `Percakapan Terakhir` lengkap dengan empty state jika belum ada sesi.

### 5.5 Tutor Chat & Kuis Interaktif (`/chat`)
- **Pemilih Topik**: 4 pill/tab topik (`Matematika`, `Sains / IPA`, `Bahasa Indonesia`, `Pengetahuan Umum`) dengan tinggi `>= 44px`, membungkus rapi tanpa overflow horizontal.
- **Empty State (Sesi Baru)**: Logo Bimbi, deskripsi topik aktif, dan 4 contoh pertanyaan dari `example_prompts` yang bisa diklik langsung.
- **Feed Percakapan**:
  - Bubble User: rata kanan, solid `#1D4ED8`, teks putih.
  - Bubble Bimbi: rata kiri, putih `#FFFFFF` dengan border `1px #E2E8F0`, avatar `logoBIMBI.jpg`, isi materi terformat rapi, footer berisi badge model AI yang aktif (mis. `gemini-3.5-flash-lite`) dan tombol `Simpan Favorit` (`/favorites/toggle`).
- **Widget Kuis 3 Soal di Dalam Chat (`[KUIS]`)**:
  - Card berbingkai `#EFF6FF` dengan header aksen `#B45309` (*"Kuis Singkat (3 Soal)"*).
  - Soal Pilihan Ganda (`pg`): opsi A, B, C berupa radio card lebar penuh (`min-height: 44px`) agar mudah ditekan di layar sentuh.
  - Soal Cerita / Uraian (`uraian`): `<textarea>` dengan label jelas.
  - Tombol `Kirim Semua Jawaban & Lihat Skor`. Setelah dikirim, form terkunci dan balasan Bimbi berikutnya menampilkan **Skor** dan **Pembahasan** per nomor.
- **Loading & Error State**: Indikator mengetik yang jelas saat menunggu Gemini API + banner error informatif bila jaringan/kuota bermasalah.
- **Composer Bawah**: Sticky di dasar viewport (`100dvh`), textarea dengan label aksesibel, dan tombol kirim `#1D4ED8`.

### 5.6 Jawaban Favorit (`/favorites`) & Profil (`/profile`)
- **Jawaban Favorit**: Daftar card jawaban tersimpan (badge topik, tanggal simpan, teks penjelasan, tombol `Hapus dari Favorit`), disertai empty state dengan tombol kembali ke `/chat`.
- **Profil Saya**: Grid 2 kolom desktop / 1 kolom mobile berisi 2 form terpisah: `Informasi Pengguna` (Nama, Email) dan `Ubah Kata Sandi` (Password Saat Ini, Password Baru, Konfirmasi), dengan alert sukses/gagal berbasis teks dan ikon.

---

## 6. Spesifikasi Halaman: Role Admin (`admin`)

### 6.1 App Shell Admin
- **Sidebar Khusus Admin (`#0F172A`)**:
  - Header logo Bimbi + badge `ADMIN`.
  - Menu terkelompok dengan penanda aktif `#1D4ED8`:
    - `Dashboard` (`/admin/dashboard`)
    - Grup *Kelola Data Master*: `Manajemen Pengguna` (`/admin/users`), `Manajemen Topik` (`/admin/topics`), `Manajemen Prompt` (`/admin/prompts`), `Example Prompt` (`/admin/example-prompts`)
    - Grup *Monitoring & Akun*: `Riwayat Percakapan` (`/admin/chat-history`), `Statistik Analitik` (`/admin/statistics`), `Profil Admin` (`/admin/profile`)
  - Footer sidebar: identitas admin, tombol `Keluar`, dan akses kembali ke halaman utama.
- **Area Konten Utama Admin**: Tetap menggunakan canvas terang `#F8FAFC` dan card `#FFFFFF` agar nyaman dibaca saat meninjau teks prompt panjang dan transkrip chat.

### 6.2 Dashboard Admin (`/admin/dashboard`)
- Header ringkas dengan tombol aksi cepat `Kelola Topik` dan `Kelola Prompt`.
- 4 Kartu Metrik Nyata dari DB (tanpa delta persen palsu): `Siswa Terdaftar (10-15th)`, `Topik Pelajaran`, `Prompt Few-Shot`, `Total Percakapan`.
- Ringkasan aktivitas percakapan terbaru dengan empty state bila belum ada data.

### 6.3 Manajemen Data Master (`/admin/users`, `/admin/topics`, `/admin/prompts`, `/admin/example-prompts`)
- Header halaman dengan judul, ringkasan fungsi, dan tombol `+ Tambah Data` (`#1D4ED8`).
- Tampilan data responsif: tabel rapi di desktop dan berubah menjadi daftar card bertumpuk di bawah `768px` (tidak ada tabel terpotong ke samping).
- Kolom & aksi hanya menampilkan field dan tombol nyata (`Lihat`, `Edit`, `Hapus` dengan dialog konfirmasi yang bisa ditutup memakai `Escape`).
- Halaman form `Manajemen Prompt` menyediakan textarea luas dan mudah dibaca untuk menyunting System Prompt, Guardrails, serta contoh Few-Shot `[KUIS]`.

### 6.4 Monitoring Riwayat Percakapan (`/admin/chat-history`, `/admin/chat-history/{user}`)
- Daftar siswa beserta jumlah sesi chat dan tombol `Lihat Percakapan`.
- Halaman detail menampilkan daftar sesi milik siswa tersebut (lengkap dengan tombol `Hapus Sesi` + konfirmasi) serta transkrip percakapan antara siswa dan Bimbi.

### 6.5 Statistik Analitik & Pemantauan API (`/admin/statistics`) & Profil Admin (`/admin/profile`)
- 4 Kartu Pemantauan Nyata:
  1. `Quota API Gemini (RPD)`: jumlah request hari ini vs batas RPD harian + progress bar `#1D4ED8` + label status tanpa titik berkedip.
  2. `Estimasi Token`: jumlah token & total karakter.
  3. `Total Sesi Chat`: jumlah sesi & total pesan.
  4. `Pesan Difavoritkan`: jumlah jawaban yang disimpan siswa.
- Grafik berjudul pertanyaan nyata (*"Distribusi Percakapan per Topik Pelajaran"* dan *"Keaktifan Percakapan Siswa"*) dengan kontras warna antar segmen minimal `3:1`.
- Halaman `Profil Admin` memakai layout 2 kartu (Informasi Admin & Ubah Kata Sandi).

---

## 7. Ringkasan Alasan Keputusan Desain (`R-31`)
- **Warna Biru-Putih + Aksen Amber Terbatas**: Mengikuti warna asli `logoBIMBI.jpg`, menjaga kenyamanan baca anak 10-15 tahun, serta memastikan kontras teks memenuhi WCAG AA (`>= 4.5:1`).
- **Permukaan Flat + Border `1px`**: Menghindari tampilan melayang penuh shadow dan glassmorphism berlebihan agar hierarki konten dan kuis lebih fokus.
- **Tipografi `Plus Jakarta Sans` + `Source Sans 3`**: Memisahkan karakter judul yang bersahabat dari paragraf materi pelajaran yang cepat dipindai mata.
- **Reflow 3 Breakpoint + `100dvh` Chat**: Menjaga tombol pilihan ganda `>= 44px`, mencegah tabel admin overflow di ponsel, dan mencegah input chat tertutup keyboard virtual.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`

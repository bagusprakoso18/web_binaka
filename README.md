# PRODUCT REQUIREMENTS DOCUMENT (PRD)
**Judul Proyek:** Pengembangan Website Resmi & Portal Operasional Stasiun Meteorologi Kelas II Binaka (UPT BMKG)  
**Kode Dokumen:** PRD-STAMET-BNK-001  
**Versi:** 2.0 (Final Terintegrasi UI/UX)  
**Tanggal:** 14 Desember 2026  
**Instansi:** Stasiun Meteorologi Kelas II Binaka – Gunungsitoli, Kepulauan Nias (BMKG)  

---

## 1. Ringkasan Eksekutif & Tujuan Proyek

### 1.1 Latar Belakang
Stasiun Meteorologi Kelas II Binaka memiliki peran vital dalam menyediakan informasi meteorologi penerbangan di Bandar Udara Binaka serta informasi cuaca publik dan maritim untuk seluruh wilayah Kepulauan Nias. Dibutuhkan sebuah platform web modern yang tidak hanya menyampaikan informasi cuaca secara visual, cepat, dan mudah dipahami oleh masyarakat awam, tetapi juga menjadi pusat kendali operasional harian bagi pegawai internal.

### 1.2 Tujuan Utama
1. **Transformasi Layanan Informasi Publik:** Menghadirkan antarmuka publik berbasis *Modern Bento-Grid Dashboard* dengan identitas visual resmi BMKG yang informatif, ramah pengguna, dan responsif.
2. **Digitalisasi Pelayanan Publik (PNBP & Non-PNBP):** Mempermudah masyarakat, akademisi, dan instansi mitra dalam mengajukan permohonan data meteorologi serta melacak statusnya secara daring.
3. **Integrasi Operasional Internal:** Menyediakan portal tertutup berbasis autentikasi (*login*) bagi prakirawan, observer, teknisi, dan pimpinan untuk mengelola publikasi peringatan dini, pencatatan *logbook* kerja, serta pemantauan kesehatan peralatan meteorologi.

### 1.3 Target Pengguna (User Persona)
* **Masyarakat Umum, Nelayan & Pengguna Jasa Transportasi:** Membutuhkan informasi prakiraan cuaca harian, tinggi gelombang perairan Nias, dan peringatan dini cuaca ekstrem secara instan.
* **Instansi Pemerintah, Akademisi & Sektor Swasta:** Membutuhkan data historis cuaca/iklim, informasi meteorologi penerbangan, serta pengajuan layanan jasa konsultasi/informasi.
* **Pegawai Internal UPT (Super Admin, Prakirawan, Teknisi, Pimpinan):** Mengelola konten situs, menerbitkan peringatan dini *real-time*, mengisi *logbook* operasional *shift*, dan memverifikasi permohonan layanan masuk.

---

## 2. Spesifikasi Desain UI/UX Dashboard Publik

Antarmuka publik mengadopsi tata letak **3-Kolom Bento-Grid Dashboard** (Sidebar Navigasi Kiri, Kanvas Utama Tengah, Panel Ringkasan Kanan) yang disesuaikan sepenuhnya dengan standar warna dan data BMKG.

### 2.1 Identitas Visual & Palet Warna BMKG
* **Warna Primer Korporat:** Biru BMKG (`#005596`) dan Hijau BMKG (`#009B4C`) untuk elemen aktif, ikon sorotan, dan tombol aksi utama.
* **Warna Latar & Permukaan:** Kanvas abu-abu lembut (`#F4F7FA`) dipadukan dengan kartu putih bersih (`#FFFFFF`) bersudut membulat (*border-radius* `16px`–`24px`) untuk keterbacaan optimal.
* **Warna Indikator Status / Peringatan Dini:**
  * **Hijau (`#28A745`):** Cuaca Cerah / Kondisi Aman / Gelombang Tenang.
  * **Kuning (`#FFC107`):** Waspada / Berawan Tebal / Indeks UV Tinggi.
  * **Oranye / Merah (`#FD7E14` / `#DC3545`):** Siaga & Awas / Peringatan Dini Cuaca Ekstrem / Gelombang Tinggi.
* **Tipografi:** *Plus Jakarta Sans* atau *Inter* (tebal/bold untuk angka parameter suhu, angin, dan tekanan; reguler untuk teks label dan narasi).

### 2.2 Struktur Tata Letak 3 Kolom (Desktop View)

#### A. Kolom Kiri: Navigasi Samping (*Slim Icon Sidebar*)
* **Identitas Instansi:** Logo resmi BMKG di bagian atas dengan label ringkas **"STAMET BINAKA"**.
* **Menu Navigasi Utama (Ikon + Tooltip Interaktif):**
  1. **Dashboard Cuaca** (Halaman Beranda – status aktif disorot warna biru/hijau BMKG)
  2. **Cuaca Penerbangan & Maritim** (Detail METAR/TAF Bandara Binaka & Prakiraan Gelombang Pelabuhan Nias)
  3. **Layanan Publik & PNBP** (Katalog Layanan, Tarif PP PNBP, Form Permohonan, & Lacak Permohonan)
  4. **Profil UPT** (Sejarah, Visi Misi, Struktur Organisasi, Tupoksi, & Peralatan)
  5. **Berita & Buletin** (Publikasi Kegiatan & Buletin Cuaca/Iklim Bulanan)
* **Akses Internal (Bawah):** Ikon **Login Pegawai** untuk mengarahkan petugas ke halaman autentikasi Portal Operasional.

#### B. Kolom Tengah: Kanvas Data Cuaca Utama (*Main Canvas*)
1. **Header Bar:**
   * **Identitas Wilayah:** Judul **"Stasiun Meteorologi Kelas II Binaka"** dengan sub-judul lokasi **"Kepulauan Nias, Sumatera Utara"**.
   * **Kolom Pencarian Cepat (*Quick Search*):** Pencarian prakiraan cuaca spesifik per kecamatan di Kepulauan Nias (contoh: *Gunungsitoli, Teluk Dalam, Lahewa, Sirombu, Mandrehe*).
   * **Notifikasi Peringatan Dini (Ikon Lonceng):** Menampilkan *badge* merah jika ada rilis peringatan dini aktif, yang memunculkan *pop-up* detail wilayah terdampak saat diklik.

2. **Baris Kartu Utama (2 Kartu Besar Berdampingan):**
   * **Kartu 1 – Cuaca Terkini Bandara Binaka:**
     * Menampilkan suhu udara aktual (misal: `28°C`), deskripsi cuaca (*Berawan / Hujan Ringan*), dan ilustrasi visual langit/awan modern.
     * **3 Sub-Kartu Parameter Bawah:**
       1. *Tekanan Udara (Pressure):* misal `1010 mb`
       2. *Jarak Pandang (Visibility):* misal `8.0 km` (krusial untuk informasi penerbangan)
       3. *Kelembapan Udara (Humidity):* misal `82%`
   * **Kartu 2 – Angin & Kondisi Gelombang Laut Nias:**
     * Disesuaikan dengan karakteristik wilayah kepulauan untuk menampilkan kecepatan & arah angin permukaan dominan (misal: `12 Knot` – *Barat Daya*).
     * **Bar Indikator Skala Gelombang:** Visualisasi *progress bar* kategori kondisi perairan Kepulauan Nias (*Tenang* – *Sedang* – *Tinggi/Berbahaya*).

3. **Baris Bawah (Grafik Tren Harian & Sorotan Besok):**
   * **Kiri – Grafik Tren Cuaca Hari Ini:**
     * Dilengkapi 3 tombol tab filter di sudut kanan atas untuk beralih tampilan grafik: **Suhu (°C)**, **Curah Hujan (mm)**, dan **Kecepatan Angin (kt)**.
     * Kurva garis halus dengan 4 titik waktu utama standar BMKG: **Pagi (07.00 WIB)**, **Siang (13.00 WIB)**, **Malam (19.00 WIB)**, dan **Dini Hari (01.00 WIB)**.
   * **Kanan – Kartu Sorotan Prakiraan Besok (*Tomorrow's Highlight*):**
     * Kartu aksen berwarna biru/hijau lembut BMKG yang menampilkan ringkasan cuaca esok hari untuk wilayah utama, lengkap dengan ilustrasi cuaca dan proyeksi suhu.

#### C. Kolom Kanan: Panel Detail & Prakiraan 5 Hari (*Right Summary Panel*)
1. **Pemilih Lokasi & Suhu Ringkas:** *Dropdown* pemilihan kabupaten/kecamatan di Kepulauan Nias (default: *Kota Gunungsitoli*) beserta hari/tanggal berjalan dan suhu saat ini.
2. **Grafik Busur Matahari (*Sunrise & Sunset*):** Visualisasi garis lengkung posisi matahari beserta informasi waktu **Matahari Terbit** dan **Matahari Terbenam** di Gunungsitoli.
3. **Banner Status Peringatan Dini / Indeks UV:** Kartu gelap kontras tinggi yang menampilkan status **Indeks Sinar UV** terkini atau ringkasan status **Peringatan Dini Cuaca** (*Nihil Peringatan Dini* / *Waspada Cuaca Ekstrem*).
4. **Prakiraan Cuaca 5 Hari ke Depan:**
   * Daftar vertikal berisi ikon cuaca, tanggal, kondisi cuaca, serta suhu minimum dan maksimum (`24° / 31°`).
   * Tombol aksi utama berwarna biru/hijau BMKG di bagian bawah: **"Lihat Prakiraan Lengkap"** untuk membuka halaman detail prakiraan per kecamatan.

### 2.3 Adaptasi Tampilan Seluler (*Mobile Responsive*)
* **Navigasi:** Sidebar ikon di sebelah kiri otomatis berubah menjadi *Bottom Navigation Bar* (bilah menu bawah) agar mudah dijangkau ibu jari pada layar ponsel.
* **Susunan Kartu:** Seluruh kartu di kolom tengah dan kanan tersusun vertikal dalam 1 kolom secara berurutan dengan tetap mempertahankan keterbacaan grafik dan indikator peringatan dini.

---

## 3. Ruang Lingkup Fitur Lengkap (Functional Requirements)

### 3.1 Modul Portal Publik (Akses Tanpa Login)
1. **Dashboard Utama (Beranda):** Implementasi penuh tata letak Bento-Grid sesuai Bagian 2.
2. **Halaman Informasi Cuaca Lengkap:**
   * Prakiraan cuaca 7 hari per kecamatan di 5 wilayah administratif Kepulauan Nias (Kota Gunungsitoli, Kab. Nias, Kab. Nias Selatan, Kab. Nias Utara, Kab. Nias Barat).
   * Informasi cuaca maritim (tinggi gelombang, kecepatan angin laut, pasang surut pelabuhan).
   * Informasi cuaca penerbangan umum & citra satelit/radar cuaca terkini.
3. **Halaman Layanan Publik:**
   * Daftar jenis layanan informasi meteorologi (PNBP sesuai PP yang berlaku dan Non-PNBP untuk keperluan pendidikan/penanggulangan bencana).
   * Formulir pengajuan permohonan data secara daring (unggah surat pengantar KTP/instansi) yang menghasilkan **Kode Tracking Permohonan** unik.
   * Fitur **Lacak Status Permohonan** untuk memantau progres dan mengunduh dokumen hasil layanan.
   * Formulir Survei Kepuasan Masyarakat (SKM) digital.
4. **Halaman Profil UPT & Publikasi:**
   * Sejarah Stasiun Meteorologi Kelas II Binaka, Visi & Misi, Tugas Pokok dan Fungsi (Tupoksi).
   * Bagan Struktur Organisasi & Profil Pimpinan.
   * Inventaris peralatan pengamatan meteorologi (AWS, AWOS, Theodolite, dll.).
   * Arsip berita kegiatan dan unduhan buletin cuaca/iklim bulanan (PDF).
   * Kontak resmi, peta lokasi kantor/bandara, dan integrasi tautan pengaduan publik (SP4N-LAPOR!).

### 3.2 Modul Portal Operasional Internal (Wajib Login)
Akses dibatasi menggunakan mekanisme autentikasi aman dengan pembagian hak akses berbasis peran (*Role-Based Access Control / RBAC*): **Super Admin**, **Prakirawan (Forecaster)**, **Teknisi**, dan **Pimpinan**.

1. **Autentikasi & Manajemen Keamanan:**
   * Halaman `/login` menggunakan NIP/Email dinas dan kata sandi terenkripsi.
   * Pembatasan percobaan gagal login (*rate limiting*), manajemen sesi otomatis (*auto-logout* jika tidak aktif), dan pencatatan riwayat aktivitas (*audit log*).
2. **Dashboard Operasional Internal:**
   * Ringkasan jadwal dinas/*shift* petugas hari ini (*on-duty*).
   * Indikator status operasional peralatan utama (Normal / Gangguan / Kalibrasi).
   * Notifikasi permohonan data publik baru yang belum diverifikasi.
3. **Manajemen Publikasi Cuaca & Peringatan Dini:**
   * Panel rilis cepat **Peringatan Dini Cuaca Ekstrem** yang langsung memperbarui notifikasi lonceng dan banner pada Dashboard Publik.
   * Fitur pembaruan/penyesuaian manual data prakiraan cuaca lokal apabila diperlukan koreksi oleh prakirawan.
   * Modul unggah buletin cuaca/iklim bulanan dan rilis pers.
4. **Logbook Operasional & Pemeliharaan Peralatan:**
   * **Logbook Prakirawan/Observer:** Pencatatan kejadian cuaca signifikan (hujan lebat, angin kencang, jarak pandang rendah di Bandara Binaka), catatan serah terima *shift*, dan arsip laporan harian.
   * **Logbook Teknisi:** Pencatatan laporan gangguan alat, jadwal pemeliharaan berkala (*preventive maintenance*), serta riwayat perbaikan dan kalibrasi instrumen.
5. **Manajemen Layanan Publik Masuk:**
   * Antrean verifikasi permohonan data dari masyarakat/instansi.
   * Pembaruan status layanan (*Verifikasi Berkas* -> *Menunggu Pembayaran Billing PNBP* -> *Proses Pengolahan Data* -> *Selesai*).
   * Unggah file hasil olahan data cuaca agar dapat diunduh pemohon melalui halaman pelacakan publik.
6. **Content Management System (CMS) & Manajemen Pengguna:**
   * Pengelolaan konten berita, galeri foto kegiatan, pembaruan struktur organisasi, dan dokumen SOP layanan.
   * Pengelolaan akun pegawai dan penetapan peran (khusus **Super Admin**).

---

## 4. Kebutuhan Non-Fungsional (Non-Functional Requirements)

| Parameter | Standar & Target Spesifikasi |
| :--- | :--- |
| **Performa & Kecepatan** | Waktu muat halaman utama (*First Contentful Paint*) <= 2,5 detik pada jaringan seluler 4G. Menggunakan mekanisme *caching* untuk data API cuaca agar tidak membebani server sumber. |
| **Keamanan Sistem** | Wajib HTTPS (TLS 1.3), enkripsi *password* menggunakan Argon2id/Bcrypt, validasi unggahan file ketat (hanya PDF/JPG/PNG aman), serta proteksi penuh terhadap serangan OWASP Top 10 (SQLi, XSS, CSRF). |
| **Ketersediaan (*Uptime*)** | Target ketersediaan layanan minimal **99,5%** per bulan dengan pencadangan (*automated backup*) database dan file secara harian. |
| **Interoperabilitas Data** | Mendukung konsumsi data JSON/XML dari API Data Terbuka BMKG maupun *feed* data internal stasiun secara otomatis dan terjadwal (*cron job*). |
| **Standar Regulasi** | Mematuhi pedoman tata kelola situs web instansi pemerintah (SPBE), standar aksesibilitas informasi publik, serta penggunaan domain resmi `.bmkg.go.id`. |

---

## 5. Arsitektur Navigasi & Struktur URL (Sitemap)

* **Area Publik:**
  * `/` — Dashboard Publik (Bento-Grid Cuaca Terkini & Ringkasan)
  * `/cuaca/prakiraan` — Prakiraan Cuaca 7 Hari per Kecamatan
  * `/cuaca/penerbangan-maritim` — Informasi Cuaca Bandara Binaka & Perairan Nias
  * `/layanan/katalog` — Jenis Layanan, SOP & Tarif PNBP
  * `/layanan/permohonan` — Formulir Pengajuan & Pelacakan Status Layanan
  * `/profil` — Profil UPT, Struktur Organisasi, Peralatan & Kontak
  * `/publikasi` — Berita Kegiatan & Buletin Cuaca/Iklim
* **Area Internal (Terproteksi Login):**
  * `/login` — Halaman Autentikasi Pegawai
  * `/portal/dashboard` — Ringkasan Operasional & Status Alat
  * `/portal/peringatan-dini` — Manajemen Peringatan Dini & Koreksi Cuaca
  * `/portal/logbook` — Logbook Shift Prakirawan & Pemeliharaan Teknisi
  * `/portal/layanan` — Verifikasi & Penyelesaian Permohonan Data Publik
  * `/portal/cms` — Manajemen Berita, Buletin & Profil Instansi
  * `/portal/pengguna` — Manajemen Akun & Hak Akses RBAC

---

## 6. Rencana Tahapan Pengembangan (Roadmap 10 Minggu)

1. **Minggu 1–2 (Desain UI/UX & Arsitektur Sistem):** Finalisasi *mockup* hi-fi Bento-Grid bertema BMKG, perancangan skema database (ERD), dan penyiapan struktur API.
2. **Minggu 3–5 (Pengembangan Frontend & Portal Publik):** Implementasi antarmuka Dashboard Publik, grafik interaktif cuaca, integrasi API data BMKG, serta modul pengajuan & pelacakan layanan publik.
3. **Minggu 6–8 (Pengembangan Backend & Portal Operasional):** Pembangunan sistem login RBAC, modul input peringatan dini *real-time*, *logbook* operasional prakirawan & teknisi, serta CMS konten.
4. **Minggu 9 (Pengujian Keamanan & UAT):** Pengujian fungsional, uji responsivitas perangkat seluler, audit keamanan dasar, dan *User Acceptance Testing* (UAT) bersama tim Stamet Kelas II Binaka.
5. **Minggu 10 (Deployment & Pelatihan Operator):** Migrasi ke lingkungan produksi server BMKG, konfigurasi SSL & *backup* otomatis, serta pendampingan teknis bagi admin dan operator stasiun.
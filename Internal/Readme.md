#   Untuk aplikasi Internal
* web-ops : Stasiun Meteorologi Kelas II Binaka
* rencana fitur : Dasboard Operasional harian, Operasional Meteo, Operasional Teknisi, Operasional TU, 
* bahasa pemograman : PHP
* database : MySQL

# Plans fitur tree
portal-binaka/
├── config/
│   └── database.php          # Koneksi PDO
├── includes/
│   ├── auth.php              # Cek sesi login & role
│   ├── helpers.php           # Fungsi badge status, format tanggal, slug
│   ├── header.php            # Top header HTML + profil petugas
│   ├── sidebar.php           # Navigasi kiri
│   └── footer.php            # Penutup HTML + lucide.createIcons()
├── modules/
│   ├── dashboard/
│   │   ├── index.php         # Ringkasan 4 kartu + widget utama
│   │   └── queries.php       # Query statistik dashboard
│   ├── logbook/
│   │   ├── index.php         # Tabel logbook shift (menampilkan form untuk dina obs, forcast, dan teknisi)
│   │   └── store.php         # Tambah catatan shift
│   ├── teknisi/
│   │   ├── index.php         # Status & pemeliharaan ALOPTAMA
│   │   └── update.php        # Ubah status alat
│   |── konten/
│   |   ├── index.php         # Daftar konten & form editor untuk upload konten buletin
│   |   └── proses.php        # Upload cover/PDF & simpan konten
|   └── Tata Usaha
|       ├── index.php         # fitur untuk tata usaha (form surat masuk keluar, dll)
|       └── store-tu.php       # simpan ke database sesuai kebutuhan TU 
├── uploads/
│   ├── covers/
│   └── documents/
└── index.php                 # Redirect ke modules/dashboard/index.php dasboard harian menampilkan resume operasional pengiriman sandi, kondisi ALOPTAMA,
                                surat masuk
* **Area Internal (Terproteksi Login):**
  * `/login` — Halaman Autentikasi Pegawai
  * `/web-ops/dashboard` — Ringkasan Operasional & Status Alat
  * `/web-ops/logbook` — Logbook Shift dinas obs
  * `/web-ops/forcaster` — Logbook Shift dinas forcast
  * `/web-ops/teknisi` — Logbook Shift dinas teknisi
  * `/web-ops/tata-Usaha` — Pencatatan surat keluar masuk
  * `/web-ops/submit-konten` — Manajemen Berita, Buletin & Profil Instansi
  * `/web-ops/pengguna` — Manajemen Akun & Hak Akses RBAC (khusus admin)
# Database plan
* database-name : web-ops
* database : mysql
## 1. Operasional Meteorologi : OBS (Dinas Pagi, Dinas Siang & Dinas Malam); Forcaster (Pagi & Malam)
### 1.1 tabel plans dinas Observasi
#### 1.1.1 Tabel Pegawai
CREATE TABLE `pegawai` (
  `id` int UNSIGNED NOT NULL,
  `nip` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
#### 1.1.2 Tabel Role
CREATE TABLE `roles` (
  `id` int UNSIGNED NOT NULL,
  `kode_role` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_role` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
#### 1.1.3 Tabel Pegawai_roles
CREATE TABLE `pegawai_roles` (
  `pegawai_id` int UNSIGNED NOT NULL,
  `role_id` int UNSIGNED NOT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
#### 1.1.4 Tabel logbook_obs_master_item
CREATE TABLE `logbook_obs_master_item` (
  `id` int UNSIGNED NOT NULL,
  `shift` enum('PAGI','SIANG','MALAM') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_item` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_input` enum('text','number','select') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `opsi_select` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `urutan` int NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
#### 1.1.5 Tabel Logbook_obs_header
CREATE TABLE `logbook_obs_header` (
  `id` int UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `shift` enum('PAGI','SIANG','MALAM') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nota_dinas` text COLLATE utf8mb4_unicode_ci,
  `status` enum('DRAFT','SELESAI','TERVERIFIKASI') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DRAFT',
  `petugas_id` int UNSIGNED DEFAULT NULL,
  `verifikator_id` int UNSIGNED DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
#### 1.1.6 Tabel logbook_obs_detail
CREATE TABLE `logbook_obs_detail` (
  `id` int UNSIGNED NOT NULL,
  `logbook_id` int UNSIGNED NOT NULL,
  `item_id` int UNSIGNED NOT NULL,
  `nilai` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_checked` tinyint(1) NOT NULL DEFAULT '0',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;




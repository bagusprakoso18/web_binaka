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
│   ├── alat/
│   │   ├── index.php         # Status & pemeliharaan ALOPTAMA
│   │   └── update.php        # Ubah status alat
│   |── konten/
│   |   ├── index.php         # Daftar konten & form editor untuk upload konten buletin
│   |   └── proses.php        # Upload cover/PDF & simpan konten
|   |── Tata Usaha
|       |── index.php         # fitur untuk tata usaha (form surat masuk keluar, dll)
|       └── store-tu.php       # simpan ke database sesuai kebutuhan TU 
├── uploads/
│   ├── covers/
│   └── documents/
└── index.php                 # Redirect ke modules/dashboard/index.php dasboard harian menampilkan resume operasional pengiriman sandi, kondisi ALOPTAMA,
                                surat masuk

# Database plan
* database-name : web-ops
* database : mysql
## 1. Operasional Meteorologi : OBS (Dinas Pagi, Dinas Siang & Dinas Malam); Forcaster (Pagi & Malam)
### 1.1 tabel plans dinas Observasi
#### 1.1.1 Tabel Pegawai
#### 1.1.2 Tabel Role
#### 1.1.3 Tabel Pegawai_roles
#### 1.1.4 Tabel logbook_obs_master_item
#### 1.1.5 Tabel Logbook_obs_header
#### 1.1.6 Tabel logbook_obs_detail



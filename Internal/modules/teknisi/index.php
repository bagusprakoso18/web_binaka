<?php
$activeMenu = 'alat'; // Tandai menu Status ALOPTAMA sedang aktif
$baseUrl    = '/web_binaka/Internal'; // Sesuaikan dengan path folder di localhost Anda

$navMenus = [
    'dashboard' => ['label' => 'Dashboard Operasional', 'icon' => 'layout-grid',    'url' => "$baseUrl/modules/dashboard/index.php"],
    'logbook'   => ['label' => 'Logbook Obs',           'icon' => 'clipboard-list', 'url' => "$baseUrl/modules/logbook/index.php"],
    'alat'      => ['label' => 'Status ALOPTAMA',       'icon' => 'file-check-2',   'url' => "$baseUrl/modules/teknisi/index.php"],
    'cms'       => ['label' => 'Upload Berita',         'icon' => 'building-2',     'url' => "$baseUrl/modules/cms/index.php"],
    'taf'       => ['label' => 'TAF Verifikator',       'icon' => 'newspaper',      'url' => "$baseUrl/modules/taf/index.php"],
];
include __DIR__ . '/../../includes/head.php';
include __DIR__ . '/../../includes/sidebar.php';
?>


    <!-- =========================================================
       2. KONTEN UTAMA
  ========================================================== -->
    <main class="">
        <div class="px-4 sm:px-5 py-5 space-y-5 w-full">
            <!-- HEADER ATAS -->
            <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="lg:hidden w-11 h-11 rounded-2xl bg-gradient-to-br from-bmkg-blue to-bmkg-green text-white flex items-center justify-center font-extrabold text-xs shadow-sm shrink-0">
                        BMKG
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-bmkg-blue bg-bmkg-blueLight px-2.5 py-0.5 rounded-full">
                                SIMONAL • Portal Internal
                            </span>
                            <span id="header-date-label" class="text-xs text-slate-500 font-semibold">Memuat tanggal...</span>
                            <span id="header-shift-badge" class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-bmkg-greenLight text-bmkg-green">
                                Shift Pagi
                            </span>
                        </div>
                        <h1 class="text-xl sm:text-2xl font-extrabold text-bmkg-slate tracking-tight mt-0.5">
                            Monitoring Aloptama &amp; Kalibrasi
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-500 flex items-center gap-1">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-bmkg-green"></i>
                            <span>Stasiun Meteorologi Kelas II Binaka • Gunungsitoli, Nias</span>
                        </p>
                    </div>
                </div>

                <!-- Search, Tambah Alat & Reset Data -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative flex-1 sm:flex-none sm:w-56">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input id="search-input" type="text" oninput="handleSearch()" placeholder="Cari nama alat..." class="w-full bg-white text-xs sm:text-sm text-slate-700 placeholder-slate-400 pl-9 pr-3 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-bmkg-blue/30 focus:border-bmkg-blue shadow-xs" />
                    </div>
                    <button onclick="openAddToolModal()" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-2xl bg-bmkg-blue hover:bg-bmkg-blueDark text-white text-xs sm:text-sm font-bold shadow-sm transition shrink-0">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        <span>+ Tambah Alat</span>
                    </button>
                    <button onclick="openResetModal()" title="Reset Data Contoh" class="inline-flex items-center justify-center p-2.5 rounded-2xl bg-white hover:bg-rose-50 text-slate-500 hover:text-rose-600 border border-slate-200 shadow-xs transition shrink-0">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    </button>
                </div>
            </header>

            <!-- TAB NAVIGASI -->
            <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-1">
                <button id="tab-btn-monitoring" onclick="switchTab('monitoring')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-t-2xl text-xs sm:text-sm font-bold transition bg-white text-bmkg-blue border-t border-x border-slate-200 shadow-xs">
                    <i data-lucide="clipboard-check" class="w-4 h-4"></i>
                    <span>Monitoring Harian</span>
                </button>
                <button id="tab-btn-kalibrasi" onclick="switchTab('kalibrasi')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-t-2xl text-xs sm:text-sm font-bold transition text-slate-500 hover:text-bmkg-slate hover:bg-white/60">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                    <span>Data &amp; Kalibrasi</span>
                    <span id="badge-tab-kalibrasi" class="px-2 py-0.5 text-[11px] rounded-full bg-bmkg-greenLight text-bmkg-green font-extrabold">0/0</span>
                </button>
                <button id="tab-btn-kegiatan" onclick="switchTab('kegiatan')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-t-2xl text-xs sm:text-sm font-bold transition text-slate-500 hover:text-bmkg-slate hover:bg-white/60">
                    <i data-lucide="wrench" class="w-4 h-4"></i>
                    <span>Kegiatan Tambahan</span>
                    <span id="badge-tab-kegiatan" class="px-2 py-0.5 text-[11px] rounded-full bg-slate-200 text-slate-700 font-extrabold">0</span>
                </button>
            </div>

            <!-- =========================================================
           TAB 1: MONITORING HARIAN
      ========================================================== -->
            <div id="tab-content-monitoring" class="space-y-6">

                <!-- 4 KARTU RINGKASAN ATAS -->
                <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                    <!-- Card 1: Total Peralatan -->
                    <div class="bento-card p-5 flex items-start justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Peralatan</p>
                            <div class="mt-2 flex items-baseline gap-2">
                                <span id="kpi-total" class="text-3xl font-extrabold text-bmkg-slate">0</span>
                                <span class="text-xs font-semibold text-slate-500">unit</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">Aloptama &amp; Pendukung</p>
                        </div>
                        <div class="p-3 rounded-2xl bg-bmkg-blueLight text-bmkg-blue">
                            <i data-lucide="layers" class="w-6 h-6"></i>
                        </div>
                    </div>

                    <!-- Card 2: Status Baik -->
                    <div class="bento-card p-5 flex items-start justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Status Baik</p>
                            <div class="mt-2 flex items-baseline gap-2">
                                <span id="kpi-good" class="text-3xl font-extrabold text-bmkg-green">0</span>
                                <span id="kpi-good-pct" class="text-xs font-bold text-bmkg-green bg-bmkg-greenLight px-2 py-0.5 rounded-full">0%</span>
                            </div>
                            <p class="text-xs text-emerald-700 font-medium mt-1">Beroperasi normal</p>
                        </div>
                        <div class="p-3 rounded-2xl bg-bmkg-greenLight text-bmkg-green">
                            <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                        </div>
                    </div>

                    <!-- Card 3: Gangguan / Rusak (RINGKAS — TANPA NAMA ALAT) -->
                    <div class="bento-card p-5 flex items-start justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Gangguan / Rusak</p>
                            <div class="mt-2 flex items-baseline gap-2">
                                <span id="kpi-issue-total" class="text-3xl font-extrabold text-rose-600">0</span>
                                <span class="text-xs font-semibold text-slate-500">alat</span>
                            </div>
                            <p id="kpi-issue-breakdown" class="text-xs text-slate-600 font-semibold mt-1">0 Gangguan • 0 Rusak</p>
                        </div>
                        <div class="p-3 rounded-2xl bg-rose-50 text-rose-600">
                            <i data-lucide="alert-triangle" class="w-6 h-6"></i>
                        </div>
                    </div>

                    <!-- Card 4: Bahan Bakar Genset -->
                    <div class="bento-card p-5 flex flex-col justify-between gap-2.5">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Bahan Bakar Genset</p>
                                <div class="mt-1.5 flex items-baseline gap-2">
                                    <span id="kpi-fuel-pct" class="text-3xl font-extrabold text-bmkg-slate">0%</span>
                                    <span id="kpi-fuel-bar" class="text-xs font-bold text-slate-500">0 / 8 Bar</span>
                                </div>
                            </div>
                            <div class="p-2.5 rounded-2xl bg-amber-50 text-amber-600">
                                <i data-lucide="fuel" class="w-5 h-5"></i>
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                <div id="kpi-fuel-progress" class="h-full bg-bmkg-green rounded-full transition-all duration-300" style="width: 0%;"></div>
                            </div>
                            <div class="flex items-center justify-between text-[11px] font-semibold">
                                <span id="kpi-fuel-label" class="text-bmkg-green">Aman</span>
                                <span id="kpi-fuel-reserve" class="text-slate-500">Cadangan: 0 Drigen</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- BANNER DAFTAR PERALATAN PERLU PERHATIAN -->
                <section id="attention-banner" class="hidden rounded-2xl p-4 border flex-col sm:flex-row sm:items-center gap-3 transition-all bg-rose-50 border-rose-200">
                    <!-- Diisi oleh JS -->
                </section>

                <!-- LAYOUT 2 KOLOM: KIRI (TABEL) & KANAN (PANEL PETUGAS SHIFT STICKY) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                    <!-- KOLOM KIRI: ALOPTAMA & PERANGKAT PENDUKUNG -->
                    <div class="lg:col-span-8 xl:col-span-9 space-y-6">

                        <!-- ALOPTAMA -->
                        <section class="bento-card overflow-hidden">
                            <div class="bg-gradient-to-r from-bmkg-blue to-[#0B6CB5] px-5 py-3.5 flex flex-wrap items-center justify-between gap-2 text-white">
                                <div class="flex items-center gap-2.5">
                                    <i data-lucide="activity" class="w-5 h-5"></i>
                                    <div>
                                        <h2 class="text-sm sm:text-base font-extrabold tracking-wide uppercase">ALOPTAMA</h2>
                                        <p class="text-[11px] text-blue-100">Bagian A: Digital / Otomatis &bull; Bagian B: Konvensional</p>
                                    </div>
                                </div>
                                <span id="badge-count-aloptama" class="text-xs font-bold bg-white/20 px-3 py-1 rounded-full">18 Alat</span>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-bmkg-blueLight/70 border-b border-slate-200 text-[11px] font-extrabold text-bmkg-slate uppercase tracking-wider">
                                            <th class="py-3 px-3 text-center w-12 border-r border-slate-200/80">No</th>
                                            <th class="py-3 px-4 min-w-[180px] border-r border-slate-200/80">Peralatan</th>
                                            <th class="py-3 px-3 text-center w-32 border-r border-slate-200/80">Status</th>
                                            <th class="py-3 px-3 text-center w-32 border-r border-slate-200/80">Fisik</th>
                                            <th class="py-3 px-3 text-center w-36 border-r border-slate-200/80">Jaringan Komunikasi</th>
                                            <th id="th-pcr-label" class="py-3 px-3 text-center w-40 border-r border-slate-200/80">Laporan PCR (00.00 UTC)</th>
                                            <th class="py-3 px-4 min-w-[190px]">Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody-aloptama" class="divide-y divide-slate-100 text-sm">
                                        <!-- Diisi oleh JS -->
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <!-- PERANGKAT PENDUKUNG -->
                        <section class="bento-card overflow-hidden">
                            <div class="bg-bmkg-slate px-5 py-3.5 flex flex-wrap items-center justify-between gap-2 text-white">
                                <div class="flex items-center gap-2.5">
                                    <i data-lucide="server" class="w-5 h-5 text-sky-300"></i>
                                    <div>
                                        <h2 class="text-sm sm:text-base font-extrabold tracking-wide uppercase">PERANGKAT PENDUKUNG</h2>
                                        <p class="text-[11px] text-slate-300">Jaringan Komunikasi, Listrik Cadangan (Genset &amp; BBM), Layanan Cuaca, dan Tabung Gas</p>
                                    </div>
                                </div>
                                <span id="badge-count-pendukung" class="text-xs font-bold bg-white/15 px-3 py-1 rounded-full">0 Unit</span>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-slate-100 border-b border-slate-200 text-[11px] font-extrabold text-bmkg-slate uppercase tracking-wider">
                                            <th class="py-3 px-3 text-center w-12 border-r border-slate-200/80">No</th>
                                            <th class="py-3 px-4 min-w-[200px] border-r border-slate-200/80">Peralatan</th>
                                            <th class="py-3 px-3 text-center w-36 border-r border-slate-200/80">Status Operasi</th>
                                            <th class="py-3 px-4 min-w-[220px]">Catatan</th>
                                            <th class="py-3 px-2 text-center w-10"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody-pendukung" class="divide-y divide-slate-100 text-sm">
                                        <!-- Diisi oleh JS -->
                                    </tbody>
                                </table>
                            </div>
                        </section>

                    </div>

                    <!-- KOLOM KANAN: PANEL PETUGAS SHIFT (STICKY) -->
                    <aside class="lg:col-span-4 xl:col-span-3 lg:sticky lg:top-6 space-y-5">
                        <div class="bento-card p-5 space-y-4">
                            <!-- Header Panel -->
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-xl bg-bmkg-blueLight text-bmkg-blue flex items-center justify-center">
                                        <i data-lucide="users" class="w-4 h-4"></i>
                                    </div>
                                    <h3 class="text-sm font-extrabold text-bmkg-slate uppercase tracking-wide">Petugas Shift</h3>
                                </div>
                                <span id="panel-shift-badge" class="text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-bmkg-blue text-white">Pagi</span>
                            </div>

                            <!-- Toggle Tab Shift Pagi & Shift Siang -->
                            <div class="grid grid-cols-2 gap-2">
                                <button id="shift-btn-pagi" onclick="switchShift('pagi')" class="flex flex-col items-center justify-center p-2.5 rounded-2xl text-xs font-bold transition bg-bmkg-blue text-white shadow-sm">
                                    <div class="flex items-center gap-1.5">
                                        <i data-lucide="sunrise" class="w-3.5 h-3.5"></i>
                                        <span>Shift Pagi</span>
                                    </div>
                                    <span class="text-[10px] font-medium opacity-90 mt-0.5">06.30–13.00</span>
                                </button>
                                <button id="shift-btn-siang" onclick="switchShift('siang')" class="flex flex-col items-center justify-center p-2.5 rounded-2xl text-xs font-bold transition bg-bmkg-canvas text-slate-600 hover:bg-bmkg-blueLight hover:text-bmkg-blue">
                                    <div class="flex items-center gap-1.5">
                                        <i data-lucide="sun" class="w-3.5 h-3.5"></i>
                                        <span>Shift Siang</span>
                                    </div>
                                    <span class="text-[10px] font-medium opacity-80 mt-0.5">12.30–19.00</span>
                                </button>
                            </div>

                            <!-- Input Tanggal Dinas -->
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tanggal Dinas</label>
                                <input id="input-date" type="date" onchange="changeDate(this.value)" class="w-full rounded-xl border border-slate-200 bg-bmkg-canvas px-3 py-2 text-xs sm:text-sm font-bold text-bmkg-slate focus:outline-none focus:ring-2 focus:ring-bmkg-blue/30 focus:bg-white" />
                            </div>

                            <!-- Info Jam Dinas (TANPA TEKS PCR RADAR) -->
                            <div class="bg-bmkg-canvas rounded-xl p-3 flex items-center justify-between text-xs">
                                <span class="text-slate-500 font-semibold flex items-center gap-1.5">
                                    <i data-lucide="clock" class="w-3.5 h-3.5 text-bmkg-blue"></i> Jam Dinas
                                </span>
                                <span id="active-shift-hours" class="font-bold text-bmkg-slate">06.30 – 13.00 WIB</span>
                            </div>

                            <!-- Dropdown Petugas 1 & 2 -->
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Petugas 1</label>
                                    <select id="select-officer1" onchange="setOfficer(1, this.value)" class="w-full rounded-xl border border-slate-200 bg-bmkg-canvas px-3 py-2 text-xs sm:text-sm font-semibold text-bmkg-slate focus:outline-none focus:ring-2 focus:ring-bmkg-blue/30 focus:bg-white"></select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Petugas 2</label>
                                    <select id="select-officer2" onchange="setOfficer(2, this.value)" class="w-full rounded-xl border border-slate-200 bg-bmkg-canvas px-3 py-2 text-xs sm:text-sm font-semibold text-bmkg-slate focus:outline-none focus:ring-2 focus:ring-bmkg-blue/30 focus:bg-white"></select>
                                </div>
                                <button onclick="openAddOfficerModal()" class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl bg-bmkg-green hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm">
                                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                                    <span>+ Petugas</span>
                                </button>
                            </div>

                            <!-- Kotak Pengingat / Keterangan (Menggantikan Ringkasan Cepat) -->
                            <div class="rounded-2xl bg-amber-50 border border-amber-200/90 p-3.5 flex items-start gap-2.5">
                                <i data-lucide="bell-ring" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
                                <p class="text-xs leading-relaxed text-amber-950 font-medium">
                                    <strong class="font-extrabold">Keterangan:</strong> Pastikan seluruh peralatan dalam keadaan baik, bersih, dan siap operasional. Jangan lupa untuk mengirim laporan PCR sesuai jadwal shift.
                                </p>
                            </div>
                        </div>
                    </aside>

                </div>
            </div>

            <!-- =========================================================
           TAB 2: DATA & RIWAYAT KALIBRASI (TANPA JATUH TEMPO)
      ========================================================== -->
            <div id="tab-content-kalibrasi" class="hidden space-y-5">
                <div class="bento-card p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold text-bmkg-slate flex items-center gap-2">
                            <i data-lucide="shield-check" class="w-5 h-5 text-bmkg-blue"></i>
                            Data &amp; Riwayat Kalibrasi Aloptama
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">Kelola nomor seri, tanggal kalibrasi terakhir, instansi pengkalibrasi, nomor sertifikat, koreksi sensor, serta riwayat kalibrasi sebelumnya untuk setiap alat.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <select id="cal-filter-cat" onchange="renderCalibrationTable()" class="rounded-xl border border-slate-200 bg-bmkg-canvas px-3 py-2 text-xs font-bold text-bmkg-slate focus:outline-none">
                            <option value="ALL">Semua Kategori</option>
                            <option value="digital">Digital</option>
                            <option value="konvensional">Konvensional</option>
                        </select>
                        <select id="cal-filter-status" onchange="renderCalibrationTable()" class="rounded-xl border border-slate-200 bg-bmkg-canvas px-3 py-2 text-xs font-bold text-bmkg-slate focus:outline-none">
                            <option value="ALL">Semua</option>
                            <option value="VALID">Terkalibrasi</option>
                            <option value="NONE">Belum Terkalibrasi</option>
                        </select>
                    </div>
                </div>

                <section class="bento-card overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-bmkg-slate text-white text-[11px] font-bold uppercase tracking-wider">
                                    <th class="py-3.5 px-3 text-center w-12">No</th>
                                    <th class="py-3.5 px-4 min-w-[180px]">Nama Alat</th>
                                    <th class="py-3.5 px-3">Kategori</th>
                                    <th class="py-3.5 px-3">Nomor Seri</th>
                                    <th class="py-3.5 px-3 whitespace-nowrap">Kalibrasi Terakhir</th>
                                    <th class="py-3.5 px-3 min-w-[170px]">Instansi / No. Sertifikat</th>
                                    <th class="py-3.5 px-3">Koreksi Sensor</th>
                                    <th class="py-3.5 px-3 text-center">Status</th>
                                    <th class="py-3.5 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-kalibrasi" class="divide-y divide-slate-100 text-sm">
                                <!-- Diisi oleh JS -->
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            <!-- =========================================================
           TAB 3: KEGIATAN TAMBAHAN
      ========================================================== -->
            <div id="tab-content-kegiatan" class="hidden space-y-5">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    <!-- Form Cepat Tambah Kegiatan -->
                    <div class="lg:col-span-5 bento-card p-5">
                        <h2 class="text-base font-extrabold text-bmkg-slate flex items-center gap-2 mb-4">
                            <i data-lucide="plus-circle" class="w-5 h-5 text-bmkg-green"></i>
                            Catat Kegiatan Baru
                        </h2>
                        <form onsubmit="submitActivity(event)" class="space-y-3.5">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Nama Kegiatan *</label>
                                <input id="act-name" type="text" required placeholder="Contoh: Pembersihan sangkar meteorologi" class="w-full rounded-xl border border-slate-200 bg-bmkg-canvas px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-bmkg-blue/30 focus:bg-white" />
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1">Tanggal *</label>
                                    <input id="act-date" type="date" required class="w-full rounded-xl border border-slate-200 bg-bmkg-canvas px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-bmkg-blue/30 focus:bg-white" />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1">Petugas</label>
                                    <input id="act-pic" type="text" placeholder="Nama pelaksana" class="w-full rounded-xl border border-slate-200 bg-bmkg-canvas px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-bmkg-blue/30 focus:bg-white" />
                                </div>
                            </div>
                            <button type="submit" class="w-full py-2.5 rounded-xl bg-bmkg-green hover:bg-emerald-700 text-white text-sm font-bold transition shadow-sm inline-flex items-center justify-center gap-1.5">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                Simpan Kegiatan
                            </button>
                        </form>
                    </div>

                    <!-- Tabel Riwayat Kegiatan -->
                    <div class="lg:col-span-7 bento-card overflow-hidden">
                        <div class="bg-bmkg-slate px-5 py-3.5 text-white flex items-center justify-between">
                            <h2 class="text-sm sm:text-base font-extrabold uppercase tracking-wide flex items-center gap-2">
                                <i data-lucide="list-checks" class="w-4 h-4 text-sky-300"></i>
                                Riwayat Kegiatan
                            </h2>
                            <span id="act-count-label" class="text-xs font-bold bg-white/15 px-2.5 py-0.5 rounded-full">0 Kegiatan</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-100 border-b border-slate-200 text-[11px] font-bold text-slate-600 uppercase">
                                        <th class="py-3 px-3 text-center w-12">No</th>
                                        <th class="py-3 px-4">Nama Kegiatan</th>
                                        <th class="py-3 px-3 whitespace-nowrap">Tanggal</th>
                                        <th class="py-3 px-3">Petugas</th>
                                        <th class="py-3 px-2 text-center w-12"></th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-kegiatan" class="divide-y divide-slate-100 text-sm">
                                    <!-- Diisi oleh JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="pt-4 text-center sm:text-left flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
                <span><strong>SIMONAL</strong> &mdash; Sistem Monitoring Aloptama &amp; Kalibrasi (Stamet Kelas II Binaka)</span>
                <span>Penyimpanan aktif: <strong>localStorage</strong> per tanggal &amp; shift (siap disambungkan ke PHP + MySQL)</span>
            </footer>
        </div>
    </main>

    <!-- =========================================================
       BOTTOM NAVIGATION BAR (MOBILE)
  ========================================================== -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white border-t border-slate-200 px-3 py-2 flex items-center justify-around z-40">
        <button onclick="switchTab('monitoring')" id="mob-monitoring" class="flex flex-col items-center gap-0.5 text-bmkg-blue">
            <i data-lucide="clipboard-check" class="w-5 h-5"></i>
            <span class="text-[10px] font-bold">Monitoring</span>
        </button>
        <button onclick="switchTab('kalibrasi')" id="mob-kalibrasi" class="flex flex-col items-center gap-0.5 text-slate-400">
            <i data-lucide="shield-check" class="w-5 h-5"></i>
            <span class="text-[10px] font-semibold">Kalibrasi</span>
        </button>
        <button onclick="switchTab('kegiatan')" id="mob-kegiatan" class="flex flex-col items-center gap-0.5 text-slate-400">
            <i data-lucide="wrench" class="w-5 h-5"></i>
            <span class="text-[10px] font-semibold">Kegiatan</span>
        </button>
        <button onclick="openLoginModal()" class="flex flex-col items-center gap-0.5 text-rose-500">
            <i data-lucide="log-out" class="w-5 h-5"></i>
            <span class="text-[10px] font-semibold">Keluar</span>
        </button>
    </nav>

    <!-- =========================================================
       MODAL 1: UPDATE & RIWAYAT KALIBRASI (TANPA JATUH TEMPO)
  ========================================================== -->
    <div id="modal-cal" class="hidden fixed inset-0 z-50 items-center justify-center bg-bmkg-slate/60 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 max-w-2xl w-full max-h-[90vh] flex flex-col overflow-hidden">
            <div class="bg-bmkg-slate text-white px-6 py-4 flex items-center justify-between">
                <div>
                    <span id="cal-modal-cat" class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-bmkg-blue/60 text-sky-100">Aloptama</span>
                    <h3 id="cal-modal-title" class="text-lg font-extrabold mt-1">Update Kalibrasi Alat</h3>
                </div>
                <button onclick="closeCalModal()" class="text-slate-400 hover:text-white p-1.5 rounded-xl hover:bg-white/10">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto space-y-5">
                <form onsubmit="submitCalUpdate(event)" class="space-y-4 bg-bmkg-blueLight/40 border border-bmkg-blue/15 p-4 rounded-2xl">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Seri (S/N)</label>
                            <input id="cal-sn" type="text" placeholder="Contoh: VSL-2023-01" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Sertifikat *</label>
                            <input id="cal-cert" type="text" required placeholder="Contoh: SERT-BMKG/2026/001" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kalibrasi Terakhir *</label>
                            <input id="cal-last" type="date" required class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Instansi Pengkalibrasi *</label>
                            <input id="cal-agency" type="text" required placeholder="Lab Kalibrasi BMKG / BBMKG" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Koreksi Sensor</label>
                            <input id="cal-corr" type="text" placeholder="Contoh: +0.1 °C (Laik)" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Catatan</label>
                            <input id="cal-notes" type="text" placeholder="Keterangan tambahan..." class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm" />
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-1">
                        <button type="button" onclick="closeCalModal()" class="px-4 py-2 rounded-xl border border-slate-300 bg-white text-slate-700 text-xs sm:text-sm font-semibold">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-bmkg-blue hover:bg-bmkg-blueDark text-white text-xs sm:text-sm font-bold shadow-sm inline-flex items-center gap-1.5">
                            <i data-lucide="save" class="w-4 h-4"></i> Simpan Pembaruan
                        </button>
                    </div>
                </form>

                <div>
                    <h4 class="text-sm font-extrabold text-bmkg-slate mb-2.5 flex items-center gap-1.5">
                        <i data-lucide="history" class="w-4 h-4 text-slate-500"></i>
                        Riwayat Kalibrasi Sebelumnya
                    </h4>
                    <div id="cal-history-list" class="space-y-2"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================
       MODAL 2: + TAMBAH ALAT
  ========================================================== -->
    <div id="modal-add-tool" class="hidden fixed inset-0 z-50 items-center justify-center bg-bmkg-slate/60 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 max-w-md w-full overflow-hidden">
            <div class="bg-bmkg-slate text-white px-6 py-4 flex items-center justify-between">
                <h3 class="text-base font-extrabold flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5 text-sky-300"></i>
                    Tambah Peralatan Baru
                </h3>
                <button onclick="closeAddToolModal()" class="text-slate-400 hover:text-white p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form onsubmit="submitNewTool(event)" class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Kategori *</label>
                    <select id="add-cat" onchange="toggleAddSubWrap()" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-semibold">
                        <option value="digital">Aloptama Digital / Otomatis</option>
                        <option value="konvensional">Aloptama Konvensional</option>
                        <option value="pendukung">Perangkat Pendukung</option>
                    </select>
                </div>

                <div id="add-sub-wrap" class="hidden">
                    <label class="block text-xs font-bold text-slate-600 mb-1">Sub-Kelompok Pendukung</label>
                    <select id="add-sub" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-semibold">
                        <option value="Jaringan Komunikasi">Jaringan Komunikasi</option>
                        <option value="Listrik Cadangan">Listrik Cadangan</option>
                        <option value="Layanan Cuaca">Layanan Cuaca</option>
                        <option value="Tabung Gas">Tabung Gas</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Nama Peralatan *</label>
                    <input id="add-name" type="text" required placeholder="Contoh: Ceilometer / Actinograph / UPS" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm" />
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Status Awal</label>
                        <select id="add-status" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold">
                            <option value="Baik">Baik</option>
                            <option value="Gangguan">Gangguan</option>
                            <option value="Rusak">Rusak</option>
                        </select>
                    </div>
                    <div id="add-fisik-wrap">
                        <label class="block text-xs font-bold text-slate-600 mb-1">Kondisi Fisik</label>
                        <select id="add-fisik" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold">
                            <option value="Bersih">Bersih</option>
                            <option value="Kotor">Kotor</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeAddToolModal()" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-bmkg-blue hover:bg-bmkg-blueDark text-white text-sm font-bold shadow-sm">Simpan Alat</button>
                </div>
            </form>
        </div>
    </div>

    <!-- =========================================================
       MODAL 3: + PETUGAS
  ========================================================== -->
    <div id="modal-add-officer" class="hidden fixed inset-0 z-50 items-center justify-center bg-bmkg-slate/60 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 max-w-sm w-full overflow-hidden">
            <div class="bg-bmkg-green text-white px-6 py-4 flex items-center justify-between">
                <h3 class="text-base font-extrabold flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-5 h-5"></i>
                    Tambah Daftar Petugas
                </h3>
                <button onclick="closeAddOfficerModal()" class="text-white/80 hover:text-white p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form onsubmit="submitNewOfficer(event)" class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Nama Lengkap Petugas *</label>
                    <input id="new-officer-name" type="text" required placeholder="Contoh: Andi Wijaya, S.Tr" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm" />
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeAddOfficerModal()" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-bmkg-green hover:bg-emerald-700 text-white text-sm font-bold">Tambahkan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- =========================================================
       MODAL 4: KONFIRMASI RESET DATA CONTOH
  ========================================================== -->
    <div id="modal-reset" class="hidden fixed inset-0 z-50 items-center justify-center bg-bmkg-slate/60 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 max-w-sm w-full p-6 space-y-4">
            <div class="flex items-center gap-3 text-rose-600">
                <div class="p-2.5 rounded-2xl bg-rose-50">
                    <i data-lucide="rotate-ccw" class="w-6 h-6"></i>
                </div>
                <h3 class="text-base font-extrabold text-bmkg-slate">Reset Data Contoh?</h3>
            </div>
            <p class="text-xs text-slate-600 leading-relaxed">Data pada tanggal dan shift aktif saat ini (termasuk daftar alat contoh) akan dikembalikan ke pengaturan awal.</p>
            <div class="flex justify-end gap-2 pt-1">
                <button onclick="closeResetModal()" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-xs font-semibold">Batal</button>
                <button onclick="confirmResetData()" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold">Ya, Reset Data</button>
            </div>
        </div>
    </div>

    <!-- =========================================================
       MODAL 5: PREVIEW LOGIN PORTAL INTERNAL
  ========================================================== -->
    <div id="modal-login" class="hidden fixed inset-0 z-50 items-center justify-center bg-bmkg-slate/60 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-bmkg-blue text-white flex items-center justify-center font-extrabold text-xs">BMKG</div>
                    <div>
                        <h3 class="font-extrabold text-lg text-bmkg-slate">Portal Operasional</h3>
                        <p class="text-xs text-slate-500">Preview Halaman <code>portal/login.php</code></p>
                    </div>
                </div>
                <button onclick="closeLoginModal()" class="text-slate-400 hover:text-slate-600 p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form onsubmit="handlePreviewLogin(event)" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">NIP / Username</label>
                    <input type="text" required placeholder="Contoh: 199504122019021001" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-bmkg-blue/30" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi</label>
                    <input type="password" required placeholder="••••••••" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-bmkg-blue/30" />
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-bmkg-green hover:bg-emerald-700 text-white font-bold text-sm shadow-md transition">
                    Masuk ke Ruang Kerja (Simulasi)
                </button>
            </form>
        </div>
    </div>

    <!-- =========================================================
       JAVASCRIPT UTAMA (SIMONAL)
  ========================================================== -->
    <script>
        const KEY_OFFICERS = 'SIMONAL_BINAKA_OFFICERS_V7';
        const KEY_CAL = 'SIMONAL_BINAKA_CAL_V7';
        const KEY_ACTS = 'SIMONAL_BINAKA_ACTS_V7';

        const SHIFT_META = {
            pagi: {
                label: 'Pagi',
                fullLabel: 'Shift Pagi',
                hours: '06.30 – 13.00 WIB',
                pcr: '00.00 UTC',
                defaultOfficer1: 'Rizky Pratama, S.Tr',
                defaultOfficer2: 'Budi Santoso',
                defaultBar: 6,
                defaultReserve: 2,
                defaultGasContent: 'Ada'
            },
            siang: {
                label: 'Siang',
                fullLabel: 'Shift Siang',
                hours: '12.30 – 19.00 WIB',
                pcr: '09.00 UTC',
                defaultOfficer1: 'Siti Rahma, S.Tr',
                defaultOfficer2: '-',
                defaultBar: 5,
                defaultReserve: 2,
                defaultGasContent: 'Ada'
            }
        };

        let currentDate = getTodayStr();
        let currentShift = 'pagi';
        let officers = [];
        let calData = {};
        let activities = [];
        let state = null;
        let activeCalId = null;

        function getTodayStr() {
            return new Date().toISOString().split('T')[0];
        }

        function fmtDate(dateStr) {
            if (!dateStr) return '-';
            const parts = String(dateStr).split('-');
            if (parts.length !== 3) return dateStr;
            const m = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            return `${parts[2]} ${m[parseInt(parts[1], 10) - 1] || parts[1]} ${parts[0]}`;
        }

        function esc(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function shiftKey(d, s) {
            return `SIMONAL_BINAKA_SHIFT_V7_${d}_${s}`;
        }

        function showToast(msg, type = 'success') {
            const c = document.getElementById('toast-container');
            const cls = type === 'success' ? 'bg-bmkg-green text-white' : type === 'warn' ? 'bg-amber-500 text-white' : 'bg-bmkg-slate text-white';
            const el = document.createElement('div');
            el.className = `${cls} px-4 py-2.5 rounded-xl shadow-lg text-xs font-bold transition-all duration-300`;
            el.textContent = msg;
            c.appendChild(el);
            setTimeout(() => {
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 300);
            }, 2300);
        }

        function pillClass(val) {
            if (['Baik', 'Bersih', 'Terkirim', 'Ada'].includes(val)) return 'pill-green';
            if (['Gangguan', 'Kotor'].includes(val)) return 'pill-amber';
            if (['Rusak', 'Belum Terkirim', 'Kosong'].includes(val)) return 'pill-red';
            return 'pill-green';
        }

        // ---- DEFAULT DATA ----
        function createDefaultOfficers() {
            return ['Rizky Pratama, S.Tr', 'Budi Santoso', 'Siti Rahma, S.Tr', 'Fajar Hidayat', 'Dina Lestari'];
        }

        function createDefaultCalData() {
            return {
                'd1': {
                    sn: 'AWS-BNK-01',
                    cert: 'SERT-BMKG/2026/101',
                    last: '2026-08-15',
                    agency: 'Lab Kalibrasi BMKG Pusat',
                    corr: 'Sesuai toleransi WMO',
                    notes: '',
                    history: []
                },
                'd2': {
                    sn: 'AWOS-BNK-02',
                    cert: 'SERT-BMKG/2026/102',
                    last: '2026-07-10',
                    agency: 'Direktorat Instrumentasi BMKG',
                    corr: 'QNH ±0.04 hPa',
                    notes: '',
                    history: []
                },
                'd3': {
                    sn: 'RDR-CB-07',
                    cert: 'PM-RADAR/2026/Q3',
                    last: '2026-09-20',
                    agency: 'Tim Pemeliharaan Radar',
                    corr: 'Tx Power Normal',
                    notes: '',
                    history: []
                },
                'k1': {
                    sn: 'SM-2021-01',
                    cert: 'BMKG/INS/2026/011',
                    last: '2026-06-05',
                    agency: 'Tim Teknis Stamet Binaka',
                    corr: 'Ventilasi baik',
                    notes: '',
                    history: []
                },
                'k2': {
                    sn: 'TH-BB-4412',
                    cert: 'SERT-BBMKG/2026/018',
                    last: '2026-05-12',
                    agency: 'Lab Kalibrasi BBMKG',
                    corr: '-0.1 °C',
                    notes: '',
                    history: []
                },
                'k3': {
                    sn: 'TH-BK-4415',
                    cert: 'SERT-BBMKG/2026/019',
                    last: '2026-05-12',
                    agency: 'Lab Kalibrasi BBMKG',
                    corr: '0.0 °C',
                    notes: '',
                    history: []
                },
                'k4': {
                    sn: 'TMAX-8821',
                    cert: 'SERT-BBMKG/2026/020',
                    last: '2026-05-12',
                    agency: 'Lab Kalibrasi BBMKG',
                    corr: '+0.1 °C',
                    notes: '',
                    history: []
                },
                'k5': {
                    sn: 'TMIN-8829',
                    cert: 'SERT-BBMKG/2026/021',
                    last: '2026-05-12',
                    agency: 'Lab Kalibrasi BBMKG',
                    corr: '0.0 °C',
                    notes: '',
                    history: []
                },
                'k11': {
                    sn: 'HLM-7740',
                    cert: '',
                    last: '',
                    agency: '',
                    corr: '',
                    notes: 'Menunggu penggantian sifon',
                    history: []
                },
                'k12': {
                    sn: 'ANM-6631',
                    cert: 'SERT-BMKG/2026/012',
                    last: '2026-02-18',
                    agency: 'Wind Tunnel BMKG Pusat',
                    corr: '±0.2 m/s',
                    notes: '',
                    history: []
                },
                'k14': {
                    sn: 'PTB-99412',
                    cert: 'SERT-BMKG/2026/004',
                    last: '2026-03-04',
                    agency: 'Lab Kalibrasi BMKG Pusat',
                    corr: '-0.05 hPa',
                    notes: '',
                    history: []
                }
            };
        }

        function createDefaultShiftState(shiftName) {
            const m = SHIFT_META[shiftName];
            return {
                shift: shiftName,
                date: currentDate,
                officer1: m.defaultOfficer1,
                officer2: m.defaultOfficer2,
                fuelBar: m.defaultBar,
                fuelReserve: m.defaultReserve,
                gasContent: m.defaultGasContent, // 'Ada' | 'Kosong'
                digital: [{
                        id: 'd1',
                        name: 'AWS',
                        status: 'Baik',
                        fisik: 'Bersih',
                        jaringan: 'Baik',
                        pcr: '',
                        catatan: ''
                    },
                    {
                        id: 'd2',
                        name: 'AWOS',
                        status: 'Baik',
                        fisik: 'Bersih',
                        jaringan: 'Baik',
                        pcr: '',
                        catatan: ''
                    },
                    {
                        id: 'd3',
                        name: 'RADAR CUACA',
                        status: 'Baik',
                        fisik: 'Bersih',
                        jaringan: 'Baik',
                        pcr: 'Terkirim',
                        catatan: ''
                    }
                ],
                konvensional: [{
                        id: 'k1',
                        name: 'Sangkar Meteorologi',
                        status: 'Baik',
                        fisik: 'Kotor',
                        catatan: ''
                    },
                    {
                        id: 'k2',
                        name: 'Thermometer BB',
                        status: 'Baik',
                        fisik: 'Bersih',
                        catatan: ''
                    },
                    {
                        id: 'k3',
                        name: 'Thermometer BK',
                        status: 'Baik',
                        fisik: 'Bersih',
                        catatan: ''
                    },
                    {
                        id: 'k4',
                        name: 'Thermometer Max',
                        status: 'Baik',
                        fisik: 'Bersih',
                        catatan: ''
                    },
                    {
                        id: 'k5',
                        name: 'Thermometer Min',
                        status: 'Baik',
                        fisik: 'Bersih',
                        catatan: ''
                    },
                    {
                        id: 'k6',
                        name: 'Panci Penguapan',
                        status: 'Baik',
                        fisik: 'Kotor',
                        catatan: ''
                    },
                    {
                        id: 'k7',
                        name: 'Hook Gauge',
                        status: 'Baik',
                        fisik: 'Bersih',
                        catatan: ''
                    },
                    {
                        id: 'k8',
                        name: 'Thermometer Apung',
                        status: 'Baik',
                        fisik: 'Bersih',
                        catatan: ''
                    },
                    {
                        id: 'k9',
                        name: 'Campbell Stokes',
                        status: 'Baik',
                        fisik: 'Bersih',
                        catatan: ''
                    },
                    {
                        id: 'k10',
                        name: 'Penakar Hujan Obs',
                        status: 'Baik',
                        fisik: 'Bersih',
                        catatan: ''
                    },
                    {
                        id: 'k11',
                        name: 'Penakar Hujan Hellman',
                        status: 'Rusak',
                        fisik: 'Kotor',
                        catatan: 'Pelampung & sifon macet'
                    },
                    {
                        id: 'k12',
                        name: 'Anemometer',
                        status: 'Gangguan',
                        fisik: 'Kotor',
                        catatan: 'Display arah angin fluktuatif'
                    },
                    {
                        id: 'k13',
                        name: 'Optical Theodolite',
                        status: 'Baik',
                        fisik: 'Bersih',
                        catatan: ''
                    },
                    {
                        id: 'k14',
                        name: 'Barometer Digital',
                        status: 'Baik',
                        fisik: 'Bersih',
                        catatan: ''
                    },
                    {
                        id: 'k15',
                        name: 'Barograph',
                        status: 'Baik',
                        fisik: 'Bersih',
                        catatan: ''
                    }
                ],
                pendukung: [{
                        id: 'p1',
                        sub: 'Jaringan Komunikasi',
                        name: 'Telkomsat',
                        status: 'Baik',
                        catatan: ''
                    },
                    {
                        id: 'p2',
                        sub: 'Jaringan Komunikasi',
                        name: 'Indihome',
                        status: 'Baik',
                        catatan: ''
                    },
                    {
                        id: 'p3',
                        sub: 'Jaringan Komunikasi',
                        name: 'Radar',
                        status: 'Baik',
                        catatan: ''
                    },
                    {
                        id: 'p4',
                        sub: 'Listrik Cadangan',
                        name: 'Genset',
                        status: 'Baik',
                        catatan: 'Pemanasan rutin normal',
                        isGenset: true
                    },
                    {
                        id: 'p5',
                        sub: 'Layanan Cuaca',
                        name: 'Display Cuaca Bandara',
                        status: 'Baik',
                        catatan: ''
                    },
                    {
                        id: 'p6',
                        sub: 'Tabung Gas',
                        name: 'Tabung Gas',
                        status: 'Baik',
                        catatan: '',
                        isGas: true
                    }
                ]
            };
        }

        function createDefaultActivities() {
            return [{
                    id: 'a1',
                    name: 'Pengecekan mekanik sifon Penakar Hujan Hellman',
                    date: currentDate,
                    pic: 'Rizky Pratama, S.Tr'
                },
                {
                    id: 'a2',
                    name: 'Pemanasan rutin mesin Genset 15 menit',
                    date: currentDate,
                    pic: 'Budi Santoso'
                }
            ];
        }

        // ---- STORAGE HELPERS ----
        function loadGlobals() {
            try {
                officers = JSON.parse(localStorage.getItem(KEY_OFFICERS)) || createDefaultOfficers();
            } catch {
                officers = createDefaultOfficers();
            }
            try {
                calData = JSON.parse(localStorage.getItem(KEY_CAL)) || createDefaultCalData();
            } catch {
                calData = createDefaultCalData();
            }
            try {
                activities = JSON.parse(localStorage.getItem(KEY_ACTS)) || createDefaultActivities();
            } catch {
                activities = createDefaultActivities();
            }
        }

        function saveOfficers() {
            localStorage.setItem(KEY_OFFICERS, JSON.stringify(officers));
        }

        function saveCal() {
            localStorage.setItem(KEY_CAL, JSON.stringify(calData));
        }

        function saveActs() {
            localStorage.setItem(KEY_ACTS, JSON.stringify(activities));
        }

        function saveShiftState() {
            localStorage.setItem(shiftKey(currentDate, currentShift), JSON.stringify(state));
        }

        function loadShiftState(dateStr, shiftName) {
            currentDate = dateStr;
            currentShift = shiftName;
            try {
                const raw = localStorage.getItem(shiftKey(dateStr, shiftName));
                state = raw ? JSON.parse(raw) : createDefaultShiftState(shiftName);
            } catch {
                state = createDefaultShiftState(shiftName);
            }
            renderAll();
        }

        // ---- STATUS KALIBRASI (TANPA JATUH TEMPO) ----
        function getCalStatus(calObj) {
            if (!calObj || !calObj.cert || !calObj.last) {
                return {
                    code: 'NONE',
                    label: 'Belum Terkalibrasi',
                    cls: 'bg-slate-100 text-slate-600 border-slate-200'
                };
            }
            return {
                code: 'VALID',
                label: 'Terkalibrasi',
                cls: 'bg-bmkg-greenLight text-bmkg-green border-emerald-200'
            };
        }

        // ---- RENDER ALL ----
        function renderAll() {
            const m = SHIFT_META[currentShift];
            document.getElementById('input-date').value = currentDate;
            document.getElementById('header-date-label').textContent = fmtDate(currentDate);
            document.getElementById('header-shift-badge').textContent = m.fullLabel;
            document.getElementById('active-shift-hours').textContent = m.hours;
            document.getElementById('panel-shift-badge').textContent = m.label;
            document.getElementById('th-pcr-label').textContent = `Laporan PCR (${m.pcr})`;

            // Shift Toggle Buttons
            const bp = document.getElementById('shift-btn-pagi');
            const bs = document.getElementById('shift-btn-siang');
            if (currentShift === 'pagi') {
                bp.className = 'flex flex-col items-center justify-center p-2.5 rounded-2xl text-xs font-bold transition bg-bmkg-blue text-white shadow-sm';
                bs.className = 'flex flex-col items-center justify-center p-2.5 rounded-2xl text-xs font-bold transition bg-bmkg-canvas text-slate-600 hover:bg-bmkg-blueLight hover:text-bmkg-blue';
            } else {
                bs.className = 'flex flex-col items-center justify-center p-2.5 rounded-2xl text-xs font-bold transition bg-bmkg-blue text-white shadow-sm';
                bp.className = 'flex flex-col items-center justify-center p-2.5 rounded-2xl text-xs font-bold transition bg-bmkg-canvas text-slate-600 hover:bg-bmkg-blueLight hover:text-bmkg-blue';
            }

            renderOfficerDropdowns();
            renderKPIsAndBanner();
            renderMonitoringTables();
            renderCalibrationTable();
            renderActivitiesTable();
            lucide.createIcons();
        }

        function renderOfficerDropdowns() {
            const opts = [`<option value="-">- (Tidak ada yang shift)</option>`]
                .concat(officers.map(name => `<option value="${esc(name)}">${esc(name)}</option>`))
                .join('');
            const s1 = document.getElementById('select-officer1');
            const s2 = document.getElementById('select-officer2');
            s1.innerHTML = opts;
            s2.innerHTML = opts;
            s1.value = officers.includes(state.officer1) ? state.officer1 : '-';
            s2.value = officers.includes(state.officer2) ? state.officer2 : '-';
        }

        function renderKPIsAndBanner() {
            const all = [...state.digital, ...state.konvensional, ...state.pendukung];
            const total = all.length;
            const good = all.filter(i => i.status === 'Baik').length;
            const gangguanList = all.filter(i => i.status === 'Gangguan');
            const rusakList = all.filter(i => i.status === 'Rusak');
            const issues = [...gangguanList, ...rusakList];

            document.getElementById('kpi-total').textContent = total;
            document.getElementById('kpi-good').textContent = good;
            document.getElementById('kpi-good-pct').textContent = total ? `${Math.round((good / total) * 100)}%` : '0%';
            document.getElementById('kpi-issue-total').textContent = issues.length;
            document.getElementById('kpi-issue-breakdown').textContent = `${gangguanList.length} Gangguan • ${rusakList.length} Rusak`;

            // Fuel KPI
            const bar = Math.max(0, Math.min(8, Number(state.fuelBar ?? 0)));
            const pct = Math.round((bar / 8) * 100);
            const res = Math.max(0, Number(state.fuelReserve ?? 0));
            document.getElementById('kpi-fuel-pct').textContent = `${pct}%`;
            document.getElementById('kpi-fuel-bar').textContent = `${bar} / 8 Bar`;
            document.getElementById('kpi-fuel-reserve').textContent = `Cadangan: ${res} Drigen`;

            const prog = document.getElementById('kpi-fuel-progress');
            const flabel = document.getElementById('kpi-fuel-label');
            prog.style.width = `${pct}%`;
            if (pct <= 25) {
                prog.className = 'h-full bg-rose-600 rounded-full transition-all duration-300';
                flabel.textContent = bar === 0 ? 'Habis' : 'Kritis';
                flabel.className = 'text-rose-600 font-bold';
            } else if (pct <= 50) {
                prog.className = 'h-full bg-amber-500 rounded-full transition-all duration-300';
                flabel.textContent = 'Menipis';
                flabel.className = 'text-amber-600 font-bold';
            } else {
                prog.className = 'h-full bg-bmkg-green rounded-full transition-all duration-300';
                flabel.textContent = bar === 8 ? 'Penuh' : 'Aman';
                flabel.className = 'text-bmkg-green font-bold';
            }

            // Banner Daftar Peralatan Perlu Perhatian
            const banner = document.getElementById('attention-banner');
            if (!issues.length) {
                banner.classList.add('hidden');
                banner.classList.remove('flex');
            } else {
                banner.classList.remove('hidden');
                banner.classList.add('flex');
                const chips = issues.map(item => {
                    const isRusak = item.status === 'Rusak';
                    const cls = isRusak ? 'bg-red-600 text-white' : 'bg-amber-200 text-amber-900 border border-amber-400';
                    return `<span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full ${cls}">${esc(item.name)} <span class="opacity-80 text-[10px]">(${item.status})</span></span>`;
                }).join('');
                banner.innerHTML = `
          <div class="flex items-center gap-2 text-rose-700 shrink-0">
            <i data-lucide="alert-circle" class="w-5 h-5"></i>
            <span class="text-xs sm:text-sm font-extrabold">Daftar Peralatan Perlu Perhatian (${issues.length} Alat):</span>
          </div>
          <div class="flex flex-wrap gap-1.5">${chips}</div>
        `;
            }

            // Tab Badges
            const aloptama = [...state.digital, ...state.konvensional];
            const calibratedCount = aloptama.filter(i => getCalStatus(calData[i.id]).code === 'VALID').length;
            document.getElementById('badge-tab-kalibrasi').textContent = `${calibratedCount}/${aloptama.length}`;
            document.getElementById('badge-tab-kegiatan').textContent = activities.length;
        }

        function renderMonitoringTables() {
            const q = (document.getElementById('search-input').value || '').toLowerCase().trim();

            // ALOPTAMA
            document.getElementById('badge-count-aloptama').textContent = `${state.digital.length + state.konvensional.length} Alat`;
            let ha = '';

            // Bagian A: Digital / Otomatis
            const digFiltered = state.digital.filter(i => i.name.toLowerCase().includes(q));
            ha += `
        <tr class="bg-emerald-50/90 border-y border-emerald-200/80">
          <td colspan="7" class="py-2 px-4 text-xs font-extrabold uppercase tracking-wider text-bmkg-green">
            Bagian A — Aloptama Digital / Otomatis (${state.digital.length} Alat)
          </td>
        </tr>
      `;
            digFiltered.forEach((i, idx) => {
                const isRadar = i.name.toUpperCase().includes('RADAR');
                const pcrCell = isRadar ?
                    `<select onchange="updateField('digital','${i.id}','pcr',this)" class="pill-select ${pillClass(i.pcr || 'Terkirim')} w-full rounded-full py-1 px-3 text-xs font-bold cursor-pointer focus:outline-none">
               <option value="Terkirim" ${i.pcr === 'Terkirim' ? 'selected' : ''}>Terkirim</option>
               <option value="Belum Terkirim" ${i.pcr === 'Belum Terkirim' ? 'selected' : ''}>Belum Terkirim</option>
             </select>` :
                    ``; // Benar-benar kosong untuk AWS & AWOS

                ha += `
          <tr class="hover:bg-bmkg-canvas/60 transition">
            <td class="py-2.5 px-3 text-center font-bold text-slate-400 border-r border-slate-100">${idx + 1}</td>
            <td class="py-2.5 px-4 font-extrabold text-bmkg-slate border-r border-slate-100">${esc(i.name)}</td>
            <td class="py-2.5 px-3 border-r border-slate-100">
              <select onchange="updateField('digital','${i.id}','status',this)" class="pill-select ${pillClass(i.status)} w-full rounded-full py-1 px-3 text-xs font-bold cursor-pointer focus:outline-none">
                <option value="Baik" ${i.status === 'Baik' ? 'selected' : ''}>Baik</option>
                <option value="Gangguan" ${i.status === 'Gangguan' ? 'selected' : ''}>Gangguan</option>
                <option value="Rusak" ${i.status === 'Rusak' ? 'selected' : ''}>Rusak</option>
              </select>
            </td>
            <td class="py-2.5 px-3 border-r border-slate-100">
              <select onchange="updateField('digital','${i.id}','fisik',this)" class="pill-select ${pillClass(i.fisik)} w-full rounded-full py-1 px-3 text-xs font-bold cursor-pointer focus:outline-none">
                <option value="Bersih" ${i.fisik === 'Bersih' ? 'selected' : ''}>Bersih</option>
                <option value="Kotor" ${i.fisik === 'Kotor' ? 'selected' : ''}>Kotor</option>
              </select>
            </td>
            <td class="py-2.5 px-3 border-r border-slate-100">
              <select onchange="updateField('digital','${i.id}','jaringan',this)" class="pill-select ${pillClass(i.jaringan || 'Baik')} w-full rounded-full py-1 px-3 text-xs font-bold cursor-pointer focus:outline-none">
                <option value="Baik" ${i.jaringan === 'Baik' ? 'selected' : ''}>Baik</option>
                <option value="Gangguan" ${i.jaringan === 'Gangguan' ? 'selected' : ''}>Gangguan</option>
                <option value="Rusak" ${i.jaringan === 'Rusak' ? 'selected' : ''}>Rusak</option>
              </select>
            </td>
            <td class="py-2.5 px-3 border-r border-slate-100 text-center">${pcrCell}</td>
            <td class="py-2 px-3">
              <input type="text" value="${esc(i.catatan)}" oninput="updateNote('digital','${i.id}',this.value)" placeholder="Catatan..." class="w-full rounded-lg border border-transparent focus:border-bmkg-blue/40 bg-slate-50 focus:bg-white px-2.5 py-1.5 text-xs focus:outline-none" />
            </td>
          </tr>
        `;
            });

            // Bagian B: Konvensional (colspan="3" menggabungkan Jaringan, PCR & Catatan)
            const konvFiltered = state.konvensional.filter(i => i.name.toLowerCase().includes(q));
            ha += `
        <tr class="bg-bmkg-blueLight/80 border-y border-bmkg-blue/20">
          <td colspan="4" class="py-2 px-4 text-xs font-extrabold uppercase tracking-wider text-bmkg-blue">
            Bagian B — Aloptama Konvensional (${state.konvensional.length} Alat)
          </td>
          <td colspan="3" class="py-2 px-4 text-[11px] font-bold uppercase tracking-wider text-bmkg-blue/80">
            Catatan Kondisi &amp; Tindak Lanjut
          </td>
        </tr>
      `;
            konvFiltered.forEach((i, idx) => {
                ha += `
          <tr class="hover:bg-bmkg-canvas/60 transition">
            <td class="py-2.5 px-3 text-center font-bold text-slate-400 border-r border-slate-100">${idx + 1}</td>
            <td class="py-2.5 px-4 font-bold text-bmkg-slate border-r border-slate-100">${esc(i.name)}</td>
            <td class="py-2.5 px-3 border-r border-slate-100">
              <select onchange="updateField('konvensional','${i.id}','status',this)" class="pill-select ${pillClass(i.status)} w-full rounded-full py-1 px-3 text-xs font-bold cursor-pointer focus:outline-none">
                <option value="Baik" ${i.status === 'Baik' ? 'selected' : ''}>Baik</option>
                <option value="Gangguan" ${i.status === 'Gangguan' ? 'selected' : ''}>Gangguan</option>
                <option value="Rusak" ${i.status === 'Rusak' ? 'selected' : ''}>Rusak</option>
              </select>
            </td>
            <td class="py-2.5 px-3 border-r border-slate-100">
              <select onchange="updateField('konvensional','${i.id}','fisik',this)" class="pill-select ${pillClass(i.fisik)} w-full rounded-full py-1 px-3 text-xs font-bold cursor-pointer focus:outline-none">
                <option value="Bersih" ${i.fisik === 'Bersih' ? 'selected' : ''}>Bersih</option>
                <option value="Kotor" ${i.fisik === 'Kotor' ? 'selected' : ''}>Kotor</option>
              </select>
            </td>
            <td colspan="3" class="py-2 px-3">
              <input type="text" value="${esc(i.catatan)}" oninput="updateNote('konvensional','${i.id}',this.value)" placeholder="Ketik catatan kondisi alat..." class="w-full rounded-lg border border-transparent focus:border-bmkg-blue/40 bg-slate-50 focus:bg-white px-3 py-1.5 text-xs focus:outline-none" />
            </td>
          </tr>
        `;
            });

            document.getElementById('tbody-aloptama').innerHTML = ha;

            // PERANGKAT PENDUKUNG
            document.getElementById('badge-count-pendukung').textContent = `${state.pendukung.length} Unit`;
            const subs = ['Jaringan Komunikasi', 'Listrik Cadangan', 'Layanan Cuaca', 'Tabung Gas'];
            let hp = '';
            let gn = 1;
            subs.forEach(sub => {
                const items = state.pendukung.filter(i => i.sub === sub && (i.name.toLowerCase().includes(q) || sub.toLowerCase().includes(q)));
                if (!items.length) return;
                hp += `
          <tr class="bg-amber-200/75 border-y border-amber-300/90">
            <td class="py-2 px-3 text-center font-extrabold text-amber-950 border-r border-amber-300/80">${gn}</td>
            <td colspan="4" class="py-2 px-4 text-xs sm:text-sm font-extrabold text-amber-950">${esc(sub)}</td>
          </tr>
        `;
                items.forEach(i => {
                    hp += `
            <tr class="hover:bg-bmkg-canvas/60 transition">
              <td class="py-2.5 px-3 border-r border-slate-100 bg-slate-50/40"></td>
              <td class="py-2.5 px-4 font-bold text-bmkg-slate border-r border-slate-100 pl-6">- ${esc(i.name)}</td>
              <td class="py-2.5 px-3 border-r border-slate-100">
                <select onchange="updateField('pendukung','${i.id}','status',this)" class="pill-select ${pillClass(i.status)} w-full rounded-full py-1 px-3 text-xs font-bold cursor-pointer focus:outline-none">
                  <option value="Baik" ${i.status === 'Baik' ? 'selected' : ''}>Baik</option>
                  <option value="Gangguan" ${i.status === 'Gangguan' ? 'selected' : ''}>Gangguan</option>
                  <option value="Rusak" ${i.status === 'Rusak' ? 'selected' : ''}>Rusak</option>
                </select>
              </td>
              <td class="py-2 px-3">
                <input type="text" value="${esc(i.catatan)}" oninput="updateNote('pendukung','${i.id}',this.value)" placeholder="Catatan..." class="w-full rounded-lg border border-transparent focus:border-bmkg-blue/40 bg-slate-50 focus:bg-white px-2.5 py-1.5 text-xs focus:outline-none" />
              </td>
              <td class="py-2 px-2 text-center">
                ${(i.isGenset || i.isGas) ? '' : `<button onclick="deleteTool('pendukung','${i.id}')" title="Hapus" class="text-slate-300 hover:text-rose-600 p-1"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button>`}
              </td>
            </tr>
          `;

                    // Panel Kontrol Level BBM Genset (0 - 8 Bar) & Cadangan (per Drigen)
                    if (i.isGenset) {
                        const bar = Math.max(0, Math.min(8, Number(state.fuelBar ?? 0)));
                        const pct = Math.round((bar / 8) * 100);
                        const res = Math.max(0, Number(state.fuelReserve ?? 0));
                        const statusText = bar === 0 ? 'Habis' : pct <= 25 ? 'Kritis' : pct <= 50 ? 'Menipis' : bar === 8 ? 'Penuh' : 'Aman';
                        const badgeCls = bar === 0 || pct <= 25 ? 'bg-rose-100 text-rose-700' : pct <= 50 ? 'bg-amber-100 text-amber-800' : 'bg-bmkg-greenLight text-bmkg-green';

                        hp += `
              <tr class="bg-slate-50/90">
                <td class="py-3.5 px-3"></td>
                <td colspan="4" class="py-3.5 px-4 sm:pr-6">
                  <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-xs grid grid-cols-1 xl:grid-cols-2 gap-4">
                    <!-- Kolom Kiri: Level BBM Genset 0-8 Bar -->
                    <div class="space-y-2.5">
                      <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                          <i data-lucide="fuel" class="w-4 h-4 text-amber-600"></i>
                          <span class="text-xs font-extrabold text-bmkg-slate">Level Bahan Bakar Genset (0 – 8 Bar)</span>
                        </div>
                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full ${badgeCls}">${pct}% • ${statusText}</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <button type="button" onclick="adjustFuelBar(-1)" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-bmkg-slate font-extrabold flex items-center justify-center">-</button>
                        <input type="number" min="0" max="8" value="${bar}" onchange="setFuelBar(this.value)" class="w-14 text-center rounded-lg border border-slate-200 py-1 text-sm font-extrabold text-bmkg-slate" />
                        <span class="text-xs font-bold text-slate-500">Bar</span>
                        <button type="button" onclick="adjustFuelBar(1)" class="w-8 h-8 rounded-lg bg-bmkg-blue hover:bg-bmkg-blueDark text-white font-extrabold flex items-center justify-center">+</button>
                        <input type="range" min="0" max="8" step="1" value="${bar}" oninput="setFuelBar(this.value)" class="flex-1 accent-bmkg-blue cursor-pointer" />
                      </div>
                      <div class="flex justify-between text-[10px] font-semibold text-slate-400 px-1">
                        <span>0 (Habis)</span><span>2 (25%)</span><span>4 (50%)</span><span>6 (75%)</span><span>8 (Penuh)</span>
                      </div>
                    </div>

                    <!-- Kolom Kanan: Bahan Bakar Cadangan (per Drigen) -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 xl:border-l xl:border-slate-100 xl:pl-4">
                      <div>
                        <div class="text-xs font-extrabold text-bmkg-slate">Bahan Bakar Cadangan</div>
                        <div class="text-[11px] text-slate-500">Jumlah stok per Drigen</div>
                      </div>
                      <div class="flex items-center gap-2">
                        <button type="button" onclick="adjustReserve(-1)" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-bmkg-slate font-extrabold flex items-center justify-center">-</button>
                        <input type="number" min="0" value="${res}" onchange="setReserve(this.value)" class="w-16 text-center rounded-lg border border-slate-200 py-1 text-sm font-extrabold text-bmkg-slate" />
                        <span class="text-xs font-bold text-slate-500">Drigen</span>
                        <button type="button" onclick="adjustReserve(1)" class="w-8 h-8 rounded-lg bg-bmkg-blue hover:bg-bmkg-blueDark text-white font-extrabold flex items-center justify-center">+</button>
                      </div>
                    </div>
                  </div>
                </td>
              </tr>
            `;
                    }

                    // Panel Kontrol Tabung Gas: Isi Gas Hidrogen (Ada / Kosong)
                    if (i.isGas) {
                        const gasVal = state.gasContent === 'Kosong' ? 'Kosong' : 'Ada';
                        hp += `
              <tr class="bg-slate-50/90">
                <td class="py-3.5 px-3"></td>
                <td colspan="4" class="py-3.5 px-4 sm:pr-6">
                  <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                      <div class="w-9 h-9 rounded-xl bg-sky-50 text-bmkg-blue flex items-center justify-center shrink-0">
                        <i data-lucide="wind" class="w-5 h-5"></i>
                      </div>
                      <div>
                        <div class="text-xs font-extrabold text-bmkg-slate">Isi Gas Hidrogen</div>
                        <div class="text-[11px] text-slate-500">Ketersediaan isi pada tabung gas operasional</div>
                      </div>
                    </div>
                    <div class="flex items-center gap-2">
                      <select onchange="setGasContent(this)" class="pill-select ${pillClass(gasVal)} rounded-full py-1.5 px-4 text-xs font-bold cursor-pointer focus:outline-none min-w-[130px]">
                        <option value="Ada" ${gasVal === 'Ada' ? 'selected' : ''}>Ada</option>
                        <option value="Kosong" ${gasVal === 'Kosong' ? 'selected' : ''}>Kosong</option>
                      </select>
                    </div>
                  </div>
                </td>
              </tr>
            `;
                    }
                });
                gn++;
            });
            document.getElementById('tbody-pendukung').innerHTML = hp;
        }

        // ---- RENDER TAB 2: KALIBRASI (TANPA JATUH TEMPO) ----
        function renderCalibrationTable() {
            const cat = document.getElementById('cal-filter-cat').value;
            const stFilter = document.getElementById('cal-filter-status').value;
            const q = (document.getElementById('search-input').value || '').toLowerCase().trim();
            let list = [];
            if (cat === 'ALL' || cat === 'digital') list.push(...state.digital.map(i => ({
                ...i,
                catLabel: 'Digital',
                catKey: 'digital'
            })));
            if (cat === 'ALL' || cat === 'konvensional') list.push(...state.konvensional.map(i => ({
                ...i,
                catLabel: 'Konvensional',
                catKey: 'konvensional'
            })));

            list = list.filter(i => {
                if (q && !i.name.toLowerCase().includes(q)) return false;
                if (stFilter === 'ALL') return true;
                return getCalStatus(calData[i.id]).code === stFilter;
            });

            const tb = document.getElementById('tbody-kalibrasi');
            if (!list.length) {
                tb.innerHTML = `<tr><td colspan="9" class="py-8 text-center text-slate-400 text-xs">Tidak ada data alat yang sesuai filter.</td></tr>`;
                return;
            }

            tb.innerHTML = list.map((i, idx) => {
                const c = calData[i.id] || {};
                const st = getCalStatus(c);
                return `
          <tr class="hover:bg-bmkg-canvas/60 transition">
            <td class="py-3 px-3 text-center font-bold text-slate-400">${idx + 1}</td>
            <td class="py-3 px-4 font-extrabold text-bmkg-slate">${esc(i.name)}</td>
            <td class="py-3 px-3"><span class="text-xs font-bold px-2.5 py-0.5 rounded-full ${i.catKey === 'digital' ? 'bg-bmkg-greenLight text-bmkg-green' : 'bg-bmkg-blueLight text-bmkg-blue'}">${i.catLabel}</span></td>
            <td class="py-3 px-3 text-xs font-semibold text-slate-600">${esc(c.sn || '-')}</td>
            <td class="py-3 px-3 text-xs font-bold text-slate-700 whitespace-nowrap">${fmtDate(c.last)}</td>
            <td class="py-3 px-3 text-xs">
              <div class="font-bold text-bmkg-slate">${esc(c.agency || '-')}</div>
              <div class="text-[11px] text-slate-500">${esc(c.cert || '-')}</div>
            </td>
            <td class="py-3 px-3 text-xs font-semibold text-slate-700">${esc(c.corr || '-')}</td>
            <td class="py-3 px-3 text-center"><span class="inline-block text-xs font-bold px-2.5 py-1 rounded-full border whitespace-nowrap ${st.cls}">${st.label}</span></td>
            <td class="py-3 px-4 text-center">
              <button onclick="openCalModal('${i.id}')" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-bmkg-blue hover:bg-bmkg-blueDark text-white text-xs font-bold transition whitespace-nowrap">
                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i> Update / Riwayat
              </button>
            </td>
          </tr>
        `;
            }).join('');
            lucide.createIcons();
        }

        // ---- RENDER TAB 3: KEGIATAN ----
        function renderActivitiesTable() {
            document.getElementById('act-count-label').textContent = `${activities.length} Kegiatan`;
            const tb = document.getElementById('tbody-kegiatan');
            if (!activities.length) {
                tb.innerHTML = `<tr><td colspan="5" class="py-8 text-center text-slate-400 text-xs">Belum ada kegiatan tercatat.</td></tr>`;
                return;
            }
            tb.innerHTML = activities.map((a, idx) => `
        <tr class="hover:bg-bmkg-canvas/60 transition">
          <td class="py-3 px-3 text-center font-bold text-slate-400">${idx + 1}</td>
          <td class="py-3 px-4 font-bold text-bmkg-slate text-xs sm:text-sm">${esc(a.name)}</td>
          <td class="py-3 px-3 text-xs font-semibold text-slate-600 whitespace-nowrap">${fmtDate(a.date)}</td>
          <td class="py-3 px-3 text-xs font-medium text-slate-700">${esc(a.pic || '-')}</td>
          <td class="py-3 px-2 text-center">
            <button onclick="deleteActivity('${a.id}')" class="text-slate-300 hover:text-rose-600 p-1" title="Hapus">
              <i data-lucide="trash-2" class="w-4 h-4"></i>
            </button>
          </td>
        </tr>
      `).join('');
            lucide.createIcons();
        }

        // ---- INTERACTIONS ----
        function switchShift(s) {
            if (currentShift === s) return;
            loadShiftState(currentDate, s);
            showToast(`Beralih ke ${SHIFT_META[s].fullLabel}`, 'info');
        }

        function changeDate(d) {
            if (!d) return;
            loadShiftState(d, currentShift);
        }

        function setOfficer(slot, val) {
            if (slot === 1) state.officer1 = val;
            else state.officer2 = val;
            saveShiftState();
            showToast(`Petugas ${slot}: ${val}`, 'info');
        }

        function updateField(cat, id, field, sel) {
            const target = state[cat].find(i => i.id === id);
            if (!target) return;
            target[field] = sel.value;
            sel.className = `pill-select ${pillClass(sel.value)} w-full rounded-full py-1 px-3 text-xs font-bold cursor-pointer focus:outline-none`;
            saveShiftState();
            renderKPIsAndBanner();
            lucide.createIcons();
            showToast(`${target.name}: ${sel.value}`, 'info');
        }

        function updateNote(cat, id, val) {
            const target = state[cat].find(i => i.id === id);
            if (!target) return;
            target.catatan = val;
            saveShiftState();
        }

        function deleteTool(cat, id) {
            state[cat] = state[cat].filter(i => i.id !== id);
            saveShiftState();
            renderAll();
            showToast('Peralatan dihapus', 'info');
        }

        // Fuel & Gas Controls
        function setFuelBar(v) {
            let n = parseInt(v, 10);
            if (isNaN(n)) n = 0;
            state.fuelBar = Math.max(0, Math.min(8, n));
            saveShiftState();
            renderKPIsAndBanner();
            renderMonitoringTables();
            lucide.createIcons();
        }

        function adjustFuelBar(d) {
            setFuelBar(Number(state.fuelBar ?? 0) + d);
        }

        function setReserve(v) {
            let n = parseInt(v, 10);
            state.fuelReserve = isNaN(n) || n < 0 ? 0 : n;
            saveShiftState();
            renderKPIsAndBanner();
            renderMonitoringTables();
            lucide.createIcons();
        }

        function adjustReserve(d) {
            setReserve(Number(state.fuelReserve ?? 0) + d);
        }

        function setGasContent(sel) {
            state.gasContent = sel.value;
            sel.className = `pill-select ${pillClass(sel.value)} rounded-full py-1.5 px-4 text-xs font-bold cursor-pointer focus:outline-none min-w-[130px]`;
            saveShiftState();
            showToast(`Isi Gas Hidrogen: ${sel.value}`, sel.value === 'Ada' ? 'success' : 'warn');
        }

        function handleSearch() {
            renderMonitoringTables();
            renderCalibrationTable();
            lucide.createIcons();
        }

        // ---- TAB SWITCHING ----
        function switchTab(t) {
            ['monitoring', 'kalibrasi', 'kegiatan'].forEach(name => {
                document.getElementById(`tab-content-${name}`).classList.toggle('hidden', name !== t);
                const tb = document.getElementById(`tab-btn-${name}`);
                const sb = document.getElementById(`side-${name}`);
                const mb = document.getElementById(`mob-${name}`);
                if (name === t) {
                    tb.className = 'inline-flex items-center gap-2 px-4 py-2.5 rounded-t-2xl text-xs sm:text-sm font-bold transition bg-white text-bmkg-blue border-t border-x border-slate-200 shadow-xs';
                    if (sb) sb.classList.add('active');
                    if (mb) {
                        mb.classList.remove('text-slate-400');
                        mb.classList.add('text-bmkg-blue');
                    }
                } else {
                    tb.className = 'inline-flex items-center gap-2 px-4 py-2.5 rounded-t-2xl text-xs sm:text-sm font-bold transition text-slate-500 hover:text-bmkg-slate hover:bg-white/60';
                    if (sb) sb.classList.remove('active');
                    if (mb) {
                        mb.classList.remove('text-bmkg-blue');
                        mb.classList.add('text-slate-400');
                    }
                }
            });
            if (t === 'kalibrasi') renderCalibrationTable();
            if (t === 'kegiatan') renderActivitiesTable();
            lucide.createIcons();
        }

        // ---- MODAL KALIBRASI ----
        function findToolById(id) {
            let f = state.digital.find(i => i.id === id);
            if (f) return {
                item: f,
                cat: 'Aloptama Digital'
            };
            f = state.konvensional.find(i => i.id === id);
            if (f) return {
                item: f,
                cat: 'Aloptama Konvensional'
            };
            return null;
        }

        function openCalModal(id) {
            const res = findToolById(id);
            if (!res) return;
            activeCalId = id;
            const c = calData[id] || {};
            document.getElementById('cal-modal-cat').textContent = res.cat;
            document.getElementById('cal-modal-title').textContent = res.item.name;
            document.getElementById('cal-sn').value = c.sn || '';
            document.getElementById('cal-cert').value = c.cert || '';
            document.getElementById('cal-last').value = c.last || getTodayStr();
            document.getElementById('cal-agency').value = c.agency || '';
            document.getElementById('cal-corr').value = c.corr || '';
            document.getElementById('cal-notes').value = c.notes || '';

            const hist = c.history || [];
            document.getElementById('cal-history-list').innerHTML = hist.length ?
                hist.map(h => `
            <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
              <div>
                <strong class="text-bmkg-slate">${esc(h.cert)}</strong> — ${esc(h.agency)}
                <div class="text-slate-500">Koreksi: ${esc(h.corr || '-')} | ${esc(h.notes || '-')}</div>
              </div>
              <div class="text-right shrink-0 font-semibold text-slate-600">Tgl: ${fmtDate(h.last)}</div>
            </div>
          `).join('') :
                `<p class="text-xs text-slate-500 bg-slate-50 border border-slate-200 rounded-xl p-3">Belum ada riwayat sebelumnya. Saat Anda menyimpan pembaruan baru, data sertifikat lama akan otomatis tersimpan ke riwayat ini.</p>`;

            const m = document.getElementById('modal-cal');
            m.classList.remove('hidden');
            m.classList.add('flex');
            lucide.createIcons();
        }

        function closeCalModal() {
            const m = document.getElementById('modal-cal');
            m.classList.add('hidden');
            m.classList.remove('flex');
            activeCalId = null;
        }

        function submitCalUpdate(e) {
            e.preventDefault();
            if (!activeCalId) return;
            if (!calData[activeCalId]) calData[activeCalId] = {
                history: []
            };
            const c = calData[activeCalId];
            const newCert = document.getElementById('cal-cert').value.trim();
            const newLast = document.getElementById('cal-last').value;

            if (c.cert && (c.cert !== newCert || c.last !== newLast)) {
                if (!Array.isArray(c.history)) c.history = [];
                c.history.unshift({
                    cert: c.cert,
                    last: c.last,
                    agency: c.agency,
                    corr: c.corr,
                    notes: c.notes
                });
            }

            c.sn = document.getElementById('cal-sn').value.trim();
            c.cert = newCert;
            c.last = newLast;
            c.agency = document.getElementById('cal-agency').value.trim();
            c.corr = document.getElementById('cal-corr').value.trim();
            c.notes = document.getElementById('cal-notes').value.trim();

            saveCal();
            renderAll();
            closeCalModal();
            showToast('Data kalibrasi berhasil diperbarui!');
        }

        // ---- MODAL TAMBAH ALAT ----
        function openAddToolModal() {
            document.getElementById('add-name').value = '';
            toggleAddSubWrap();
            const m = document.getElementById('modal-add-tool');
            m.classList.remove('hidden');
            m.classList.add('flex');
            lucide.createIcons();
        }

        function closeAddToolModal() {
            const m = document.getElementById('modal-add-tool');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }

        function toggleAddSubWrap() {
            const cat = document.getElementById('add-cat').value;
            document.getElementById('add-sub-wrap').classList.toggle('hidden', cat !== 'pendukung');
            document.getElementById('add-fisik-wrap').classList.toggle('hidden', cat === 'pendukung');
        }

        function submitNewTool(e) {
            e.preventDefault();
            const cat = document.getElementById('add-cat').value;
            const name = document.getElementById('add-name').value.trim();
            const status = document.getElementById('add-status').value;
            const fisik = document.getElementById('add-fisik').value;
            if (!name) return;

            const id = cat[0] + '-' + Date.now();
            if (cat === 'digital') {
                state.digital.push({
                    id,
                    name,
                    status,
                    fisik,
                    jaringan: 'Baik',
                    pcr: '',
                    catatan: ''
                });
            } else if (cat === 'konvensional') {
                state.konvensional.push({
                    id,
                    name,
                    status,
                    fisik,
                    catatan: ''
                });
            } else {
                const sub = document.getElementById('add-sub').value;
                state.pendukung.push({
                    id,
                    sub,
                    name,
                    status,
                    catatan: ''
                });
            }
            saveShiftState();
            renderAll();
            closeAddToolModal();
            showToast(`Alat "${name}" berhasil ditambahkan!`);
        }

        // ---- MODAL TAMBAH PETUGAS ----
        function openAddOfficerModal() {
            document.getElementById('new-officer-name').value = '';
            const m = document.getElementById('modal-add-officer');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }

        function closeAddOfficerModal() {
            const m = document.getElementById('modal-add-officer');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }

        function submitNewOfficer(e) {
            e.preventDefault();
            const name = document.getElementById('new-officer-name').value.trim();
            if (!name) return;
            if (!officers.includes(name)) {
                officers.push(name);
                saveOfficers();
                renderOfficerDropdowns();
                showToast(`Petugas "${name}" ditambahkan!`);
            }
            closeAddOfficerModal();
        }

        // ---- KEGIATAN ----
        function submitActivity(e) {
            e.preventDefault();
            const name = document.getElementById('act-name').value.trim();
            const date = document.getElementById('act-date').value || currentDate;
            const pic = document.getElementById('act-pic').value.trim();
            if (!name) return;

            activities.unshift({
                id: 'a-' + Date.now(),
                name,
                date,
                pic
            });
            saveActs();
            document.getElementById('act-name').value = '';
            renderActivitiesTable();
            renderKPIsAndBanner();
            showToast('Kegiatan berhasil disimpan!');
        }

        function deleteActivity(id) {
            activities = activities.filter(a => a.id !== id);
            saveActs();
            renderActivitiesTable();
            renderKPIsAndBanner();
            showToast('Kegiatan dihapus', 'info');
        }

        // ---- MODAL RESET DATA ----
        function openResetModal() {
            const m = document.getElementById('modal-reset');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }

        function closeResetModal() {
            const m = document.getElementById('modal-reset');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }

        function confirmResetData() {
            state = createDefaultShiftState(currentShift);
            saveShiftState();
            renderAll();
            closeResetModal();
            showToast('Data contoh berhasil dikembalikan', 'info');
        }

        // ---- MODAL LOGIN PREVIEW ----
        function openLoginModal() {
            const m = document.getElementById('modal-login');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }

        function closeLoginModal() {
            const m = document.getElementById('modal-login');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }

        function handlePreviewLogin(e) {
            e.preventDefault();
            closeLoginModal();
            showToast('Simulasi login portal/login.php berhasil!', 'success');
        }

        // ---- INIT ----
        window.addEventListener('DOMContentLoaded', () => {
            loadGlobals();
            document.getElementById('act-date').value = currentDate;
            loadShiftState(currentDate, 'pagi');
            lucide.createIcons();
        });
    </script>
</html>
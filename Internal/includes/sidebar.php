<?php
$activeMenu = $activeMenu ?? 'logbook';
$baseUrl    = '/internal'; // Sesuaikan dengan nama folder di htdocs/www Anda

$navMenus = [
    'dashboard' => ['label' => 'Dashboard Operasional', 'icon' => 'layout-grid',  'url' => "$baseUrl/modules/dashboard/index.php"],
    'logbook'   => ['label' => 'Logbook Obs',           'icon' => 'clipboard-list','url' => "$baseUrl/modules/logbook/index.php"],
    'alat'      => ['label' => 'Status ALOPTAMA',       'icon' => 'file-check-2', 'url' => "$baseUrl/modules/teknisi/index.php"],
    'cms'       => ['label' => 'Upload Berita',         'icon' => 'building-2',   'url' => "$baseUrl/modules/cms/index.php"],
    'taf'       => ['label' => 'TAF Verifikator',       'icon' => 'newspaper',    'url' => "$baseUrl/modules/taf/index.php"],
];
?>
<aside class="hidden lg:flex flex-col items-center justify-between w-24 bg-white border-r border-slate-200/80 py-6 sticky top-0 h-screen z-30 shrink-0">
  <!-- Logo BMKG -->
  <a href="<?= $baseUrl ?>/modules/dashboard/index.php" class="flex flex-col items-center gap-1.5 group" title="BMKG - Stasiun Meteorologi Kelas II Binaka">
    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-bmkg-blue to-bmkg-green p-0.5 shadow-sm">
      <div class="w-full h-full bg-white rounded-[14px] flex items-center justify-center">
        <svg class="w-8 h-8" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="20" cy="20" r="17" stroke="#005596" stroke-width="2.5" />
          <path d="M7 22C11 17 15 27 20 21C25 15 29 25 33 19" stroke="#009B4C" stroke-width="2.5" stroke-linecap="round" />
          <path d="M9 15C13 12 17 18 20 14C23 10 27 16 31 13" stroke="#005596" stroke-width="2" stroke-linecap="round" />
          <circle cx="20" cy="28" r="2.5" fill="#009B4C" />
        </svg>
      </div>
    </div>
    <span class="text-[10px] font-extrabold tracking-wider text-bmkg-blue text-center leading-tight">STAMET<br />BINAKA</span>
  </a>

  <!-- Menu Navigasi Utama -->
  <nav class="flex flex-col items-center gap-3">
    <?php foreach ($navMenus as $key => $m): ?>
      <a href="<?= $m['url'] ?>"
         class="nav-item <?= $activeMenu === $key ? 'active' : '' ?> relative group w-12 h-12 rounded-2xl flex items-center justify-center text-slate-400 hover:bg-bmkg-blueLight hover:text-bmkg-blue transition-all">
        <i data-lucide="<?= $m['icon'] ?>" class="w-5 h-5"></i>
        <span class="pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity absolute left-16 bg-bmkg-slate text-white text-xs font-medium px-3 py-1.5 rounded-lg whitespace-nowrap shadow-lg z-50">
          <?= htmlspecialchars($m['label']) ?>
        </span>
      </a>
    <?php endforeach; ?>
  </nav>

  <!-- Tombol Logout -->
  <div class="flex flex-col items-center gap-2">
    <a href="<?= $baseUrl ?>/logout.php"
       class="relative group w-12 h-12 rounded-2xl bg-bmkg-greenLight text-bmkg-green hover:bg-bmkg-green hover:text-white flex items-center justify-center transition-all shadow-sm">
      <i data-lucide="log-out" class="w-5 h-5"></i>
      <span class="pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity absolute left-16 bg-bmkg-green text-white text-xs font-semibold px-3 py-1.5 rounded-lg whitespace-nowrap shadow-lg z-50">
        Log Out
      </span>
    </a>
    <span class="text-[10px] font-semibold text-slate-400">Keluar</span>
  </div>
</aside>
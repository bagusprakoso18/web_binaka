<?php
$headerTitle    = $headerTitle ?? 'PORTAL OPERASIONAL';
$headerSubtitle = $headerSubtitle ?? 'Stasiun Meteorologi Kelas II Binaka';
$namaUser       = $_SESSION['nama_lengkap'] ?? 'Sandro Bima';
$nipUser        = $_SESSION['nip'] ?? '199504122019021001';
$rolesUser      = $_SESSION['roles'] ?? ['OBSERVER'];

// Ambil inisial nama (misal: Sandro Bima -> SB)
$words   = explode(' ', trim($namaUser));
$inisial = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
?>
<header class="bg-white border-b border-slate-200 px-6 py-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
  <div>
    <h1 class="text-lg font-extrabold text-slate-900 tracking-tight"><?= htmlspecialchars($headerTitle) ?></h1>
    <p class="text-xs text-slate-500"><?= htmlspecialchars($headerSubtitle) ?></p>
  </div>

<!--  <div class="flex items-center gap-3">
    <div class="w-10 h-10 rounded-full bg-[#005596]/10 text-[#005596] flex items-center justify-center font-bold text-xs">
      <?= htmlspecialchars($inisial) ?>
    </div>
    <div class="leading-tight">
      <p class="text-xs font-bold text-slate-800"><?= htmlspecialchars($namaUser) ?></p>
      <div class="flex flex-wrap items-center gap-1.5 mt-0.5">
        <?php foreach ($rolesUser as $r): ?>
          <span class="text-[9px] font-bold bg-emerald-600 text-white px-1.5 py-0.5 rounded"><?= htmlspecialchars($r) ?></span>
        <?php endforeach; ?>
        <span class="text-[10px] text-slate-500">NIP: <?= htmlspecialchars($nipUser) ?></span>
      </div>
    </div>
  </div> -->
</header>
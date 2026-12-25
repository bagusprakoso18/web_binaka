<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/queries.php';

// Pengaman ekstra: saring 'Pagi Biru' jika query DELETE di database belum sempat dijalankan,
// lalu hitung ulang total & persentase progres agar akurat.
$items = array_values(array_filter(
  $items,
  fn($i) => strcasecmp(trim((string)$i['nama_item']), 'Pagi Biru') !== 0
));
$totalItems   = count($items);
$checkedItems = count(array_filter($items, fn($i) => (int)$i['is_checked'] === 1));
$progressPct  = $totalItems > 0 ? round(($checkedItems / $totalItems) * 100) : 0;

$pageTitle      = 'Log Book Observasi';
$activeMenu     = 'logbook';
$headerTitle    = 'LOG BOOK OBSERVASI HARIAN';
$headerSubtitle = 'Pencatatan & Verifikasi Checklist Shift Dinas Pagi, Siang, dan Malam';

include __DIR__ . '/../../includes/head.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col min-w-0">
  <?php include __DIR__ . '/../../includes/topbar.php'; ?>

  <main class="p-6 space-y-5 max-w-7xl w-full mx-auto">
    <?= showFlash() ?>

    <!-- BARIS FILTER TANGGAL, TAB SHIFT, & AKSI -->
    <section class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
      <!-- Tab 3 Shift -->
      <div class="flex items-center gap-2 bg-slate-100 p-1 rounded-xl w-fit">
        <?php
        $tabs = [
          'PAGI'  => ['label' => 'Dinas Pagi',  'icon' => 'sunrise'],
          'SIANG' => ['label' => 'Dinas Siang', 'icon' => 'sun'],
          'MALAM' => ['label' => 'Dinas Malam', 'icon' => 'moon'],
        ];
        foreach ($tabs as $key => $t):
          $isAct = $activeShift === $key ? 'active' : 'text-slate-600 hover:text-slate-900';
        ?>
          <a href="?tanggal=<?= urlencode($tanggal) ?>&shift=<?= $key ?>"
            class="tab-btn <?= $isAct ?> px-4 py-2 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
            <i data-lucide="<?= $t['icon'] ?>" class="w-3.5 h-3.5"></i> <?= $t['label'] ?>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- Kontrol Tanggal & Status -->
      <div class="flex flex-wrap items-center gap-3">
        <form method="GET" action="index.php" class="flex items-center gap-2">
          <input type="hidden" name="shift" value="<?= htmlspecialchars($activeShift) ?>" />
          <label class="text-xs font-semibold text-slate-600">Tanggal:</label>
          <input type="date" name="tanggal" value="<?= htmlspecialchars($tanggal) ?>" onchange="this.form.submit()"
            class="px-3 py-2 text-xs font-semibold rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0066B2]/30" />
        </form>

        <span class="text-[11px] font-bold px-3 py-1.5 rounded-full border <?= badgeStatusShift($statusShift) ?>">
          Status: <?= htmlspecialchars($statusShift) ?>
        </span>

        <button type="button" onclick="window.print()"
          class="px-3 py-2 text-xs font-semibold rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 flex items-center gap-1.5">
          <i data-lucide="printer" class="w-3.5 h-3.5"></i> Cetak
        </button>
      </div>
    </section>

    <!-- FORM UTAMA LOG BOOK -->
    <form action="store.php" method="POST" class="space-y-5">
      <input type="hidden" name="tanggal" value="<?= htmlspecialchars($tanggal) ?>" />
      <input type="hidden" name="shift" value="<?= htmlspecialchars($activeShift) ?>" />

      <!-- RINGKASAN PROGRES, PENANGGUNG JAWAB SHIFT, & 1 FORM PETUGAS VERIFIKATOR -->
      <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex items-center justify-between">
          <div>
            <p class="text-[11px] font-semibold text-slate-500">Shift Aktif</p>
            <p class="text-base font-extrabold text-slate-900 mt-0.5"><?= $shiftMeta[$activeShift]['title'] ?></p>
            <p class="text-[11px] text-slate-500"><?= $shiftMeta[$activeShift]['time'] ?></p>
          </div>
          <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#0066B2] flex items-center justify-center">
            <i data-lucide="clock" class="w-5 h-5"></i>
          </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
          <div class="flex items-center justify-between text-[11px] font-semibold mb-2">
            <span class="text-slate-500">Progres Checklist (TRUE)</span>
            <span id="progressText" class="text-emerald-700 font-bold">
              <?= $checkedItems ?> / <?= $totalItems ?> (<?= $progressPct ?>%)
            </span>
          </div>
          <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
            <div id="progressBar" class="h-full bg-emerald-500 rounded-full transition-all duration-300"
              style="width: <?= $progressPct ?>%"></div>
          </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
          <label class="block text-[11px] font-semibold text-slate-500 mb-1">Penanggung Jawab Shift</label>
          <select id="selectPetugasShift" name="petugas_id" onchange="syncPetugasItem()"
            class="w-full px-3 py-2 text-xs font-semibold rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0066B2]/30">
            <option value="" data-nama="">— Pilih Petugas —</option>
            <?php foreach ($daftarPegawai as $pgw): ?>
              <option value="<?= $pgw['id'] ?>"
                data-nama="<?= htmlspecialchars($pgw['nama_lengkap']) ?>"
                <?= (int)$petugasId === (int)$pgw['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($pgw['nama_lengkap'] . ($pgw['jabatan'] ? ' — ' . $pgw['jabatan'] : '')) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
          <label class="block text-[11px] font-semibold text-slate-500 mb-1">Petugas Verifikator</label>
          <select name="verifikator_id"
            class="w-full px-3 py-2 text-xs font-semibold rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0066B2]/30">
            <option value="">— Pilih Verifikator —</option>
            <?php foreach ($daftarPegawai as $pgw): ?>
              <option value="<?= $pgw['id'] ?>" <?= (int)$verifikatorId === (int)$pgw['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($pgw['nama_lengkap'] . ($pgw['jabatan'] ? ' — ' . $pgw['jabatan'] : '')) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </section>

      <!-- TABEL CHECKLIST + PANEL NOTA DINAS -->
      <section class="grid grid-cols-1 xl:grid-cols-12 gap-5">
        <!-- KIRI (8 Kolom): Tabel Checklist -->
        <div class="xl:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
          <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
              <i data-lucide="list-checks" class="w-4 h-4 text-[#0066B2]"></i>
              Daftar Item Observasi
            </h2>
            <span class="text-[11px] text-slate-400">Centang kolom status jika tugas sudah selesai</span>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
              <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                <tr>
                  <th class="py-3 px-4 font-bold w-10 text-center">#</th>
                  <th class="py-3 px-3 font-bold">Item Observasi</th>
                  <th class="py-3 px-3 font-bold w-56">Nilai / Keterangan</th>
                  <th class="py-3 px-4 font-bold w-28 text-center">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <?php if (empty($items)): ?>
                  <tr>
                    <td colspan="4" class="py-6 text-center text-slate-400">
                      Belum ada master item untuk shift ini di database.
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($items as $idx => $item):
                    $itemId        = (int)$item['item_id'];
                    $isChecked     = (int)$item['is_checked'] === 1;
                    $isItemPetugas = stripos($item['nama_item'], 'Petugas Dinas') === 0;
                    $isSinop       = stripos($item['nama_item'], 'Sinop') !== false;
                    $isLateSinop   = $isSinop && is_numeric($item['nilai']) && (float)$item['nilai'] > 15;
                    $rowCls        = $isChecked ? 'bg-emerald-50/40 hover:bg-emerald-50/70' : 'hover:bg-slate-50';
                  ?>
                    <tr class="obs-row <?= $rowCls ?> transition">
                      <td class="py-2.5 px-4 text-center font-semibold text-slate-400"><?= $idx + 1 ?></td>
                      <td class="py-2.5 px-3 font-semibold text-slate-800">
                        <?= htmlspecialchars($item['nama_item']) ?>
                        <?php if ($isItemPetugas): ?>
                          <span class="ml-1.5 text-[10px] font-medium text-[#0066B2] bg-sky-50 px-2 py-0.5 rounded-md">
                            Otomatis
                          </span>
                        <?php endif; ?>
                      </td>
                      <td class="py-2.5 px-3">
                        <?php if ($isItemPetugas): ?>
                          <input type="text"
                            name="nilai[<?= $itemId ?>]"
                            value="<?= htmlspecialchars($item['nilai']) ?>"
                            readonly
                            placeholder="Pilih Penanggung Jawab Shift di atas..."
                            class="input-petugas-dinas w-full px-2.5 py-1.5 text-xs font-semibold rounded-lg border border-slate-200 bg-slate-100 text-slate-700 cursor-not-allowed focus:outline-none" />
                        <?php elseif ($item['tipe_input'] === 'select'):
                          $opsi = array_map('trim', explode(',', (string)$item['opsi_select']));
                        ?>
                          <select name="nilai[<?= $itemId ?>]"
                            class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0066B2]/30">
                            <?php foreach ($opsi as $opt): ?>
                              <option value="<?= htmlspecialchars($opt) ?>" <?= $item['nilai'] === $opt ? 'selected' : '' ?>>
                                <?= htmlspecialchars($opt) ?>
                              </option>
                            <?php endforeach; ?>
                          </select>
                        <?php else: ?>
                          <input type="<?= $item['tipe_input'] === 'number' ? 'number' : 'text' ?>"
                            name="nilai[<?= $itemId ?>]"
                            value="<?= htmlspecialchars($item['nilai']) ?>"
                            placeholder="<?= $item['tipe_input'] === 'number' ? '00' : 'Isi keterangan...' ?>"
                            <?= $isSinop ? 'oninput="checkSinopDelay(this)"' : '' ?>
                            class="w-full px-2.5 py-1.5 text-xs rounded-lg border <?= $isLateSinop ? 'border-amber-400 bg-amber-50/60 text-amber-900 font-semibold' : 'border-slate-300' ?> focus:outline-none focus:ring-2 focus:ring-[#0066B2]/30 transition" />
                          <?php if ($isSinop): ?>
                            <p class="sinop-warning <?= $isLateSinop ? '' : 'hidden' ?> mt-1 text-[10px] font-semibold text-amber-700 flex items-center gap-1">
                              <i data-lucide="alert-triangle" class="w-3 h-3 shrink-0 text-amber-500"></i>
                              <span>Melebihi menit ke-15. Harap ke depannya lebih tepat waktu.</span>
                            </p>
                          <?php endif; ?>
                        <?php endif; ?>
                      </td>
                      <td class="py-2.5 px-4 text-center">
                        <label class="inline-flex items-center gap-1.5 cursor-pointer select-none">
                          <input type="checkbox"
                            name="checked[<?= $itemId ?>]"
                            value="1"
                            <?= $isChecked ? 'checked' : '' ?>
                            onchange="recalcProgress(this)"
                            class="obs-check <?= $isItemPetugas ? 'check-petugas-dinas' : '' ?> w-4 h-4 rounded accent-emerald-600 cursor-pointer" />
                          <span class="chk-label text-[10px] font-bold <?= $isChecked ? 'text-emerald-700' : 'text-slate-400' ?>">
                            <?= $isChecked ? 'TRUE' : 'FALSE' ?>
                          </span>
                        </label>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- KANAN (4 Kolom): Nota Dinas & Tombol Simpan -->
        <div class="xl:col-span-4 space-y-4">
          <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <h2 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
              <i data-lucide="file-text" class="w-4 h-4 text-amber-500"></i>
              Nota Dinas &amp; Serah Terima
            </h2>

            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1.5">Catatan Nota Dinas</label>
              <textarea name="nota_dinas" rows="6"
                placeholder="Tuliskan kendala peralatan, kondisi cuaca khusus, atau pesan serah terima ke shift berikutnya..."
                class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0066B2]/30"><?= htmlspecialchars($notaDinas) ?></textarea>
            </div>

            <div class="bg-slate-50 rounded-xl p-3 border border-slate-200/80 text-[11px] text-slate-600 space-y-1">
              <div class="flex justify-between">
                <span>Status saat ini:</span>
                <strong class="text-slate-800"><?= htmlspecialchars($statusShift) ?></strong>
              </div>
              <div class="flex justify-between">
                <span>Terakhir disimpan:</span>
                <strong><?= htmlspecialchars($lastUpdated) ?></strong>
              </div>
            </div>

            <div class="flex flex-col gap-2 pt-1">
              <button type="submit" name="status_simpan" value="SELESAI"
                class="w-full py-2.5 rounded-xl bg-[#0066B2] hover:bg-[#004f8c] text-white text-xs font-bold transition shadow-xs flex items-center justify-center gap-1.5 cursor-pointer">
                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                Simpan &amp; Tandai Shift Selesai
              </button>
              <button type="submit" name="status_simpan" value="DRAFT"
                class="w-full py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold transition flex items-center justify-center gap-1.5 cursor-pointer">
                <i data-lucide="save" class="w-4 h-4"></i>
                Simpan sebagai Draft
              </button>
            </div>
          </div>

          <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 text-[11px] text-emerald-800 space-y-1">
            <p class="font-bold flex items-center gap-1.5">
              <i data-lucide="info" class="w-3.5 h-3.5"></i> Panduan Pengisian
            </p>
            <p>Untuk kolom angka seperti <strong>Sinop</strong>, <strong>Metar</strong>, atau <strong>WXREV</strong>, isi dengan dua digit (misal: <code>09</code>, <code>12</code>, <code>00</code>). Pastikan kotak centang diubah ke <strong>TRUE</strong> setelah data terkirim.</p>
          </div>
        </div>
      </section>
    </form>
  </main>
</div>

<script>
  function recalcProgress(checkbox) {
    const row = checkbox.closest('.obs-row');
    const lbl = row.querySelector('.chk-label');

    if (checkbox.checked) {
      row.classList.add('bg-emerald-50/40');
      lbl.textContent = 'TRUE';
      lbl.className = 'chk-label text-[10px] font-bold text-emerald-700';
    } else {
      row.classList.remove('bg-emerald-50/40');
      lbl.textContent = 'FALSE';
      lbl.className = 'chk-label text-[10px] font-bold text-slate-400';
    }

    const all = document.querySelectorAll('.obs-check');
    const done = document.querySelectorAll('.obs-check:checked').length;
    const total = all.length;
    const pct = total > 0 ? Math.round((done / total) * 100) : 0;

    document.getElementById('progressText').textContent = `${done} / ${total} (${pct}%)`;
    document.getElementById('progressBar').style.width = `${pct}%`;
  }

  function syncPetugasItem() {
    const sel = document.getElementById('selectPetugasShift');
    if (!sel) return;

    const opt = sel.options[sel.selectedIndex];
    const namaPegawai = opt ? (opt.getAttribute('data-nama') || '') : '';

    document.querySelectorAll('.input-petugas-dinas').forEach(inp => {
      inp.value = namaPegawai;
      const row = inp.closest('.obs-row');
      const chk = row ? row.querySelector('.check-petugas-dinas') : null;
      if (chk) {
        chk.checked = namaPegawai !== '';
        recalcProgress(chk);
      }
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    const inp = document.querySelector('.input-petugas-dinas');
    if (inp && inp.value.trim() === '') {
      syncPetugasItem();
    }
  });

  function checkSinopDelay(input) {
    const val = parseFloat(input.value);
    const warnEl = input.parentElement.querySelector('.sinop-warning');
    if (!warnEl) return;

    if (!isNaN(val) && val > 15) {
      warnEl.classList.remove('hidden');
      input.classList.remove('border-slate-300');
      input.classList.add('border-amber-400', 'bg-amber-50/60', 'text-amber-900', 'font-semibold');
    } else {
      warnEl.classList.add('hidden');
      input.classList.remove('border-amber-400', 'bg-amber-50/60', 'text-amber-900', 'font-semibold');
      input.classList.add('border-slate-300');
    }
  }
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
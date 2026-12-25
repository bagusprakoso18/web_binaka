<?php
$allowedShifts = ['PAGI', 'SIANG', 'MALAM'];
$activeShift   = strtoupper($_GET['shift'] ?? 'PAGI');
if (!in_array($activeShift, $allowedShifts, true)) {
    $activeShift = 'PAGI';
}

$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    $tanggal = date('Y-m-d');
}

$shiftMeta = [
    'PAGI'  => ['title' => 'DINAS PAGI',  'time' => '07:00 – 14:00 WIB'],
    'SIANG' => ['title' => 'DINAS SIANG', 'time' => '14:00 – 21:00 WIB'],
    'MALAM' => ['title' => 'DINAS MALAM', 'time' => '21:00 – 07:00 WIB'],
];

// 1. Ambil daftar pegawai aktif
$daftarPegawai = $pdo->query("
    SELECT id, nama_lengkap, jabatan
    FROM pegawai
    WHERE is_active = 1
    ORDER BY nama_lengkap ASC
")->fetchAll();

// 2. Ambil header logbook pada tanggal & shift terpilih
$stmtHeader = $pdo->prepare("
    SELECT * FROM logbook_obs_header
    WHERE tanggal = :tanggal AND shift = :shift
    LIMIT 1
");
$stmtHeader->execute([':tanggal' => $tanggal, ':shift' => $activeShift]);
$headerData = $stmtHeader->fetch();

$statusShift   = $headerData['status'] ?? 'DRAFT';
$notaDinas     = $headerData['nota_dinas'] ?? '';
$petugasId     = $headerData['petugas_id'] ?? ($_SESSION['pegawai_id'] ?? null);
$verifikatorId = $headerData['verifikator_id'] ?? null;
$lastUpdated   = !empty($headerData['updated_at'])
    ? date('H:i', strtotime($headerData['updated_at'])) . ' WIB'
    : 'Belum disimpan';

// 3. Ambil seluruh item master + nilai detailnya (LEFT JOIN)
$stmtItems = $pdo->prepare("
    SELECT
        m.id AS item_id,
        m.nama_item,
        m.tipe_input,
        m.opsi_select,
        COALESCE(d.nilai, '') AS nilai,
        COALESCE(d.is_checked, 0) AS is_checked
    FROM logbook_obs_master_item m
    LEFT JOIN logbook_obs_detail d
        ON d.item_id = m.id AND d.logbook_id = :logbook_id
    WHERE m.shift = :shift AND m.is_active = 1
    ORDER BY m.urutan ASC
");
$stmtItems->execute([
    ':logbook_id' => $headerData['id'] ?? 0,
    ':shift'      => $activeShift,
]);
$items = $stmtItems->fetchAll();

$totalItems   = count($items);
$checkedItems = count(array_filter($items, fn($i) => (int)$i['is_checked'] === 1));
$progressPct  = $totalItems > 0 ? round(($checkedItems / $totalItems) * 100) : 0;
<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$allowedShifts = ['PAGI', 'SIANG', 'MALAM'];
$shift         = strtoupper(trim($_POST['shift'] ?? 'PAGI'));
if (!in_array($shift, $allowedShifts, true)) {
    $shift = 'PAGI';
}

$tanggal = $_POST['tanggal'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    $tanggal = date('Y-m-d');
}

$notaDinas     = trim($_POST['nota_dinas'] ?? '');
$petugasId     = !empty($_POST['petugas_id']) ? (int) $_POST['petugas_id'] : null;
$verifikatorId = !empty($_POST['verifikator_id']) ? (int) $_POST['verifikator_id'] : null;
$statusSimpan  = ($_POST['status_simpan'] ?? 'DRAFT') === 'SELESAI' ? 'SELESAI' : 'DRAFT';

// Jika sudah dipilih verifikator & ditandai selesai, naikkan status ke TERVERIFIKASI
if ($statusSimpan === 'SELESAI' && $verifikatorId !== null) {
    $statusSimpan = 'TERVERIFIKASI';
}
$verifiedAt = $statusSimpan === 'TERVERIFIKASI' ? date('Y-m-d H:i:s') : null;

$nilaiInput   = $_POST['nilai'] ?? [];
$checkedInput = $_POST['checked'] ?? [];

try {
    $pdo->beginTransaction();

    // 1. Insert atau Update Header Shift
    $sqlHeader = "
        INSERT INTO logbook_obs_header
            (tanggal, shift, nota_dinas, status, petugas_id, verifikator_id, verified_at)
        VALUES
            (:tanggal, :shift, :nota_dinas, :status, :petugas_id, :verifikator_id, :verified_at)
        ON DUPLICATE KEY UPDATE
            id             = LAST_INSERT_ID(id),
            nota_dinas     = VALUES(nota_dinas),
            status         = VALUES(status),
            petugas_id     = VALUES(petugas_id),
            verifikator_id = VALUES(verifikator_id),
            verified_at    = COALESCE(VALUES(verified_at), verified_at)
    ";
    $stmtH = $pdo->prepare($sqlHeader);
    $stmtH->execute([
        ':tanggal'        => $tanggal,
        ':shift'          => $shift,
        ':nota_dinas'     => $notaDinas !== '' ? $notaDinas : null,
        ':status'         => $statusSimpan,
        ':petugas_id'     => $petugasId,
        ':verifikator_id' => $verifikatorId,
        ':verified_at'    => $verifiedAt,
    ]);

    $logbookId = (int) $pdo->lastInsertId();

    // Pengaman tambahan jika MySQL tidak mengembalikan lastInsertId saat tidak ada kolom yang berubah
    if ($logbookId === 0) {
        $stmtFind = $pdo->prepare("SELECT id FROM logbook_obs_header WHERE tanggal = :tanggal AND shift = :shift LIMIT 1");
        $stmtFind->execute([':tanggal' => $tanggal, ':shift' => $shift]);
        $logbookId = (int) $stmtFind->fetchColumn();
    }

    // 2. Ambil nama lengkap Penanggung Jawab Shift untuk sinkronisasi item "Petugas Dinas ..."
    $namaPetugasShift = '';
    if ($petugasId !== null) {
        $stmtPgw = $pdo->prepare("SELECT nama_lengkap FROM pegawai WHERE id = :id LIMIT 1");
        $stmtPgw->execute([':id' => $petugasId]);
        $namaPetugasShift = (string) ($stmtPgw->fetchColumn() ?: '');
    }

    // 3. Ambil seluruh master item aktif untuk shift ini (kecuali Pagi Biru)
    $stmtMaster = $pdo->prepare("
        SELECT id, nama_item
        FROM logbook_obs_master_item
        WHERE shift = :shift
          AND is_active = 1
          AND LOWER(TRIM(nama_item)) <> 'pagi biru'
        ORDER BY urutan ASC
    ");
    $stmtMaster->execute([':shift' => $shift]);
    $masterItems = $stmtMaster->fetchAll();

    // 4. Upsert setiap baris detail item & cek keterlambatan Sinop (> menit ke-15)
    $sqlDetail = "
        INSERT INTO logbook_obs_detail (logbook_id, item_id, nilai, is_checked)
        VALUES (:logbook_id, :item_id, :nilai, :is_checked)
        ON DUPLICATE KEY UPDATE
            nilai      = VALUES(nilai),
            is_checked = VALUES(is_checked)
    ";
    $stmtD = $pdo->prepare($sqlDetail);

    $lateSinopList = [];

    foreach ($masterItems as $mItem) {
        $itemId  = (int) $mItem['id'];
        $namaItm = (string) $mItem['nama_item'];

        // Sinkronisasi otomatis baris "Petugas Dinas Pagi/Siang/Malam"
        if (stripos($namaItm, 'Petugas Dinas') === 0) {
            $val = $namaPetugasShift;
            $chk = $namaPetugasShift !== '' ? 1 : 0;
        } else {
            $val = isset($nilaiInput[$itemId]) ? trim((string) $nilaiInput[$itemId]) : '';
            $chk = isset($checkedInput[$itemId]) ? 1 : 0;
        }

        // Catat peringatan jika item Sinop diisi angka > 15
        if (stripos($namaItm, 'Sinop') !== false && is_numeric($val) && (float) $val > 15) {
            $lateSinopList[] = "$namaItm (menit ke-$val)";
        }

        $stmtD->execute([
            ':logbook_id' => $logbookId,
            ':item_id'    => $itemId,
            ':nilai'      => $val,
            ':is_checked' => $chk,
        ]);
    }

    // 5. Commit transaksi (hanya dipanggil satu kali di dalam blok try)
    if ($pdo->inTransaction()) {
        $pdo->commit();
    }

    if (!empty($lateSinopList)) {
        $detailTelat = implode(', ', $lateSinopList);
        setFlash(
            'warning',
            "Log Book Dinas $shift ($tanggal) tersimpan ($statusSimpan). Perhatian: Pengiriman $detailTelat tercatat melebihi batas menit ke-15 — harap ke depannya lebih tepat waktu."
        );
    } else {
        setFlash('success', "Log Book Dinas $shift ($tanggal) berhasil disimpan dengan status $statusSimpan.");
    }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    setFlash('error', 'Gagal menyimpan Log Book: ' . $e->getMessage());
}

header('Location: index.php?tanggal=' . urlencode($tanggal) . '&shift=' . urlencode($shift));
exit;
<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$tanggal       = $_POST['tanggal'] ?? date('Y-m-d');
$shift         = strtoupper($_POST['shift'] ?? 'PAGI');
$notaDinas     = trim($_POST['nota_dinas'] ?? '');
$petugasId     = !empty($_POST['petugas_id']) ? (int)$_POST['petugas_id'] : null;
$verifikatorId = !empty($_POST['verifikator_id']) ? (int)$_POST['verifikator_id'] : null;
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

    $logbookId = (int)$pdo->lastInsertId();

    // 2. Ambil semua item_id resmi milik shift ini
    $stmtMaster = $pdo->prepare("
        SELECT id FROM logbook_obs_master_item
        WHERE shift = :shift AND is_active = 1
    ");
    $stmtMaster->execute([':shift' => $shift]);
    $masterIds = $stmtMaster->fetchAll(PDO::FETCH_COLUMN);

    // 3. Upsert setiap baris detail item
    $sqlDetail = "
        INSERT INTO logbook_obs_detail (logbook_id, item_id, nilai, is_checked)
        VALUES (:logbook_id, :item_id, :nilai, :is_checked)
        ON DUPLICATE KEY UPDATE
            nilai      = VALUES(nilai),
            is_checked = VALUES(is_checked)
    ";
    $stmtD = $pdo->prepare($sqlDetail);

    foreach ($masterIds as $itemId) {
        $val = isset($nilaiInput[$itemId]) ? trim((string)$nilaiInput[$itemId]) : '';
        $chk = isset($checkedInput[$itemId]) ? 1 : 0;

        $stmtD->execute([
            ':logbook_id' => $logbookId,
            ':item_id'    => (int)$itemId,
            ':nilai'      => $val,
            ':is_checked' => $chk,
        ]);
    }

    $pdo->commit();
    setFlash('success', "Log Book Dinas $shift ($tanggal) berhasil disimpan dengan status $statusSimpan.");
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    setFlash('error', 'Gagal menyimpan Log Book: ' . $e->getMessage());
}

header('Location: index.php?tanggal=' . urlencode($tanggal) . '&shift=' . urlencode($shift));
exit;
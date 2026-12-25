<?php
function setFlash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function showFlash(): string {
    if (empty($_SESSION['flash'])) return '';
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $cls = match ($f['type']) {
        'success' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'warning' => 'bg-amber-50 text-amber-800 border-amber-300',
        default   => 'bg-rose-50 text-rose-800 border-rose-200',
    };
    return '<div class="px-4 py-3 rounded-xl text-xs font-semibold border ' . $cls . '">'
        . htmlspecialchars($f['msg']) . '</div>';
}

function badgeStatusShift(string $status): string {
    return match ($status) {
        'SELESAI'       => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'TERVERIFIKASI' => 'bg-sky-100 text-sky-800 border-sky-200',
        default         => 'bg-amber-100 text-amber-800 border-amber-200',
    };
}
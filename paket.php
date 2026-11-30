<?php
/**
 * Paket layanan: daftar / tambah / ubah / aktif-nonaktif.
 *
 * TODO Anggota 2: hubungkan ke PaketController.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

$aksi = $_GET['aksi'] ?? 'index';
$pageTitle = 'Paket Layanan';
$paketList = [];
$paket = null;
$errors = [];
$old = [];

require __DIR__ . '/views/layouts/header.php';

if (in_array($aksi, ['tambah', 'ubah'], true)) {
    require __DIR__ . '/views/paket/form.php';
} else {
    require __DIR__ . '/views/paket/index.php';
}

require __DIR__ . '/views/layouts/footer.php';

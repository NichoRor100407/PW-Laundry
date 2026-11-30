<?php
/**
 * Pelanggan: daftar / tambah / ubah / hapus.
 *
 * TODO Anggota 2: hubungkan ke PelangganController.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

$aksi = $_GET['aksi'] ?? 'index';
$pageTitle = 'Pelanggan';
$pelangganList = [];
$pelanggan = null;
$keyword = trim((string) ($_GET['keyword'] ?? ''));
$errors = [];
$old = [];

require __DIR__ . '/views/layouts/header.php';

if (in_array($aksi, ['tambah', 'ubah'], true)) {
    require __DIR__ . '/views/pelanggan/form.php';
} else {
    require __DIR__ . '/views/pelanggan/index.php';
}

require __DIR__ . '/views/layouts/footer.php';

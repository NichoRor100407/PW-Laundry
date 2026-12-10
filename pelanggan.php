<?php
/**
 * Pelanggan: daftar / tambah / ubah / hapus.
 *
 * Entry file ini menghubungkan request ke PelangganController.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/controllers/PelangganController.php';

require_login();

$controller = new PelangganController(new Pelanggan());
$aksi = (string) ($_GET['aksi'] ?? 'index');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($aksi) {
        case 'simpan':
            $controller->simpan();
            break;

        case 'ubah':
            $controller->ubah();
            break;

        case 'hapus':
            $controller->hapus();
            break;

        default:
            redirect('pelanggan.php');
    }
}

if ($aksi === 'tambah' || $aksi === 'ubah') {
    $data = $controller->form();

    $pelanggan = $data['pelanggan'];
    $errors = $data['errors'];
    $old = $data['old'];
    $pageTitle = $aksi === 'ubah' ? 'Ubah Pelanggan' : 'Tambah Pelanggan';

    require __DIR__ . '/views/layouts/header.php';
    require __DIR__ . '/views/pelanggan/form.php';
    require __DIR__ . '/views/layouts/footer.php';
    exit;
}

$data = $controller->index();

$pelangganList = $data['pelangganList'];
$keyword = $data['keyword'];
$pageTitle = 'Pelanggan';

require __DIR__ . '/views/layouts/header.php';
require __DIR__ . '/views/pelanggan/index.php';
require __DIR__ . '/views/layouts/footer.php';

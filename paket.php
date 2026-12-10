<?php
/**
 * Paket layanan: daftar / tambah / ubah / aktif-nonaktif.
 *
 * Entry file ini menghubungkan request ke PaketController.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/controllers/PaketController.php';

require_login();

$controller = new PaketController(new PaketLayanan());
$aksi = (string) ($_GET['aksi'] ?? 'index');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($aksi) {
        case 'simpan':
            $controller->simpan();
            break;

        case 'ubah':
            $controller->ubah();
            break;

        case 'aktif':
            $controller->setAktif();
            break;

        default:
            redirect('paket.php');
    }
}

if ($aksi === 'tambah' || $aksi === 'ubah') {
    $data = $controller->form();

    $paket = $data['paket'];
    $errors = $data['errors'];
    $old = $data['old'];
    $pageTitle = $aksi === 'ubah' ? 'Ubah Paket' : 'Tambah Paket';

    require __DIR__ . '/views/layouts/header.php';
    require __DIR__ . '/views/paket/form.php';
    require __DIR__ . '/views/layouts/footer.php';
    exit;
}

$data = $controller->index();

$paketList = $data['paketList'];
$pageTitle = 'Paket Layanan';

require __DIR__ . '/views/layouts/header.php';
require __DIR__ . '/views/paket/index.php';
require __DIR__ . '/views/layouts/footer.php';

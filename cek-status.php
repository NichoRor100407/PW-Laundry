<?php
/**
 * Form publik cek status berdasarkan nomor nota.
 *
 * Entry file ini menghubungkan request ke StatusController::cek().
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/controllers/StatusController.php';

$controller = new StatusController(new OrderLaundry());
$data = $controller->cek();

$order = $data['order'];
$errors = $data['errors'];
$old = $data['old'];
$isPublic = true;
$pageTitle = 'Cek Status Cucian';

require __DIR__ . '/views/layouts/header.php';

if ($order !== null) {
    require __DIR__ . '/views/status/hasil.php';
} else {
    require __DIR__ . '/views/status/cek.php';
}

require __DIR__ . '/views/layouts/footer.php';

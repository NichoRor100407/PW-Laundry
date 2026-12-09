<?php
/**
 * Form order baru + kalkulator estimasi.
 *
 * Entry file ini menghubungkan request ke OrderController::create()/store().
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/controllers/OrderController.php';

require_login();

$controller = new OrderController(new OrderLaundry(), new Pelanggan(), new PaketLayanan());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->store();
}

$data = $controller->create();

$pelangganList = $data['pelangganList'];
$paketList = $data['paketList'];
$errors = $data['errors'];
$old = $data['old'];
$pageTitle = 'Order Baru';

require __DIR__ . '/views/layouts/header.php';
require __DIR__ . '/views/order/create.php';
require __DIR__ . '/views/layouts/footer.php';

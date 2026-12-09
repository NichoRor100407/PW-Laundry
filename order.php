<?php
/**
 * Daftar order + filter.
 *
 * Entry file ini menghubungkan request ke OrderController::index().
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/controllers/OrderController.php';

require_login();

$controller = new OrderController(new OrderLaundry(), new Pelanggan(), new PaketLayanan());
$data = $controller->index();

$orderList = $data['orderList'];
$filter = $data['filter'];
$keyword = $data['keyword'];
$pageTitle = 'Daftar Order';

require __DIR__ . '/views/layouts/header.php';
require __DIR__ . '/views/order/index.php';
require __DIR__ . '/views/layouts/footer.php';

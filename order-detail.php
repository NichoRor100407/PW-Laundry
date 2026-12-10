<?php
/**
 * Detail order + form update status.
 *
 * Entry file ini menghubungkan request ke OrderController::detail().
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/controllers/OrderController.php';

require_login();

$controller = new OrderController(new OrderLaundry(), new Pelanggan(), new PaketLayanan());
$data = $controller->detail();

$order = $data['order'];
$statusFlow = $data['statusFlow'];
$errors = $data['errors'];
$pageTitle = 'Detail Order';

require __DIR__ . '/views/layouts/header.php';
require __DIR__ . '/views/order/detail.php';
require __DIR__ . '/views/layouts/footer.php';

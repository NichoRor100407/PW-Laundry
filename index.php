<?php
/**
 * Dashboard admin.
 *
 * Entry file ini sengaja tipis: bootstrap -> controller -> view.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/controllers/DashboardController.php';

require_login();

$controller = new DashboardController(new OrderLaundry());
$data = $controller->index();

$ringkasan = $data['ringkasan'];
$tanggalPendapatan = $data['tanggal'];
$pageTitle = 'Dashboard';

require __DIR__ . '/views/layouts/header.php';
require __DIR__ . '/views/dashboard/index.php';
require __DIR__ . '/views/layouts/footer.php';

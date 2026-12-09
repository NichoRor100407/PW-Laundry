<?php
/**
 * Nota siap cetak.
 *
 * Entry file ini mencari order berdasarkan ?nomor= lalu merender nota.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/controllers/OrderController.php';

require_login();

$controller = new OrderController(new OrderLaundry(), new Pelanggan(), new PaketLayanan());
$data = $controller->nota();

$order = $data['order'];

require __DIR__ . '/views/nota/print.php';

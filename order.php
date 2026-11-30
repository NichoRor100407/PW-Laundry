<?php
/**
 * Daftar order + filter.
 *
 * TODO Anggota 2: hubungkan ke OrderController::index().
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

$pageTitle = 'Daftar Order';
$orderList = [];
$keyword = trim((string) ($_GET['keyword'] ?? ''));
$filter = [
    'status' => trim((string) ($_GET['status'] ?? '')),
];

require __DIR__ . '/views/layouts/header.php';
require __DIR__ . '/views/order/index.php';
require __DIR__ . '/views/layouts/footer.php';

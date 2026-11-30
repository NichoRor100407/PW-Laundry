<?php
/**
 * Form order baru + kalkulator estimasi.
 *
 * TODO Anggota 2: hubungkan ke OrderController::create()/store().
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

$pageTitle = 'Order Baru';
$pelangganList = [];
$paketList = [];
$errors = [];
$old = [];

require __DIR__ . '/views/layouts/header.php';
require __DIR__ . '/views/order/create.php';
require __DIR__ . '/views/layouts/footer.php';

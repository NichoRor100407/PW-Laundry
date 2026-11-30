<?php
/**
 * Detail order + form update status.
 *
 * TODO Anggota 2: hubungkan ke OrderController::detail().
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

$pageTitle = 'Detail Order';
$order = [];
$statusFlow = status_flow();
$errors = [];

require __DIR__ . '/views/layouts/header.php';
require __DIR__ . '/views/order/detail.php';
require __DIR__ . '/views/layouts/footer.php';

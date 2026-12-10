<?php
/**
 * Handler POST pembaruan status cucian.
 *
 * Entry file ini menghubungkan form update status ke
 * StatusController::perbarui().
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/controllers/StatusController.php';

require_login();

$controller = new StatusController(new OrderLaundry());
$controller->perbarui();

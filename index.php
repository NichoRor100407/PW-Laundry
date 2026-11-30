<?php
/**
 * Dashboard admin.
 *
 * Entry file ini sengaja tipis: bootstrap → controller → view.
 * TODO Anggota 2: muat DashboardController dan siapkan $ringkasan.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

$ringkasan = [];
$pageTitle = 'Dashboard';

require __DIR__ . '/views/layouts/header.php';
require __DIR__ . '/views/dashboard/index.php';
require __DIR__ . '/views/layouts/footer.php';

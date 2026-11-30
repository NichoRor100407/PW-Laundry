<?php
/**
 * Form publik cek status berdasarkan nomor nota.
 *
 * TODO Anggota 2: hubungkan ke StatusController::cek().
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

$isPublic = true;
$pageTitle = 'Cek Status Cucian';
$errors = [];
$old = [
    'nomor_nota' => trim((string) ($_GET['nomor_nota'] ?? '')),
];

require __DIR__ . '/views/layouts/header.php';
require __DIR__ . '/views/status/cek.php';
require __DIR__ . '/views/layouts/footer.php';

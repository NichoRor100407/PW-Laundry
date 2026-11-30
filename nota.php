<?php
/**
 * Nota siap cetak.
 *
 * TODO Anggota 2: cari order berdasarkan ?nomor= lalu kirim $order.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

$order = [];

require __DIR__ . '/views/nota/print.php';

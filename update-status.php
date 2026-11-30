<?php
/**
 * Handler POST pembaruan status cucian.
 *
 * TODO Anggota 2: hubungkan ke StatusController::perbarui().
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

http_response_code(501);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Belum Diimplementasikan</title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
    <main class="public-main">
        <div class="public-card">
            <h1>Handler belum diimplementasikan</h1>
            <p class="muted">
                Endpoint ini akan menghubungkan form update status ke
                <code>StatusController::perbarui()</code> (Anggota 2).
            </p>
            <a class="btn" href="<?= e(url('order.php')) ?>">Kembali ke daftar order</a>
        </div>
    </main>
</body>
</html>

<?php
/**
 * Layout header admin / publik.
 *
 * Variabel opsional:
 * - $pageTitle (string)
 * - $isPublic  (bool)
 */

if (!defined('APP_NAME')) {
    http_response_code(403);
    exit('Akses langsung tidak diizinkan.');
}

session_start_once();

$pageTitle = $pageTitle ?? APP_NAME;
$isPublic = $isPublic ?? false;
$pesanSukses = flash('success');
$pesanGagal = flash('error');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body class="<?= $isPublic ? 'is-public' : 'is-admin' ?>">
<?php if ($isPublic): ?>
    <header class="public-topbar no-print">
        <a class="brand" href="<?= e(url()) ?>"><?= e(APP_NAME) ?></a>
        <nav>
            <a href="<?= e(url('cek-status.php')) ?>">Cek Status</a>
        </nav>
    </header>
    <main class="public-main">
<?php else: ?>
    <div class="app-shell">
        <?php require __DIR__ . '/sidebar.php'; ?>
        <main class="app-main">
            <header class="topbar no-print">
                <h1><?= e($pageTitle) ?></h1>
                <a class="btn btn-primary" href="<?= e(url('order-baru.php')) ?>">+ Order Baru</a>
            </header>
<?php endif; ?>

<?php if ($pesanSukses !== null || $pesanGagal !== null): ?>
    <div class="no-print">
        <?php if ($pesanSukses !== null): ?>
            <div class="alert alert-success"><?= e($pesanSukses) ?></div>
        <?php endif; ?>
        <?php if ($pesanGagal !== null): ?>
            <div class="alert alert-danger"><?= e($pesanGagal) ?></div>
        <?php endif; ?>
    </div>
<?php endif; ?>

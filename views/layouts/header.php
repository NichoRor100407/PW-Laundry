<?php

if (!defined('APP_NAME')) {
    http_response_code(403);
    exit('Akses langsung tidak diizinkan.');
}

require_once __DIR__ . '/../../helpers/auth.php';

session_start_once();
$pageTitle = $pageTitle ?? APP_NAME;
$pageSubtitle = $pageSubtitle ?? '';
$isPublic = $isPublic ?? false;
$currentUser = auth_user();
$pesanSukses = flash('success');
$pesanGagal = flash('error');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#174b35">
    <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>?v=20261210c">
</head>
<body class="<?= $isPublic ? 'is-public' : 'is-admin' ?>">
<?php if ($isPublic): ?>
    <header class="public-topbar no-print">
        <a class="brand" href="<?= e(url()) ?>">
            <span class="brand-mark" aria-hidden="true">R</span>
            <span><?= e(APP_NAME) ?></span>
        </a>
        <nav><a href="<?= e(url('cek-status.php')) ?>">Cek status pesanan</a></nav>
    </header>
    <main class="public-main">
<?php else: ?>
    <div class="app-shell">
        <?php require __DIR__ . '/sidebar.php'; ?>
        <main class="app-main">
            <header class="topbar no-print">
                <div class="topbar-copy">
                    <h1><?= e($pageTitle) ?></h1>
                    <?php if ($pageSubtitle !== ''): ?>
                        <div class="topbar-subtitle"><?= e($pageSubtitle) ?></div>
                    <?php endif; ?>
                </div>
                <div class="topbar-actions">
                    <?php if ($currentUser !== null): ?>
                        <span class="user-chip" title="Login sebagai <?= e($currentUser['username']) ?>">
                            <span class="user-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr((string) $currentUser['username'], 0, 1))) ?></span>
                            <span><?= e($currentUser['username']) ?></span>
                        </span>
                        <a class="btn btn-sm btn-quiet" href="<?= e(url('reset-password.php')) ?>">Reset password</a>
                        <form method="post" action="<?= e(url('logout.php')) ?>" class="logout-form">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-quiet" type="submit">Keluar</button>
                        </form>
                    <?php endif; ?>
                    <a class="btn btn-primary" href="<?= e(url('order-baru.php')) ?>">＋ Order baru</a>
                </div>
            </header>
<?php endif; ?>

<?php if ($pesanSukses !== null || $pesanGagal !== null): ?>
    <div class="no-print" role="status" aria-live="polite">
        <?php if ($pesanSukses !== null): ?>
            <div class="alert alert-success"><?= e($pesanSukses) ?></div>
        <?php endif; ?>
        <?php if ($pesanGagal !== null): ?>
            <div class="alert alert-danger"><?= e($pesanGagal) ?></div>
        <?php endif; ?>
    </div>
<?php endif; ?>
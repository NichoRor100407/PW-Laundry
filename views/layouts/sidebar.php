<?php
if (!defined('APP_NAME')) {
    http_response_code(403);
    exit('Akses langsung tidak diizinkan.');
}

$current = basename($_SERVER['PHP_SELF'] ?? '');
$menu = [
    ['label' => 'Ringkasan', 'file' => 'index.php', 'symbol' => '⌂'],
    ['label' => 'Pelanggan', 'file' => 'pelanggan.php', 'symbol' => '♙'],
    ['label' => 'Paket layanan', 'file' => 'paket.php', 'symbol' => '▤'],
    ['label' => 'Daftar order', 'file' => 'order.php', 'symbol' => '▣'],
    ['label' => 'Order baru', 'file' => 'order-baru.php', 'symbol' => '＋'],
];
?>

<aside class="sidebar no-print">
    <a class="brand" href="<?= e(url('index.php')) ?>">
        <img
            src="<?= e(asset('img/logo.png')) ?>"
            alt=""
            class="brand-logo"
        >
        <span class="brand-name">RUNISI <small>LAUNDRY</small></span>
    </a>

    <div class="sidebar-caption">Menu utama</div>

    <nav aria-label="Navigasi utama">
        <?php foreach ($menu as $item): ?>
            <a href="<?= e(url($item['file'])) ?>"
               class="<?= $current === $item['file'] ? 'active' : '' ?>"
               <?= $current === $item['file'] ? 'aria-current="page"' : '' ?>>
                <span class="nav-symbol" aria-hidden="true"><?= e($item['symbol']) ?></span>
                <span><?= e($item['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-bottom">
        <a href="<?= e(url('cek-status.php')) ?>">Cek status pesanan</a>
    </div>
</aside>
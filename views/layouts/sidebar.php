<?php
/**
 * Sidebar admin.
 */

if (!defined('APP_NAME')) {
    http_response_code(403);
    exit('Akses langsung tidak diizinkan.');
}

$current = basename($_SERVER['PHP_SELF'] ?? '');

$menu = [
    ['label' => 'Dashboard', 'file' => 'index.php'],
    ['label' => 'Pelanggan', 'file' => 'pelanggan.php'],
    ['label' => 'Paket Layanan', 'file' => 'paket.php'],
    ['label' => 'Daftar Order', 'file' => 'order.php'],
    ['label' => 'Order Baru', 'file' => 'order-baru.php'],
];
?>
<aside class="sidebar no-print">
    <a class="brand" href="<?= e(url('index.php')) ?>"><?= e(APP_NAME) ?></a>

    <nav aria-label="Menu utama">
        <?php foreach ($menu as $item): ?>
            <a href="<?= e(url($item['file'])) ?>"
               class="<?= $current === $item['file'] ? 'active' : '' ?>">
                <?= e($item['label']) ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-footer">
        <a href="<?= e(url('cek-status.php')) ?>" target="_blank" rel="noopener">
            Halaman Cek Status ↗
        </a>
    </div>
</aside>

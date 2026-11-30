<?php
/**
 * Dashboard admin.
 * Variabel: $ringkasan (array) — disiapkan DashboardController.
 * Pemilik tampilan: Anggota 3.
 */
$ringkasan = $ringkasan ?? [];
?>
<div class="stats-grid">
    <article class="stat-card">
        <span>Order Hari Ini</span>
        <strong><?= e($ringkasan['order_hari_ini'] ?? '—') ?></strong>
    </article>
    <article class="stat-card">
        <span>Order Aktif</span>
        <strong><?= e($ringkasan['order_aktif'] ?? '—') ?></strong>
    </article>
    <article class="stat-card">
        <span>Pendapatan Bulan Ini</span>
        <strong><?= e(isset($ringkasan['pendapatan_bulan_ini']) ? rupiah($ringkasan['pendapatan_bulan_ini']) : '—') ?></strong>
    </article>
</div>

<section class="panel">
    <div class="panel-header">
        <h2>Order Terbaru</h2>
        <a class="btn btn-sm" href="<?= e(url('order.php')) ?>">Lihat semua</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nomor Nota</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($ringkasan['order_terbaru'])): ?>
                    <?php foreach ($ringkasan['order_terbaru'] as $order): ?>
                        <tr>
                            <td>
                                <a href="<?= e(url('order-detail.php?id=' . $order['id_order'])) ?>">
                                    <?= e($order['nomor_nota']) ?>
                                </a>
                            </td>
                            <td><?= e($order['nama_pelanggan']) ?></td>
                            <td><?= e(rupiah($order['total_biaya'])) ?></td>
                            <td>
                                <span class="<?= e(status_badge_class($order['status_cucian'])) ?>">
                                    <?= e(status_label($order['status_cucian'])) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="muted">Belum ada order. Mulai dengan membuat order baru.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

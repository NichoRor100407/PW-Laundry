<?php

$ringkasan = $ringkasan ?? [];
$orderTerbaru = $ringkasan['order_terbaru'] ?? [];
?>
<div class="page-heading">
    <div>
        <h2>Ringkasan operasional</h2>
        <p>Pantau aktivitas pesanan dan pemasukan laundry.</p>
    </div>
</div>

<section class="stats-grid" aria-label="Ringkasan">
    <article class="stat-card">
        <span class="stat-label">Order masuk hari ini</span>
        <strong class="stat-value"><?= e($ringkasan['order_hari_ini'] ?? '—') ?></strong>
        <span class="stat-foot">Jumlah pesanan baru</span>
    </article>
    <article class="stat-card">
        <span class="stat-label">Pesanan masih berjalan</span>
        <strong class="stat-value"><?= e($ringkasan['order_aktif'] ?? '—') ?></strong>
        <span class="stat-foot">Belum berstatus diambil</span>
    </article>
    <article class="stat-card">
        <span class="stat-label">Pendapatan bulan ini</span>
        <strong class="stat-value" style="font-size:22px">
            <?= e(isset($ringkasan['pendapatan_bulan_ini']) ? rupiah($ringkasan['pendapatan_bulan_ini']) : '—') ?>
        </strong>
        <span class="stat-foot">Akumulasi dari data order</span>
    </article>
</section>

<section class="panel">
    <div class="panel-header">
        <div>
            <h2>Pesanan terbaru</h2>
            <p class="panel-description">Lima transaksi terakhir yang tercatat.</p>
        </div>
        <a class="btn btn-sm" href="<?= e(url('order.php')) ?>">Lihat semua order →</a>
    </div>

    <?php if (!empty($orderTerbaru)): ?>
        <div class="table-wrap">
            <table>
                <thead><tr>
                    <th>Nomor nota</th><th>Pelanggan</th><th>Total transaksi</th><th>Status</th><th></th>
                </tr></thead>
                <tbody>
                <?php foreach ($orderTerbaru as $order): ?>
                    <tr>
                        <td class="nowrap">
                            <a class="table-primary" href="<?= e(url('order-detail.php?id=' . urlencode((string) ($order['id_order'] ?? '')))) ?>">
                                <?= e($order['nomor_nota'] ?? '-') ?>
                            </a>
                        </td>
                        <td><?= e($order['nama_pelanggan'] ?? '-') ?></td>
                        <td class="nowrap"><?= e(rupiah($order['total_biaya'] ?? 0)) ?></td>
                        <td><span class="<?= e(status_badge_class($order['status_cucian'] ?? 'menunggu')) ?>">
                            <?= e(status_label($order['status_cucian'] ?? 'menunggu')) ?>
                        </span></td>
                        <td><a class="btn btn-sm" href="<?= e(url('order-detail.php?id=' . urlencode((string) ($order['id_order'] ?? '')))) ?>">Detail</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">▣</div>
            <h3>Belum ada pesanan</h3>
            <p>Pesanan yang dibuat akan muncul di bagian ini.</p>
            <a class="btn btn-primary" href="<?= e(url('order-baru.php')) ?>">Buat order pertama</a>
        </div>
    <?php endif; ?>
</section>
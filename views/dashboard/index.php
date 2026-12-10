<?php

$ringkasan = $ringkasan ?? [];
$orderTerbaru = $ringkasan['order_terbaru'] ?? [];
$tanggalPendapatan = $tanggalPendapatan ?? $ringkasan['tanggal_pendapatan'] ?? date('Y-m-d');
$labelTanggal = date('d/m/Y', strtotime($tanggalPendapatan));
$pendapatanHarian = $ringkasan['pendapatan_harian'] ?? 0;
$orderTanggal = $ringkasan['order_tanggal'] ?? 0;
?>
<div class="page-heading page-heading-dashboard">
    <div>
        <h2>Ringkasan operasional</h2>
        <p>Pantau aktivitas pesanan dan pemasukan laundry.</p>
    </div>

    <form method="get" action="<?= e(url('index.php')) ?>" class="date-filter">
        <label for="tanggal">Pendapatan tanggal</label>
        <input type="date" id="tanggal" name="tanggal"
               value="<?= e($tanggalPendapatan) ?>" max="<?= e(date('Y-m-d')) ?>">
        <button class="btn btn-primary" type="submit">Tampilkan</button>
        <a class="btn" href="<?= e(url('index.php')) ?>">Hari ini</a>
    </form>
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
        <span class="stat-label">Pendapatan <?= e($labelTanggal) ?></span>
        <strong class="stat-value" style="font-size:22px"><?= e(rupiah($pendapatanHarian)) ?></strong>
        <span class="stat-foot">
            <?= e($orderTanggal) ?> order ·
            Bulan ini <?= e(rupiah($ringkasan['pendapatan_bulan_ini'] ?? 0)) ?>
        </span>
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
<?php

$orderList = $orderList ?? [];
$filter = $filter ?? [];
$keyword = $keyword ?? '';
?>
<div class="page-heading">
    <div><h2>Daftar pesanan</h2><p>Telusuri transaksi dan pantau progres pengerjaan.</p></div>
    <a class="btn btn-primary" href="<?= e(url('order-baru.php')) ?>">＋ Buat order</a>
</div>

<section class="panel">
    <form method="get" action="<?= e(url('order.php')) ?>" class="toolbar">
        <input class="field-search" type="search" name="keyword" value="<?= e($keyword) ?>"
               placeholder="Cari nomor nota atau nama pelanggan..." aria-label="Cari order">
        <select name="status" aria-label="Filter status">
            <option value="">Semua status</option>
            <?php foreach (status_flow() as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= ($filter['status'] ?? '') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn" type="submit">Terapkan</button>
        <?php if ($keyword !== '' || !empty($filter['status'])): ?><a class="btn btn-quiet" href="<?= e(url('order.php')) ?>">Reset</a><?php endif; ?>
    </form>

    <?php if (!empty($orderList)): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nomor nota</th><th>Pelanggan / paket</th><th>Kuantitas</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($orderList as $order): ?>
                    <?php $isKiloan = ($order['jenis'] ?? '') === 'kiloan'; ?>
                    <tr>
                        <td><span class="table-primary nowrap"><?= e($order['nomor_nota'] ?? '-') ?></span>
                            <span class="table-secondary"><?= e($order['tanggal_masuk'] ?? '') ?></span></td>
                        <td><?= e($order['nama_pelanggan'] ?? '-') ?><span class="table-secondary"><?= e($order['nama_paket'] ?? '-') ?></span></td>
                        <td class="nowrap"><?= e($isKiloan ? ($order['berat'] ?? 0) . ' kg' : ($order['jumlah_item'] ?? 0) . ' pcs') ?></td>
                        <td class="nowrap"><?= e(rupiah($order['total_biaya'] ?? 0)) ?></td>
                        <td><span class="<?= e(status_badge_class($order['status_cucian'] ?? 'menunggu')) ?>"><?= e(status_label($order['status_cucian'] ?? 'menunggu')) ?></span></td>
                        <td><div class="table-actions">
                            <a class="btn btn-sm" href="<?= e(url('order-detail.php?id=' . urlencode((string) ($order['id_order'] ?? '')))) ?>">Detail</a>
                            <a class="btn btn-sm" href="<?= e(url('nota.php?nomor=' . urlencode((string) ($order['nomor_nota'] ?? '')))) ?>" target="_blank" rel="noopener">Nota</a>
                        </div></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">▣</div>
            <h3><?= ($keyword !== '' || !empty($filter['status'])) ? 'Tidak ada pesanan yang cocok' : 'Belum ada transaksi' ?></h3>
            <p><?= ($keyword !== '' || !empty($filter['status'])) ? 'Ubah kata kunci atau filter status, lalu coba lagi.' : 'Pesanan baru akan tercatat dan dapat dipantau dari halaman ini.' ?></p>
            <?php if ($keyword !== '' || !empty($filter['status'])): ?>
                <a class="btn" href="<?= e(url('order.php')) ?>">Hapus filter</a>
            <?php else: ?>
                <a class="btn btn-primary" href="<?= e(url('order-baru.php')) ?>">Buat order pertama</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
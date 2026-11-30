<?php
/**
 * Daftar order.
 * Variabel: $orderList, $filter, $keyword.
 * Pemilik tampilan: Anggota 3.
 */
$orderList = $orderList ?? [];
$filter = $filter ?? [];
$keyword = $keyword ?? '';
?>
<section class="panel">
    <div class="panel-header">
        <h2>Daftar Order</h2>
        <a class="btn btn-primary" href="<?= e(url('order-baru.php')) ?>">+ Order Baru</a>
    </div>

    <form method="get" action="<?= e(url('order.php')) ?>" class="form-actions" style="margin-bottom:1rem;">
        <input type="search" name="keyword" value="<?= e($keyword) ?>"
               placeholder="Cari nomor nota / nama pelanggan" aria-label="Cari order">
        <select name="status" aria-label="Filter status">
            <option value="">Semua status</option>
            <?php foreach (status_flow() as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= ($filter['status'] ?? '') === $value ? 'selected' : '' ?>>
                    <?= e($label) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Filter</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nomor Nota</th>
                    <th>Pelanggan</th>
                    <th>Paket</th>
                    <th>Kuantitas</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($orderList)): ?>
                    <?php foreach ($orderList as $order): ?>
                        <tr>
                            <td><?= e($order['nomor_nota']) ?></td>
                            <td><?= e($order['nama_pelanggan']) ?></td>
                            <td><?= e($order['nama_paket']) ?></td>
                            <td>
                                <?= $order['jenis'] === 'kiloan'
                                    ? e($order['berat']) . ' kg'
                                    : e($order['jumlah_item']) . ' pcs' ?>
                            </td>
                            <td><?= e(rupiah($order['total_biaya'])) ?></td>
                            <td>
                                <span class="<?= e(status_badge_class($order['status_cucian'])) ?>">
                                    <?= e(status_label($order['status_cucian'])) ?>
                                </span>
                            </td>
                            <td>
                                <a class="btn btn-sm" href="<?= e(url('order-detail.php?id=' . $order['id_order'])) ?>">Detail</a>
                                <a class="btn btn-sm" href="<?= e(url('nota.php?nomor=' . urlencode($order['nomor_nota']))) ?>" target="_blank" rel="noopener">Nota</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="muted">Tidak ada order yang cocok.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

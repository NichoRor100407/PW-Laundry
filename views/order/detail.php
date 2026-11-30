<?php
/**
 * Detail order + pembaruan status.
 * Variabel: $order, $statusFlow, $errors.
 * Pemilik tampilan: Anggota 3.
 */
$order = $order ?? [];
$statusFlow = $statusFlow ?? status_flow();
$errors = $errors ?? [];
$alur = array_keys($statusFlow);
$posisiSekarang = array_search($order['status_cucian'] ?? 'menunggu', $alur, true);
$posisiSekarang = $posisiSekarang === false ? 0 : $posisiSekarang;
?>
<section class="panel">
    <div class="panel-header">
        <h2>Order <?= e($order['nomor_nota'] ?? '-') ?></h2>
        <div class="form-actions" style="margin:0;">
            <a class="btn btn-sm" href="<?= e(url('order.php')) ?>">← Daftar Order</a>
            <a class="btn btn-sm btn-primary" target="_blank" rel="noopener"
               href="<?= e(url('nota.php?nomor=' . urlencode($order['nomor_nota'] ?? ''))) ?>">Cetak Nota</a>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="table-wrap">
        <table>
            <tbody>
                <tr><th>Pelanggan</th><td><?= e($order['nama_pelanggan'] ?? '-') ?> — <?= e($order['no_hp'] ?? '-') ?></td></tr>
                <tr><th>Alamat</th><td><?= e($order['alamat'] ?? '-') ?></td></tr>
                <tr><th>Paket</th><td><?= e($order['nama_paket'] ?? '-') ?> (<?= e($order['jenis'] ?? '-') ?>)</td></tr>
                <tr>
                    <th>Kuantitas</th>
                    <td>
                        <?= ($order['jenis'] ?? '') === 'kiloan'
                            ? e($order['berat'] ?? 0) . ' kg'
                            : e($order['jumlah_item'] ?? 0) . ' pcs' ?>
                        × <?= e(rupiah($order['harga_satuan'] ?? 0)) ?>
                    </td>
                </tr>
                <tr><th>Total Biaya</th><td><strong><?= e(rupiah($order['total_biaya'] ?? 0)) ?></strong></td></tr>
                <tr><th>Tanggal Masuk</th><td><?= e($order['tanggal_masuk'] ?? '-') ?></td></tr>
                <tr><th>Estimasi Selesai</th><td><?= e($order['estimasi_selesai'] ?? '-') ?></td></tr>
                <tr><th>Catatan</th><td><?= e($order['catatan'] ?? '-') ?></td></tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <span class="<?= e(status_badge_class($order['status_cucian'] ?? 'menunggu')) ?>">
                            <?= e(status_label($order['status_cucian'] ?? 'menunggu')) ?>
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <h3 style="margin-top:1.5rem;">Tahapan Cucian</h3>
    <ol class="status-timeline">
        <?php foreach ($statusFlow as $value => $label): ?>
            <?php
            $posisi = array_search($value, $alur, true);
            $class = '';
            if ($posisi !== false && $posisi < $posisiSekarang) {
                $class = 'done';
            } elseif ($posisi === $posisiSekarang) {
                $class = 'current';
            }
            ?>
            <li class="<?= e($class) ?>"><?= e($label) ?></li>
        <?php endforeach; ?>
    </ol>

    <form method="post" action="<?= e(url('update-status.php')) ?>" class="form-actions" style="margin-top:1rem;">
        <?= csrf_field() ?>
        <input type="hidden" name="id_order" value="<?= e($order['id_order'] ?? '') ?>">
        <label for="status_cucian" class="muted">Ubah status:</label>
        <select id="status_cucian" name="status_cucian" required>
            <?php foreach ($statusFlow as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= ($order['status_cucian'] ?? '') === $value ? 'selected' : '' ?>>
                    <?= e($label) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">Simpan Status</button>
    </form>
</section>

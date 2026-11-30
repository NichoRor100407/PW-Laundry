<?php
/**
 * Hasil pencarian status.
 * Variabel: $order.
 * Pemilik tampilan: Anggota 3.
 */
$order = $order ?? [];
$alur = array_keys(status_flow());
$posisiSekarang = array_search($order['status_cucian'] ?? 'menunggu', $alur, true);
$posisiSekarang = $posisiSekarang === false ? 0 : $posisiSekarang;
?>
<section class="public-card">
    <h2>Status Pesanan</h2>
    <p class="muted">Nomor nota: <strong><?= e($order['nomor_nota'] ?? '-') ?></strong></p>

    <div class="table-wrap">
        <table>
            <tbody>
                <tr><th>Pelanggan</th><td><?= e($order['nama_pelanggan'] ?? '-') ?></td></tr>
                <tr><th>Paket</th><td><?= e($order['nama_paket'] ?? '-') ?></td></tr>
                <tr>
                    <th>Kuantitas</th>
                    <td>
                        <?= ($order['jenis'] ?? '') === 'kiloan'
                            ? e($order['berat'] ?? 0) . ' kg'
                            : e($order['jumlah_item'] ?? 0) . ' pcs' ?>
                    </td>
                </tr>
                <tr><th>Total</th><td><strong><?= e(rupiah($order['total_biaya'] ?? 0)) ?></strong></td></tr>
                <tr><th>Tanggal Masuk</th><td><?= e($order['tanggal_masuk'] ?? '-') ?></td></tr>
                <tr><th>Estimasi Selesai</th><td><?= e($order['estimasi_selesai'] ?? '-') ?></td></tr>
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
        <?php foreach (status_flow() as $value => $label): ?>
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

    <p style="margin-top:1.5rem;">
        <a class="btn" href="<?= e(url('cek-status.php')) ?>">← Cek Nota Lain</a>
    </p>
</section>

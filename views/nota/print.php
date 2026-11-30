<?php
/**
 * Nota siap cetak.
 * Variabel: $order.
 * Pemilik tampilan: Anggota 3.
 */
$order = $order ?? [];
$jenis = $order['jenis'] ?? '';
$kuantitas = $jenis === 'kiloan'
    ? ($order['berat'] ?? 0) . ' kg'
    : ($order['jumlah_item'] ?? 0) . ' pcs';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota <?= e($order['nomor_nota'] ?? '-') ?> — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body class="nota-page">
    <main class="nota">
        <div class="nota-header">
            <div>
                <h1><?= e(APP_NAME) ?></h1>
                <div class="muted">Laundry kiloan &amp; satuan</div>
                <div class="muted">Jl. Contoh No. 123, Bandung · 0812-0000-0000</div>
            </div>
            <div class="nota-meta">
                <strong>NOTA</strong><br>
                <?= e($order['nomor_nota'] ?? '-') ?><br>
                <?= e($order['tanggal_masuk'] ?? '-') ?>
            </div>
        </div>

        <table>
            <tbody>
                <tr><th>Pelanggan</th><td><?= e($order['nama_pelanggan'] ?? '-') ?></td></tr>
                <tr><th>No. HP</th><td><?= e($order['no_hp'] ?? '-') ?></td></tr>
                <tr><th>Paket</th><td><?= e($order['nama_paket'] ?? '-') ?> (<?= e($jenis) ?>)</td></tr>
                <tr><th>Kuantitas</th><td><?= e($kuantitas) ?></td></tr>
                <tr><th>Harga Satuan</th><td><?= e(rupiah($order['harga_satuan'] ?? 0)) ?></td></tr>
                <tr><th>Estimasi Selesai</th><td><?= e($order['estimasi_selesai'] ?? '-') ?></td></tr>
                <tr><th>Status</th><td><?= e(status_label($order['status_cucian'] ?? 'menunggu')) ?></td></tr>
                <tr><th>Catatan</th><td><?= e($order['catatan'] ?? '-') ?></td></tr>
            </tbody>
        </table>

        <div class="nota-total">
            Total: <?= e(rupiah($order['total_biaya'] ?? 0)) ?>
        </div>

        <p class="muted" style="margin-top:2rem;">
            Simpan nota ini dan gunakan nomor nota untuk mengecek status cucian.
            Terima kasih telah menggunakan layanan kami.
        </p>
    </main>

    <div class="nota-actions no-print">
        <a class="btn" href="<?= e(url('order.php')) ?>">Kembali</a>
        <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Nota</button>
    </div>
</body>
</html>

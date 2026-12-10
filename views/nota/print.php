<?php

$order = $order ?? [];
$jenis = $order['jenis'] ?? '';
$isKiloan = $jenis === 'kiloan';
$kuantitas = $isKiloan ? (($order['berat'] ?? 0) . ' kg') : (($order['jumlah_item'] ?? 0) . ' pcs');
$alamatToko = defined('STORE_ADDRESS') ? STORE_ADDRESS : '';
$teleponToko = defined('STORE_PHONE') ? STORE_PHONE : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota <?= e($order['nomor_nota'] ?? '-') ?> — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>?v=20261210d">
</head>
<body class="nota-page">
    <main class="nota">
        <header class="nota-header">
            <div>
                <div class="nota-brand">
                    <span class="brand-mark">R</span>
                    <div><h1><?= e(APP_NAME) ?></h1><span class="muted">Layanan laundry</span></div>
                </div>
                <?php if ($alamatToko !== '' || $teleponToko !== ''): ?>
                    <p class="muted" style="margin:12px 0 0;font-size:11px">
                        <?= e($alamatToko) ?><?= ($alamatToko !== '' && $teleponToko !== '') ? ' · ' : '' ?><?= e($teleponToko) ?>
                    </p>
                <?php endif; ?>
            </div>
            <div class="nota-meta">
                <strong>NOTA PESANAN</strong>
                <div><?= e($order['nomor_nota'] ?? '-') ?></div>
                <div class="muted"><?= e($order['tanggal_masuk'] ?? '-') ?></div>
            </div>
        </header>

        <section class="nota-section">
            <h2>Informasi pelanggan</h2>
            <table class="nota-table"><tbody>
                <tr><th>Nama</th><td><?= e($order['nama_pelanggan'] ?? '-') ?></td></tr>
                <tr><th>Nomor telepon</th><td><?= e($order['no_hp'] ?? '-') ?></td></tr>
                <tr><th>Alamat</th><td><?= e($order['alamat'] ?? '—') ?></td></tr>
            </tbody></table>
        </section>

        <section class="nota-section">
            <h2>Rincian layanan</h2>
            <table class="nota-table"><tbody>
                <tr><th>Paket</th><td><?= e($order['nama_paket'] ?? '-') ?> (<?= e(ucfirst($jenis)) ?>)</td></tr>
                <tr><th>Kuantitas</th><td><?= e($kuantitas) ?></td></tr>
                <tr><th>Harga per satuan</th><td><?= e(rupiah($order['harga_satuan'] ?? 0)) ?></td></tr>
                <tr><th>Estimasi selesai</th><td><?= e($order['estimasi_selesai'] ?? '-') ?></td></tr>
                <tr><th>Status saat ini</th><td><?= e(status_label($order['status_cucian'] ?? 'menunggu')) ?></td></tr>
                <tr><th>Catatan</th><td><?= e($order['catatan'] ?? '—') ?></td></tr>
            </tbody></table>
        </section>

        <div class="nota-total">
            <span>Total pembayaran</span>
            <strong><?= e(rupiah($order['total_biaya'] ?? 0)) ?></strong>
        </div>
        <p class="nota-thanks">Simpan nota ini untuk referensi transaksi dan gunakan nomor nota untuk mengecek status cucian. Terima kasih telah mempercayakan laundry Anda kepada kami.</p>
    </main>

    <div class="nota-actions no-print">
        <a class="btn" href="<?= e(url('order.php')) ?>">Kembali ke daftar order</a>
        <button class="btn btn-primary" type="button" onclick="window.print()">Cetak nota</button>
    </div>
</body>
</html>
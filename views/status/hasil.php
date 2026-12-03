<?php
$order = $order ?? [];
$alur = array_keys(status_flow());
$posisiSekarang = array_search($order['status_cucian'] ?? 'menunggu', $alur, true);
$posisiSekarang = $posisiSekarang === false ? 0 : $posisiSekarang;
$isKiloan = ($order['jenis'] ?? '') === 'kiloan';
?>
<div class="public-intro">
    <div class="empty-icon">✓</div>
    <h1>Informasi pesanan</h1>
    <p>Berikut perkembangan cucian berdasarkan nomor nota Anda.</p>
</div>
<section class="public-card">
    <div class="panel-header">
        <div><h2><?= e($order['nomor_nota'] ?? '-') ?></h2><p class="panel-description">Nomor referensi pesanan</p></div>
        <span class="<?= e(status_badge_class($order['status_cucian'] ?? 'menunggu')) ?>"><?= e(status_label($order['status_cucian'] ?? 'menunggu')) ?></span>
    </div>

    <div class="detail-grid">
        <div class="detail-item"><span>Nama pelanggan</span><strong><?= e($order['nama_pelanggan'] ?? '-') ?></strong></div>
        <div class="detail-item"><span>Paket layanan</span><strong><?= e($order['nama_paket'] ?? '-') ?></strong></div>
        <div class="detail-item"><span>Jumlah cucian</span><strong><?= e($isKiloan ? ($order['berat'] ?? 0) . ' kg' : ($order['jumlah_item'] ?? 0) . ' pcs') ?></strong></div>
        <div class="detail-item"><span>Tanggal masuk</span><strong><?= e($order['tanggal_masuk'] ?? '-') ?></strong></div>
        <div class="detail-item"><span>Estimasi selesai</span><strong><?= e($order['estimasi_selesai'] ?? '-') ?></strong></div>
        <div class="detail-item"><span>Total transaksi</span><strong style="color:var(--green-800)"><?= e(rupiah($order['total_biaya'] ?? 0)) ?></strong></div>
    </div>

    <section style="margin-top:24px">
        <h2>Tahapan pengerjaan</h2>
        <p class="panel-description">Tahap yang sedang berlangsung ditandai dengan warna hijau.</p>
        <ol class="timeline">
            <?php foreach (status_flow() as $value => $label): ?>
                <?php $posisi = array_search($value, $alur, true); $class = ($posisi !== false && $posisi < $posisiSekarang) ? 'done' : (($posisi === $posisiSekarang) ? 'current' : ''); ?>
                <li class="<?= e($class) ?>"><?= e($label) ?></li>
            <?php endforeach; ?>
        </ol>
    </section>

    <p class="form-help" style="margin-top:22px">Informasi status mengikuti pembaruan terakhir dari petugas laundry.</p>
    <a class="btn btn-block" href="<?= e(url('cek-status.php')) ?>">Cek nomor nota lain</a>
</section>
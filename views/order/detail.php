<?php

$order = $order ?? [];
$statusFlow = $statusFlow ?? status_flow();
$errors = $errors ?? [];
$alur = array_keys($statusFlow);
$posisiSekarang = array_search($order['status_cucian'] ?? 'menunggu', $alur, true);
$posisiSekarang = $posisiSekarang === false ? 0 : $posisiSekarang;
$isKiloan = ($order['jenis'] ?? '') === 'kiloan';
?>
<div class="page-heading">
    <div><h2>Detail pesanan</h2><p>Nomor nota <strong><?= e($order['nomor_nota'] ?? '-') ?></strong></p></div>
    <div class="table-actions">
        <a class="btn" href="<?= e(url('order.php')) ?>">← Kembali</a>
        <a class="btn btn-primary" href="<?= e(url('nota.php?nomor=' . urlencode((string) ($order['nomor_nota'] ?? '')))) ?>" target="_blank" rel="noopener">Cetak nota</a>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger" role="alert"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div>
<?php endif; ?>

<section class="panel">
    <div class="panel-header"><div><h2>Informasi transaksi</h2><p class="panel-description">Data pelanggan dan rincian layanan.</p></div>
        <span class="<?= e(status_badge_class($order['status_cucian'] ?? 'menunggu')) ?>"><?= e(status_label($order['status_cucian'] ?? 'menunggu')) ?></span>
    </div>
    <div class="detail-grid">
        <div class="detail-item"><span>Nama pelanggan</span><strong><?= e($order['nama_pelanggan'] ?? '-') ?></strong></div>
        <div class="detail-item"><span>Nomor telepon</span><strong><?= e($order['no_hp'] ?? '-') ?></strong></div>
        <div class="detail-item"><span>Alamat</span><strong><?= e($order['alamat'] ?? '—') ?></strong></div>
        <div class="detail-item"><span>Paket layanan</span><strong><?= e($order['nama_paket'] ?? '-') ?> · <?= e(ucfirst($order['jenis'] ?? '-')) ?></strong></div>
        <div class="detail-item"><span>Kuantitas</span><strong><?= e($isKiloan ? ($order['berat'] ?? 0) . ' kg' : ($order['jumlah_item'] ?? 0) . ' pcs') ?></strong></div>
        <div class="detail-item"><span>Harga per satuan</span><strong><?= e(rupiah($order['harga_satuan'] ?? 0)) ?></strong></div>
        <div class="detail-item"><span>Tanggal masuk</span><strong><?= e($order['tanggal_masuk'] ?? '-') ?></strong></div>
        <div class="detail-item"><span>Estimasi selesai</span><strong><?= e($order['estimasi_selesai'] ?? '-') ?></strong></div>
        <div class="detail-item"><span>Catatan</span><strong><?= e($order['catatan'] ?? '—') ?></strong></div>
        <div class="detail-item"><span>Total biaya</span><strong style="color:var(--green-800);font-size:18px"><?= e(rupiah($order['total_biaya'] ?? 0)) ?></strong></div>
    </div>
</section>

<section class="panel">
    <div class="panel-header"><div><h2>Progres pengerjaan</h2><p class="panel-description">Perbarui status sesuai tahap cucian saat ini.</p></div></div>
    <ol class="timeline">
        <?php foreach ($statusFlow as $value => $label): ?>
            <?php $posisi = array_search($value, $alur, true); $class = ($posisi !== false && $posisi < $posisiSekarang) ? 'done' : (($posisi === $posisiSekarang) ? 'current' : ''); ?>
            <li class="<?= e($class) ?>"><?= e($label) ?></li>
        <?php endforeach; ?>
    </ol>
    <form method="post" action="<?= e(url('update-status.php')) ?>" class="toolbar" style="margin-top:22px">
        <?= csrf_field() ?>
        <input type="hidden" name="id_order" value="<?= e($order['id_order'] ?? '') ?>">
        <label for="status_cucian" class="muted">Status pesanan</label>
        <select id="status_cucian" name="status_cucian" required>
            <?php foreach ($statusFlow as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= ($order['status_cucian'] ?? '') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">Simpan status</button>
    </form>
</section>
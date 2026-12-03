<?php

$paketList = $paketList ?? [];
?>
<div class="page-heading">
    <div><h2>Paket layanan</h2><p>Atur jenis layanan, tarif, dan ketersediaan paket.</p></div>
    <a class="btn btn-primary" href="<?= e(url('paket.php?aksi=tambah')) ?>">＋ Tambah paket</a>
</div>

<section class="panel">
    <?php if (!empty($paketList)): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nama paket</th><th>Jenis layanan</th><th>Tarif</th><th>Estimasi</th><th>Ketersediaan</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($paketList as $paket): ?>
                    <?php $aktif = (int) ($paket['aktif'] ?? 0) === 1; $jenis = $paket['jenis'] ?? ''; ?>
                    <tr>
                        <td><span class="table-primary"><?= e($paket['nama_paket'] ?? '-') ?></span></td>
                        <td><span class="badge <?= $jenis === 'kiloan' ? 'badge-info' : 'badge-neutral' ?>"><?= e(ucfirst($jenis)) ?></span></td>
                        <td class="nowrap"><?= e(rupiah($paket['harga'] ?? 0)) ?><span class="table-secondary">per <?= $jenis === 'kiloan' ? 'kg' : 'item' ?></span></td>
                        <td class="nowrap"><?= e($paket['estimasi_hari'] ?? '-') ?> hari</td>
                        <td><span class="badge <?= $aktif ? 'badge-success' : 'badge-neutral' ?>"><?= $aktif ? 'Aktif' : 'Nonaktif' ?></span></td>
                        <td>
                            <div class="table-actions">
                                <a class="btn btn-sm" href="<?= e(url('paket.php?aksi=ubah&id=' . urlencode((string) ($paket['id_paket'] ?? '')))) ?>">Ubah</a>
                                <form method="post" action="<?= e(url('paket.php?aksi=aktif')) ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= e($paket['id_paket'] ?? '') ?>">
                                    <input type="hidden" name="aktif" value="<?= $aktif ? '0' : '1' ?>">
                                    <button type="submit" class="btn btn-sm <?= $aktif ? 'btn-danger' : '' ?>">
                                        <?= $aktif ? 'Nonaktifkan' : 'Aktifkan' ?>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">▤</div><h3>Belum ada paket layanan</h3>
            <p>Buat paket kiloan atau satuan beserta tarif dan estimasi pengerjaannya.</p>
            <a class="btn btn-primary" href="<?= e(url('paket.php?aksi=tambah')) ?>">Tambah paket pertama</a>
        </div>
    <?php endif; ?>
</section>
<?php

$pelangganList = $pelangganList ?? [];
$keyword = $keyword ?? '';
?>
<div class="page-heading">
    <div><h2>Data pelanggan</h2><p>Kelola informasi kontak pelanggan laundry.</p></div>
    <a class="btn btn-primary" href="<?= e(url('pelanggan.php?aksi=tambah')) ?>">＋ Tambah pelanggan</a>
</div>

<section class="panel">
    <form method="get" action="<?= e(url('pelanggan.php')) ?>" class="toolbar">
        <input class="field-search" type="search" name="keyword" value="<?= e($keyword) ?>"
               placeholder="Cari nama atau nomor telepon..." aria-label="Cari pelanggan">
        <button class="btn" type="submit">Cari pelanggan</button>
        <?php if ($keyword !== ''): ?><a class="btn btn-quiet" href="<?= e(url('pelanggan.php')) ?>">Reset</a><?php endif; ?>
    </form>

    <?php if (!empty($pelangganList)): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nama pelanggan</th><th>Nomor telepon</th><th>Alamat</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($pelangganList as $pelanggan): ?>
                    <tr>
                        <td><span class="table-primary"><?= e($pelanggan['nama'] ?? '-') ?></span></td>
                        <td class="nowrap"><?= e($pelanggan['no_hp'] ?? '-') ?></td>
                        <td><?= e($pelanggan['alamat'] ?? '—') ?></td>
                        <td>
                            <div class="table-actions">
                                <a class="btn btn-sm" href="<?= e(url('pelanggan.php?aksi=ubah&id=' . urlencode((string) ($pelanggan['id_pelanggan'] ?? '')))) ?>">Ubah</a>
                                <form method="post" action="<?= e(url('pelanggan.php?aksi=hapus')) ?>"
                                      onsubmit="return confirm('Hapus data pelanggan ini? Tindakan ini tidak dapat dibatalkan.');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= e($pelanggan['id_pelanggan'] ?? '') ?>">
                                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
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
            <div class="empty-icon">♙</div>
            <h3><?= $keyword !== '' ? 'Pelanggan tidak ditemukan' : 'Belum ada data pelanggan' ?></h3>
            <p><?= $keyword !== '' ? 'Coba kata kunci lain atau hapus filter pencarian.' : 'Tambahkan data pelanggan agar proses pembuatan order lebih cepat.' ?></p>
            <?php if ($keyword !== ''): ?>
                <a class="btn" href="<?= e(url('pelanggan.php')) ?>">Tampilkan semua</a>
            <?php else: ?>
                <a class="btn btn-primary" href="<?= e(url('pelanggan.php?aksi=tambah')) ?>">Tambah pelanggan</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
<?php
/**
 * Daftar pelanggan.
 * Variabel: $pelangganList, $keyword.
 * Pemilik tampilan: Anggota 3.
 */
$pelangganList = $pelangganList ?? [];
$keyword = $keyword ?? '';
?>
<section class="panel">
    <div class="panel-header">
        <h2>Daftar Pelanggan</h2>
        <a class="btn btn-primary" href="<?= e(url('pelanggan.php?aksi=tambah')) ?>">+ Tambah Pelanggan</a>
    </div>

    <form method="get" action="<?= e(url('pelanggan.php')) ?>" class="form-actions" style="margin-bottom:1rem;">
        <input type="search" name="keyword" value="<?= e($keyword ?? '') ?>"
               placeholder="Cari nama atau nomor HP" aria-label="Cari pelanggan">
        <button type="submit" class="btn">Cari</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($pelangganList)): ?>
                    <?php foreach ($pelangganList as $pelanggan): ?>
                        <tr>
                            <td><?= e($pelanggan['nama']) ?></td>
                            <td><?= e($pelanggan['no_hp']) ?></td>
                            <td><?= e($pelanggan['alamat'] ?? '-') ?></td>
                            <td>
                                <a class="btn btn-sm" href="<?= e(url('pelanggan.php?aksi=ubah&id=' . $pelanggan['id_pelanggan'])) ?>">Ubah</a>
                                <form method="post" action="<?= e(url('pelanggan.php?aksi=hapus')) ?>" style="display:inline;"
                                      onsubmit="return confirm('Hapus pelanggan ini?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= e($pelanggan['id_pelanggan']) ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="muted">Belum ada pelanggan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

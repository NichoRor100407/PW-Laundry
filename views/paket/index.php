<?php
/**
 * Daftar paket layanan.
 * Variabel: $paketList.
 * Pemilik tampilan: Anggota 3.
 */
$paketList = $paketList ?? [];
?>
<section class="panel">
    <div class="panel-header">
        <h2>Paket Layanan</h2>
        <a class="btn btn-primary" href="<?= e(url('paket.php?aksi=tambah')) ?>">+ Tambah Paket</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama Paket</th>
                    <th>Jenis</th>
                    <th>Harga</th>
                    <th>Estimasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($paketList)): ?>
                    <?php foreach ($paketList as $paket): ?>
                        <tr>
                            <td><?= e($paket['nama_paket']) ?></td>
                            <td>
                                <span class="badge <?= $paket['jenis'] === 'kiloan' ? 'badge-info' : 'badge-neutral' ?>">
                                    <?= e(ucfirst($paket['jenis'])) ?>
                                </span>
                            </td>
                            <td><?= e(rupiah($paket['harga'])) ?> / <?= $paket['jenis'] === 'kiloan' ? 'kg' : 'pcs' ?></td>
                            <td><?= e($paket['estimasi_hari']) ?> hari</td>
                            <td>
                                <span class="badge <?= (int) $paket['aktif'] === 1 ? 'badge-success' : 'badge-neutral' ?>">
                                    <?= (int) $paket['aktif'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td>
                                <a class="btn btn-sm" href="<?= e(url('paket.php?aksi=ubah&id=' . $paket['id_paket'])) ?>">Ubah</a>
                                <form method="post" action="<?= e(url('paket.php?aksi=aktif')) ?>" style="display:inline;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= e($paket['id_paket']) ?>">
                                    <input type="hidden" name="aktif" value="<?= (int) $paket['aktif'] === 1 ? '0' : '1' ?>">
                                    <button type="submit" class="btn btn-sm">
                                        <?= (int) $paket['aktif'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="muted">Belum ada paket layanan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php
/**
 * Form tambah/ubah pelanggan.
 * Variabel: $pelanggan (array|null), $errors, $old.
 * Pemilik tampilan: Anggota 3.
 */
$pelanggan = $pelanggan ?? null;
$errors = $errors ?? [];
$old = $old ?? [];
$isEdit = !empty($pelanggan);
$nilai = static function (string $key, mixed $default = '') use ($pelanggan, $old): mixed {
    if (is_array($old) && array_key_exists($key, $old)) {
        return $old[$key];
    }
    if (is_array($pelanggan) && array_key_exists($key, $pelanggan)) {
        return $pelanggan[$key];
    }
    return $default;
};
?>
<section class="panel">
    <div class="panel-header">
        <h2><?= $isEdit ? 'Ubah Pelanggan' : 'Tambah Pelanggan' ?></h2>
        <a class="btn btn-sm" href="<?= e(url('pelanggan.php')) ?>">← Kembali</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post"
          action="<?= e(url('pelanggan.php?aksi=' . ($isEdit ? 'ubah' : 'simpan'))) ?>"
          class="form-grid">
        <?= csrf_field() ?>
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= e($pelanggan['id_pelanggan']) ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" maxlength="100" required
                   value="<?= e($nilai('nama')) ?>">
        </div>

        <div class="form-group">
            <label for="no_hp">No. HP</label>
            <input type="text" id="no_hp" name="no_hp" maxlength="20" required
                   value="<?= e($nilai('no_hp')) ?>">
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3"><?= e($nilai('alamat')) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a class="btn" href="<?= e(url('pelanggan.php')) ?>">Batal</a>
        </div>
    </form>
</section>

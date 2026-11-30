<?php
/**
 * Form tambah/ubah paket.
 * Variabel: $paket (array|null), $errors, $old.
 * Pemilik tampilan: Anggota 3.
 */
$paket = $paket ?? null;
$errors = $errors ?? [];
$old = $old ?? [];
$isEdit = !empty($paket);
$nilai = static function (string $key, mixed $default = '') use ($paket, $old): mixed {
    if (is_array($old) && array_key_exists($key, $old)) {
        return $old[$key];
    }
    if (is_array($paket) && array_key_exists($key, $paket)) {
        return $paket[$key];
    }
    return $default;
};
?>
<section class="panel">
    <div class="panel-header">
        <h2><?= $isEdit ? 'Ubah Paket' : 'Tambah Paket' ?></h2>
        <a class="btn btn-sm" href="<?= e(url('paket.php')) ?>">← Kembali</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post"
          action="<?= e(url('paket.php?aksi=' . ($isEdit ? 'ubah' : 'simpan'))) ?>"
          class="form-grid">
        <?= csrf_field() ?>
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= e($paket['id_paket']) ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="nama_paket">Nama Paket</label>
            <input type="text" id="nama_paket" name="nama_paket" maxlength="100" required
                   value="<?= e($nilai('nama_paket')) ?>">
        </div>

        <div class="form-group">
            <label for="jenis">Jenis</label>
            <select id="jenis" name="jenis" required>
                <option value="kiloan" <?= $nilai('jenis') === 'kiloan' ? 'selected' : '' ?>>Kiloan (per kg)</option>
                <option value="satuan" <?= $nilai('jenis') === 'satuan' ? 'selected' : '' ?>>Satuan (per pcs)</option>
            </select>
        </div>

        <div class="form-group">
            <label for="harga">Harga</label>
            <input type="number" id="harga" name="harga" min="1" step="0.01" required
                   value="<?= e($nilai('harga')) ?>">
            <span class="form-help">Harga per kg untuk kiloan, per pcs untuk satuan.</span>
        </div>

        <div class="form-group">
            <label for="estimasi_hari">Estimasi Selesai (hari)</label>
            <input type="number" id="estimasi_hari" name="estimasi_hari" min="1" max="30" required
                   value="<?= e($nilai('estimasi_hari', 3)) ?>">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a class="btn" href="<?= e(url('paket.php')) ?>">Batal</a>
        </div>
    </form>
</section>

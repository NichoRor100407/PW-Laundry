<?php
/**
 * Form publik cek status.
 * Variabel: $errors, $old.
 * Pemilik tampilan: Anggota 3.
 */
$errors = $errors ?? [];
$old = $old ?? [];
?>
<section class="public-card">
    <h2>Cek Status Cucian</h2>
    <p class="muted">Masukkan nomor nota yang tertera pada nota laundry Anda.</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="get" action="<?= e(url('cek-status.php')) ?>" class="form-grid">
        <div class="form-group">
            <label for="nomor_nota">Nomor Nota</label>
            <input type="text" id="nomor_nota" name="nomor_nota" required
                   placeholder="Contoh: LDR-20261130-0001"
                   value="<?= e($old['nomor_nota'] ?? '') ?>"
                   autocomplete="off">
            <span class="form-help">Format: LDR-YYYYMMDD-XXXX</span>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Cek Status</button>
        </div>
    </form>
</section>

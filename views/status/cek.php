<?php

$errors = $errors ?? [];
$old = $old ?? [];
?>
<div class="public-intro">
    <div class="empty-icon">✓</div>
    <h1>Lacak pesanan laundry</h1>
    <p>Masukkan nomor nota untuk melihat perkembangan cucian Anda.</p>
</div>
<section class="public-card">
    <h2>Cek status pesanan</h2>
    <p style="margin:5px 0 20px;font-size:12px">Nomor nota dapat ditemukan pada bukti transaksi yang diberikan saat pendaftaran order.</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger" role="alert"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div>
    <?php endif; ?>

    <form method="get" action="<?= e(url('cek-status.php')) ?>" class="form-grid">
        <div class="form-group full">
            <label for="nomor_nota">Nomor nota <span class="required-mark">*</span></label>
            <input type="text" id="nomor_nota" name="nomor_nota" required maxlength="40"
                   placeholder="Contoh: LDR-20261203-0001" autocomplete="off" autocapitalize="characters"
                   value="<?= e($old['nomor_nota'] ?? '') ?>">
            <span class="form-help">Masukkan nomor secara lengkap tanpa spasi tambahan.</span>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary btn-block" type="submit">Lihat status pesanan</button>
        </div>
    </form>
</section>
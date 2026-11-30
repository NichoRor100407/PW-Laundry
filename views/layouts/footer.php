<?php
/**
 * Layout footer admin / publik.
 */

if (!defined('APP_NAME')) {
    http_response_code(403);
    exit('Akses langsung tidak diizinkan.');
}

$isPublic = $isPublic ?? false;
?>
<?php if ($isPublic): ?>
    </main>
    <footer class="public-footer no-print">
        &copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. Cek status cucian kapan saja.
    </footer>
<?php else: ?>
        </main>
    </div>
<?php endif; ?>

<script src="<?= e(asset('js/kalkulator.js')) ?>"></script>
</body>
</html>

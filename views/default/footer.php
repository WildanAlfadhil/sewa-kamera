<footer class="text-center text-muted py-3">
    <small>© <?= date('Y') ?> EXPERT STUDIO KAMERA</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/default/js/delete-handler.js') ?>"></script>
<script src="<?= base_url('assets/default/js/sidebar-toggle.js') ?>"></script>
<?php
// Render session flash (calls showToast if available)
if (function_exists('renderFlashScript')) {
    renderFlashScript();
}
?>
</body>
</html>

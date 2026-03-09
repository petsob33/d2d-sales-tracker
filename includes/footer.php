    <?php require_once __DIR__ . '/../config/paths.php'; ?>
    <script>
        // Base path for JavaScript
        const BASE_PATH = '<?php echo BASE_PATH; ?>';
    </script>
    <script src="<?php echo asset_path('js/api.js'); ?>"></script>
    <script src="<?php echo asset_path('js/app.js'); ?>"></script>
    
    <script>
        // Mobile nav toggle
        document.getElementById('navToggle')?.addEventListener('click', function() {
            const menu = document.getElementById('navMenu');
            if (menu) {
                menu.classList.toggle('active');
            }
        });
    </script>
</body>
</html>

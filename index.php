<?php
$pageTitle = 'Nástěnka - D2D Sales Tracker';
require_once __DIR__ . '/config/paths.php';
require_once __DIR__ . '/includes/auth-check.php';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container">
    <div class="page-header">
        <h1>Nástěnka</h1>
        <p class="subtitle">Dnešní výkon</p>
    </div>
    
    <!-- Today's Stats -->
    <div class="card">
        <h2>Dnešní statistiky</h2>
        <div id="todayStats" class="stats-container">
            <div class="loading">Načítání...</div>
        </div>
    </div>
    
    <!-- Progress Bars -->
    <div class="card">
        <h2>Dnešní pokrok</h2>
        <div id="progressBars"></div>
    </div>
    
    <!-- Recent Doors -->
    <div class="card">
        <div class="card-header">
            <h2>Nedávné návštěvy</h2>
            <a href="<?php echo base_path('door-logger.php'); ?>" class="btn btn-primary btn-sm">Přidat dveře</a>
        </div>
        <div id="recentDoors" class="doors-list">
            <div class="loading">Načítání...</div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="card">
        <h2>Rychlé akce</h2>
        <div class="quick-actions">
            <a href="<?php echo base_path('door-logger.php'); ?>" class="btn btn-primary btn-block">Zaznamenat návštěvu</a>
            <a href="<?php echo base_path('statistics.php'); ?>" class="btn btn-secondary btn-block">Zobrazit statistiky</a>
            <a href="<?php echo base_path('goals.php'); ?>" class="btn btn-secondary btn-block">Spravovat cíle</a>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="<?php echo asset_path('js/statistics.js'); ?>"></script>
<script src="<?php echo asset_path('js/progress.js'); ?>"></script>
<script src="<?php echo asset_path('js/dashboard.js'); ?>"></script>

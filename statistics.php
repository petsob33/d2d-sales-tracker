<?php
$pageTitle = 'Statistiky - D2D Sales Tracker';
require_once __DIR__ . '/config/paths.php';
require_once __DIR__ . '/includes/auth-check.php';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container">
    <div class="page-header">
        <h1>Statistiky a analýzy</h1>
    </div>
    
    <!-- Period Selector -->
    <div class="card">
        <div class="period-selector">
            <button class="period-btn active" data-period="today">Dnes</button>
            <button class="period-btn" data-period="week">Tento týden</button>
            <button class="period-btn" data-period="month">Tento měsíc</button>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="card">
        <h2>Metriky výkonu</h2>
        <div id="statsDisplay" class="stats-container">
            <div class="loading">Načítání...</div>
        </div>
    </div>
    
    <!-- Week Comparison -->
    <div class="card">
        <h2>Porovnání týdnů</h2>
        <div id="weekComparison" class="comparison-container">
            <div class="loading">Načítání...</div>
        </div>
    </div>
    
    <!-- Charts -->
    <div class="card">
        <h2>Trend dveří (posledních 30 dní)</h2>
        <canvas id="doorsChart"></canvas>
    </div>
    
    <div class="card">
        <h2>Trend prodejů (posledních 30 dní)</h2>
        <canvas id="salesChart"></canvas>
    </div>
    
    <div class="card">
        <h2>Trend konverzního poměru (posledních 30 dní)</h2>
        <canvas id="conversionChart"></canvas>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="<?php echo asset_path('js/statistics.js'); ?>"></script>
<script src="<?php echo asset_path('js/charts.js'); ?>"></script>
<script>
let currentPeriod = 'today';

document.querySelectorAll('.period-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.period-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        currentPeriod = this.dataset.period;
        loadStatistics();
    });
});

async function loadStatistics() {
    try {
        const stats = await Statistics.load(currentPeriod);
        Statistics.display('statsDisplay', stats);
    } catch (error) {
        document.getElementById('statsDisplay').innerHTML = '<div class="error">Nepodařilo se načíst statistiky</div>';
    }
}

async function loadComparison() {
    try {
        const comparison = await Statistics.loadComparison('week');
        const container = document.getElementById('weekComparison');
        
        if (comparison && comparison.improvements) {
            container.innerHTML = `
                <div class="comparison-grid">
                    <div class="comparison-item">
                        <h3>Tento týden</h3>
                        <p>Dveře: ${comparison.this_week.doors}</p>
                        <p>Prodeje: ${comparison.this_week.sales}</p>
                        <p>Úspěšnost: ${comparison.this_week.close_rate}%</p>
                    </div>
                    <div class="comparison-item">
                        <h3>Minulý týden</h3>
                        <p>Dveře: ${comparison.last_week.doors}</p>
                        <p>Prodeje: ${comparison.last_week.sales}</p>
                        <p>Úspěšnost: ${comparison.last_week.close_rate}%</p>
                    </div>
                    <div class="comparison-item">
                        <h3>Zlepšení</h3>
                        <p class="improvement ${comparison.improvements.doors >= 0 ? 'positive' : 'negative'}">
                            Dveře: ${comparison.improvements.doors >= 0 ? '+' : ''}${comparison.improvements.doors}%
                        </p>
                        <p class="improvement ${comparison.improvements.sales >= 0 ? 'positive' : 'negative'}">
                            Prodeje: ${comparison.improvements.sales >= 0 ? '+' : ''}${comparison.improvements.sales}%
                        </p>
                        <p class="improvement ${comparison.improvements.close_rate >= 0 ? 'positive' : 'negative'}">
                            Úspěšnost: ${comparison.improvements.close_rate >= 0 ? '+' : ''}${comparison.improvements.close_rate}%
                        </p>
                    </div>
                </div>
            `;
        }
    } catch (error) {
        document.getElementById('weekComparison').innerHTML = '<div class="error">Nepodařilo se načíst porovnání</div>';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    loadStatistics();
    loadComparison();
    Charts.init();
});
</script>

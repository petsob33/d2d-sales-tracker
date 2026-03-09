<?php
$pageTitle = 'Cíle - D2D Sales Tracker';
require_once __DIR__ . '/config/paths.php';
require_once __DIR__ . '/includes/auth-check.php';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container">
    <div class="page-header">
        <h1>Cíle</h1>
        <button class="btn btn-primary" onclick="showGoalForm()">Přidat cíl</button>
    </div>
    
    <!-- Goal Form Modal -->
    <div id="goalModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Přidat cíl</h2>
                <button class="modal-close" onclick="closeGoalForm()">&times;</button>
            </div>
            <form id="goalForm" class="goal-form">
                <input type="hidden" id="goalId" name="id">
                
                <div class="form-group">
                    <label for="goal_type">Typ cíle *</label>
                    <select id="goal_type" name="goal_type" required>
                        <option value="">Vyberte typ...</option>
                        <option value="doors">Dveře</option>
                        <option value="conversations">Konverzace</option>
                        <option value="sales">Prodeje</option>
                        <option value="revenue">Příjmy</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="period_type">Období *</label>
                    <select id="period_type" name="period_type" required>
                        <option value="">Vyberte období...</option>
                        <option value="daily">Denní</option>
                        <option value="weekly">Týdenní</option>
                        <option value="monthly">Měsíční</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="goal_value">Hodnota cíle *</label>
                    <input type="number" id="goal_value" name="goal_value" step="0.01" min="0" required>
                </div>
                
                <div id="errorMessage" class="error-message" style="display: none;"></div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Uložit cíl</button>
                    <button type="button" class="btn btn-secondary" onclick="closeGoalForm()">Zrušit</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Goals List -->
    <div class="card">
        <h2>Aktuální cíle</h2>
        <div id="goalsList" class="goals-list">
            <div class="loading">Načítání...</div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="<?php echo asset_path('js/goals.js'); ?>"></script>

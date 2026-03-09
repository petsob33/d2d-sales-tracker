<?php
require_once __DIR__ . '/config/paths.php';
require_once __DIR__ . '/includes/auth-check.php';
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Přidat návštěvu - D2D Sales Tracker</title>
    <link rel="stylesheet" href="<?php echo asset_path('css/style.css'); ?>">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    
    <main class="container">
        <div class="page-header">
            <h1>Zaznamenat návštěvu</h1>
        </div>
        
        <div class="card">
            <form id="doorForm" class="door-form">
                <!-- Quick Result Buttons -->
                <div class="form-section">
                    <label class="form-label">Výsledek *</label>
                    <div class="quick-buttons">
                        <button type="button" class="quick-btn" data-result="no_answer">Bez odpovědi</button>
                        <button type="button" class="quick-btn" data-result="not_interested">Nezájem</button>
                        <button type="button" class="quick-btn" data-result="busy">Zaneprázdněn</button>
                        <button type="button" class="quick-btn" data-result="aggressive">Agresivní</button>
                        <button type="button" class="quick-btn" data-result="neutral">Neutrální</button>
                        <button type="button" class="quick-btn" data-result="interested">Zájem</button>
                        <button type="button" class="quick-btn" data-result="follow_up">Následný kontakt</button>
                        <button type="button" class="quick-btn btn-success" data-result="sale_closed">Prodej uzavřen</button>
                    </div>
                    <input type="hidden" id="result" name="result" required>
                </div>
                
                <!-- Date and Time -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="date">Datum *</label>
                        <input type="date" id="date" name="date" required>
                    </div>
                    <div class="form-group">
                        <label for="time">Čas *</label>
                        <input type="time" id="time" name="time" required>
                    </div>
                </div>
                
                <!-- Door Details -->
                <div class="form-group">
                    <label for="door_number">Číslo dveří</label>
                    <input type="text" id="door_number" name="door_number" placeholder="např. 42">
                </div>
                
                <div class="form-group">
                    <label for="building_name">Název budovy</label>
                    <input type="text" id="building_name" name="building_name" placeholder="např. Bytový komplex A">
                </div>
                
                <div class="form-group">
                    <label for="location">Lokalita</label>
                    <input type="text" id="location" name="location" placeholder="např. Hlavní ulice 123">
                </div>
                
                <!-- Scenario -->
                <div class="form-group">
                    <label for="scenario_id">Scénář</label>
                    <select id="scenario_id" name="scenario_id">
                        <option value="">Vyberte scénář...</option>
                    </select>
                </div>
                
                <!-- Objection -->
                <div class="form-group">
                    <label for="objection_id">Námitka</label>
                    <select id="objection_id" name="objection_id">
                        <option value="">Vyberte námitku...</option>
                    </select>
                </div>
                
                <!-- Sale Details (shown when Sale Closed is selected) -->
                <div id="saleDetails" class="form-section" style="display: none;">
                    <h3>Detaily prodeje</h3>
                    <div class="form-group">
                        <label for="product_type">Typ produktu</label>
                        <input type="text" id="product_type" name="product_type" placeholder="např. Internetový tarif">
                    </div>
                    <div class="form-group">
                        <label for="commission_value">Hodnota provize</label>
                        <input type="number" id="commission_value" name="commission_value" step="0.01" min="0" placeholder="0.00">
                    </div>
                </div>
                
                <!-- Notes -->
                <div class="form-group">
                    <label for="notes">Poznámky</label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Další poznámky..."></textarea>
                </div>
                
                <div id="errorMessage" class="error-message" style="display: none;"></div>
                <div id="successMessage" class="success-message" style="display: none;"></div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-block">Uložit návštěvu</button>
                    <button type="button" class="btn btn-secondary btn-block" onclick="resetForm()">Resetovat</button>
                </div>
            </form>
        </div>
    </main>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
    
    <script src="<?php echo asset_path('js/api.js'); ?>"></script>
    <script src="<?php echo asset_path('js/door-logger.js'); ?>"></script>
</body>
</html>

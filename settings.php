<?php
$pageTitle = 'Nastavení - D2D Sales Tracker';
require_once __DIR__ . '/config/paths.php';
require_once __DIR__ . '/includes/auth-check.php';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container">
    <div class="page-header">
        <h1>Nastavení</h1>
    </div>
    
    <div class="card">
        <h2>Výchozí provize</h2>
        <p>Nastavte výchozí hodnotu provize za prodeje. Tato hodnota bude použita při zaznamenávání návštěv s výsledkem "Prodej uzavřen".</p>
        
        <form id="commissionForm" class="settings-form">
            <div class="form-group">
                <label for="default_commission">Výchozí hodnota provize (Kč)</label>
                <input type="number" id="default_commission" name="default_commission" step="0.01" min="0" value="0">
            </div>
            
            <div id="errorMessage" class="error-message" style="display: none;"></div>
            <div id="successMessage" class="success-message" style="display: none;"></div>
            
            <button type="submit" class="btn btn-primary">Uložit nastavení</button>
        </form>
    </div>
    
    <div class="card">
        <h2>Účet</h2>
        <p>Email: <?php echo htmlspecialchars($_SESSION['email'] ?? 'N/A'); ?></p>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script>
document.getElementById('commissionForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Store in localStorage for now (could be extended to use API)
    const commission = document.getElementById('default_commission').value;
    localStorage.setItem('defaultCommission', commission);
    
    const successDiv = document.getElementById('successMessage');
    if (successDiv) {
        successDiv.textContent = 'Nastavení bylo úspěšně uloženo!';
        successDiv.style.display = 'block';
    }
});

// Load saved commission
window.addEventListener('DOMContentLoaded', function() {
    const saved = localStorage.getItem('defaultCommission');
    if (saved) {
        document.getElementById('default_commission').value = saved;
    }
});
</script>

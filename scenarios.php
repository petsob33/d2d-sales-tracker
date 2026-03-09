<?php
$pageTitle = 'Scénáře - D2D Sales Tracker';
require_once __DIR__ . '/config/paths.php';
require_once __DIR__ . '/includes/auth-check.php';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container">
    <div class="page-header">
        <h1>Scénáře</h1>
        <button class="btn btn-primary" onclick="showScenarioForm()">Přidat scénář</button>
    </div>
    
    <!-- Scenario Form Modal -->
    <div id="scenarioModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Přidat scénář</h2>
                <button class="modal-close" onclick="closeScenarioForm()">&times;</button>
            </div>
            <form id="scenarioForm" class="scenario-form">
                <input type="hidden" id="scenarioId" name="id">
                
                <div class="form-group">
                    <label for="scenario_name">Název scénáře *</label>
                    <input type="text" id="scenario_name" name="name" required>
                </div>
                
                <div id="errorMessage" class="error-message" style="display: none;"></div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Uložit scénář</button>
                    <button type="button" class="btn btn-secondary" onclick="closeScenarioForm()">Zrušit</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Scenarios List -->
    <div class="card">
        <h2>Všechny scénáře</h2>
        <div id="scenariosList" class="scenarios-list">
            <div class="loading">Načítání...</div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script>
async function loadScenarios() {
    try {
        const scenarios = await API.get('scenarios.php');
        displayScenarios(scenarios);
    } catch (error) {
        document.getElementById('scenariosList').innerHTML = '<div class="error">Nepodařilo se načíst scénáře</div>';
    }
}

function displayScenarios(scenarios) {
    const container = document.getElementById('scenariosList');
    if (!container) return;
    
    if (!scenarios || scenarios.length === 0) {
        container.innerHTML = '<p class="empty-state">Zatím žádné scénáře. <a href="#" onclick="showScenarioForm()">Přidejte svůj první scénář</a></p>';
        return;
    }
    
    container.innerHTML = scenarios.map(scenario => `
        <div class="scenario-item">
            <div class="scenario-info">
                <h3>${escapeHtml(scenario.name)}</h3>
            </div>
            <div class="scenario-actions">
                <button class="btn btn-sm btn-secondary" onclick="editScenario(${scenario.id}, '${escapeHtml(scenario.name)}')">Upravit</button>
                <button class="btn btn-sm btn-danger" onclick="deleteScenario(${scenario.id})">Smazat</button>
            </div>
        </div>
    `).join('');
}

function showScenarioForm(scenarioId = null, name = '') {
    const modal = document.getElementById('scenarioModal');
    const form = document.getElementById('scenarioForm');
    const title = document.getElementById('modalTitle');
    
    if (modal) {
        modal.style.display = 'block';
        form.reset();
        document.getElementById('scenarioId').value = '';
        
        if (scenarioId) {
            title.textContent = 'Upravit scénář';
            document.getElementById('scenarioId').value = scenarioId;
            document.getElementById('scenario_name').value = name;
        } else {
            title.textContent = 'Přidat scénář';
        }
    }
}

function closeScenarioForm() {
    const modal = document.getElementById('scenarioModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

function editScenario(id, name) {
    showScenarioForm(id, name);
}

async function deleteScenario(id) {
    if (!confirm('Opravdu chcete smazat tento scénář?')) {
        return;
    }
    
    try {
        await API.delete('scenarios.php', id);
        loadScenarios();
    } catch (error) {
        alert('Nepodařilo se smazat scénář');
    }
}

document.getElementById('scenarioForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const errorDiv = document.getElementById('errorMessage');
    const scenarioId = document.getElementById('scenarioId').value;
    const name = document.getElementById('scenario_name').value;
    
    if (errorDiv) errorDiv.style.display = 'none';
    
    try {
        if (scenarioId) {
            await API.put('scenarios.php', { name }, scenarioId);
        } else {
            await API.post('scenarios.php', { name });
        }
        
        closeScenarioForm();
        loadScenarios();
    } catch (error) {
        if (errorDiv) {
            errorDiv.textContent = error.message || 'Nepodařilo se uložit scénář';
            errorDiv.style.display = 'block';
        }
    }
});

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

window.onclick = function(event) {
    const modal = document.getElementById('scenarioModal');
    if (event.target === modal) {
        closeScenarioForm();
    }
}

document.addEventListener('DOMContentLoaded', loadScenarios);
</script>

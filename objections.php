<?php
$pageTitle = 'Námitky - D2D Sales Tracker';
require_once __DIR__ . '/config/paths.php';
require_once __DIR__ . '/includes/auth-check.php';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container">
    <div class="page-header">
        <h1>Námitky</h1>
        <button class="btn btn-primary" onclick="showObjectionForm()">Přidat námitku</button>
    </div>
    
    <!-- Objection Form Modal -->
    <div id="objectionModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Přidat námitku</h2>
                <button class="modal-close" onclick="closeObjectionForm()">&times;</button>
            </div>
            <form id="objectionForm" class="objection-form">
                <input type="hidden" id="objectionId" name="id">
                
                <div class="form-group">
                    <label for="objection_name">Název námitky *</label>
                    <input type="text" id="objection_name" name="name" required>
                </div>
                
                <div id="errorMessage" class="error-message" style="display: none;"></div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Uložit námitku</button>
                    <button type="button" class="btn btn-secondary" onclick="closeObjectionForm()">Zrušit</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Objections List -->
    <div class="card">
        <h2>Všechny námitky</h2>
        <div id="objectionsList" class="objections-list">
            <div class="loading">Načítání...</div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script>
async function loadObjections() {
    try {
        const objections = await API.get('objections.php', { stats: true });
        displayObjections(objections);
    } catch (error) {
        document.getElementById('objectionsList').innerHTML = '<div class="error">Nepodařilo se načíst námitky</div>';
    }
}

function displayObjections(objections) {
    const container = document.getElementById('objectionsList');
    if (!container) return;
    
    if (!objections || objections.length === 0) {
        container.innerHTML = '<p class="empty-state">Zatím žádné námitky. <a href="#" onclick="showObjectionForm()">Přidejte svou první námitku</a></p>';
        return;
    }
    
    container.innerHTML = objections.map(objection => `
        <div class="objection-item">
            <div class="objection-info">
                <h3>${escapeHtml(objection.name)}</h3>
                <p class="objection-count">Použito ${objection.count || 0}x</p>
            </div>
            <div class="objection-actions">
                <button class="btn btn-sm btn-secondary" onclick="editObjection(${objection.id}, '${escapeHtml(objection.name)}')">Upravit</button>
                <button class="btn btn-sm btn-danger" onclick="deleteObjection(${objection.id})">Smazat</button>
            </div>
        </div>
    `).join('');
}

function showObjectionForm(objectionId = null, name = '') {
    const modal = document.getElementById('objectionModal');
    const form = document.getElementById('objectionForm');
    const title = document.getElementById('modalTitle');
    
    if (modal) {
        modal.style.display = 'block';
        form.reset();
        document.getElementById('objectionId').value = '';
        
        if (objectionId) {
            title.textContent = 'Upravit námitku';
            document.getElementById('objectionId').value = objectionId;
            document.getElementById('objection_name').value = name;
        } else {
            title.textContent = 'Přidat námitku';
        }
    }
}

function closeObjectionForm() {
    const modal = document.getElementById('objectionModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

function editObjection(id, name) {
    showObjectionForm(id, name);
}

async function deleteObjection(id) {
    if (!confirm('Opravdu chcete smazat tuto námitku?')) {
        return;
    }
    
    try {
        await API.delete('objections.php', id);
        loadObjections();
    } catch (error) {
        alert('Nepodařilo se smazat námitku');
    }
}

document.getElementById('objectionForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const errorDiv = document.getElementById('errorMessage');
    const objectionId = document.getElementById('objectionId').value;
    const name = document.getElementById('objection_name').value;
    
    if (errorDiv) errorDiv.style.display = 'none';
    
    try {
        if (objectionId) {
            await API.put('objections.php', { name }, objectionId);
        } else {
            await API.post('objections.php', { name });
        }
        
        closeObjectionForm();
        loadObjections();
    } catch (error) {
        if (errorDiv) {
            errorDiv.textContent = error.message || 'Nepodařilo se uložit námitku';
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
    const modal = document.getElementById('objectionModal');
    if (event.target === modal) {
        closeObjectionForm();
    }
}

document.addEventListener('DOMContentLoaded', loadObjections);
</script>

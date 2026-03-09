<?php
$pageTitle = 'Milníky - D2D Sales Tracker';
require_once __DIR__ . '/config/paths.php';
require_once __DIR__ . '/includes/auth-check.php';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container">
    <div class="page-header">
        <h1>Milníky</h1>
        <button class="btn btn-secondary" onclick="checkMilestones()">Zkontrolovat milníky</button>
    </div>
    
    <!-- Achieved Milestones -->
    <div class="card">
        <h2>Dosažené milníky</h2>
        <div id="achievedMilestones" class="milestones-grid">
            <div class="loading">Načítání...</div>
        </div>
    </div>
    
    <!-- All Milestones -->
    <div class="card">
        <h2>Všechny milníky</h2>
        <div id="allMilestones" class="milestones-grid">
            <div class="loading">Načítání...</div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script>
async function loadMilestones() {
    try {
        const achieved = await API.get('milestones.php', { achieved: 'true' });
        const all = await API.get('milestones.php');
        
        displayMilestones('achievedMilestones', achieved);
        displayMilestones('allMilestones', all);
    } catch (error) {
        console.error('Failed to load milestones:', error);
    }
}

function displayMilestones(containerId, milestones) {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    if (!milestones || milestones.length === 0) {
        container.innerHTML = '<p class="empty-state">Zatím žádné milníky</p>';
        return;
    }
    
    container.innerHTML = milestones.map(milestone => {
        const isAchieved = milestone.achieved_at !== null;
        const achievementDate = milestone.achieved_at ? new Date(milestone.achieved_at).toLocaleDateString('cs-CZ') : null;
        
        return `
            <div class="milestone-card ${isAchieved ? 'achieved' : ''}">
                <div class="milestone-icon">${isAchieved ? '🏆' : '🎯'}</div>
                <h3>${escapeHtml(milestone.name)}</h3>
                <p class="milestone-requirement">${formatRequirement(milestone.requirement_type, milestone.requirement_value)}</p>
                ${achievementDate ? `<p class="milestone-date">Dosaženo: ${achievementDate}</p>` : '<p class="milestone-status">Ještě nedosaženo</p>'}
            </div>
        `;
    }).join('');
}

function formatRequirement(type, value) {
    const types = {
        'doors_count': 'Dveří',
        'sales_count': 'Prodejů',
        'revenue_amount': 'Příjmů',
    };
    
    const unit = types[type] || type;
    
    if (type === 'revenue_amount') {
        return `$${parseFloat(value).toLocaleString()}`;
    }
    
    return `${Math.round(value)} ${unit}`;
}

async function checkMilestones() {
    try {
        const result = await API.post('milestones.php?action=check', {});
        if (result.success && result.achieved.length > 0) {
            alert(`Gratulujeme! Dosáhli jste ${result.achieved.length} nových milníků!`);
            loadMilestones();
        } else {
            alert('Zatím žádné nové milníky. Pokračujte!');
        }
    } catch (error) {
        alert('Nepodařilo se zkontrolovat milníky');
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

document.addEventListener('DOMContentLoaded', loadMilestones);
</script>

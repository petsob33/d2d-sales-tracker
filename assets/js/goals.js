/**
 * Goals Management
 * 
 * Handles goal CRUD operations
 */

document.addEventListener('DOMContentLoaded', function() {
    loadGoals();
    
    const form = document.getElementById('goalForm');
    if (form) {
        form.addEventListener('submit', handleGoalSubmit);
    }
});

async function loadGoals() {
    try {
        const goals = await API.get('goals.php');
        displayGoals(goals);
    } catch (error) {
        const container = document.getElementById('goalsList');
        if (container) {
            container.innerHTML = '<div class="error">Nepodařilo se načíst cíle</div>';
        }
    }
}

function displayGoals(goals) {
    const container = document.getElementById('goalsList');
    if (!container) return;
    
    if (!goals || goals.length === 0) {
        container.innerHTML = '<p class="empty-state">Žádné cíle nenastaveny. <a href="#" onclick="showGoalForm()">Přidejte svůj první cíl</a></p>';
        return;
    }
    
    container.innerHTML = goals.map(goal => `
        <div class="goal-item">
            <div class="goal-info">
                <h3>${formatGoalType(goal.goal_type)} - ${formatPeriodType(goal.period_type)}</h3>
                <p class="goal-value">Cíl: ${formatGoalValue(goal.goal_type, goal.goal_value)}</p>
            </div>
            <div class="goal-actions">
                <button class="btn btn-sm btn-secondary" onclick="editGoal(${goal.id})">Upravit</button>
                <button class="btn btn-sm btn-danger" onclick="deleteGoal(${goal.id})">Smazat</button>
            </div>
        </div>
    `).join('');
}

function showGoalForm(goalId = null) {
    const modal = document.getElementById('goalModal');
    const form = document.getElementById('goalForm');
    const title = document.getElementById('modalTitle');
    
    if (modal) {
        modal.style.display = 'block';
        form.reset();
        document.getElementById('goalId').value = '';
        
        if (goalId) {
            title.textContent = 'Upravit cíl';
            loadGoal(goalId);
        } else {
            title.textContent = 'Přidat cíl';
        }
    }
}

function closeGoalForm() {
    const modal = document.getElementById('goalModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

async function loadGoal(id) {
    try {
        const goal = await API.get('goals.php', { id });
        document.getElementById('goalId').value = goal.id;
        document.getElementById('goal_type').value = goal.goal_type;
        document.getElementById('period_type').value = goal.period_type;
        document.getElementById('goal_value').value = goal.goal_value;
    } catch (error) {
        alert('Nepodařilo se načíst cíl');
    }
}

async function handleGoalSubmit(e) {
    e.preventDefault();
    
    const form = document.getElementById('goalForm');
    const errorDiv = document.getElementById('errorMessage');
    const goalId = document.getElementById('goalId').value;
    
    if (errorDiv) errorDiv.style.display = 'none';
    
    const formData = {
        goal_type: document.getElementById('goal_type').value,
        period_type: document.getElementById('period_type').value,
        goal_value: parseFloat(document.getElementById('goal_value').value),
    };
    
    try {
        if (goalId) {
            await API.put('goals.php', formData, goalId);
        } else {
            await API.post('goals.php', formData);
        }
        
        closeGoalForm();
        loadGoals();
    } catch (error) {
        if (errorDiv) {
            errorDiv.textContent = error.message || 'Nepodařilo se uložit cíl';
            errorDiv.style.display = 'block';
        }
    }
}

async function editGoal(id) {
    showGoalForm(id);
}

async function deleteGoal(id) {
    if (!confirm('Opravdu chcete smazat tento cíl?')) {
        return;
    }
    
    try {
        await API.delete('goals.php', id);
        loadGoals();
    } catch (error) {
        alert('Nepodařilo se smazat cíl');
    }
}

function formatGoalType(type) {
    const types = {
        'doors': 'Dveře',
        'conversations': 'Konverzace',
        'sales': 'Prodeje',
        'revenue': 'Příjmy',
    };
    return types[type] || type;
}

function formatPeriodType(period) {
    const periods = {
        'daily': 'Denní',
        'weekly': 'Týdenní',
        'monthly': 'Měsíční',
    };
    return periods[period] || period;
}

function formatGoalValue(type, value) {
    if (type === 'revenue') {
        return '$' + parseFloat(value).toFixed(2);
    }
    return Math.round(value);
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('goalModal');
    if (event.target === modal) {
        closeGoalForm();
    }
}

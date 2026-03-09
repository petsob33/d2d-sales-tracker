/**
 * Dashboard Functionality
 * 
 * Loads and displays dashboard data
 */

document.addEventListener('DOMContentLoaded', function() {
    loadDashboard();
    
    // Refresh dashboard every 30 seconds
    setInterval(loadDashboard, 30000);
});

async function loadDashboard() {
    await Promise.all([
        loadTodayStats(),
        loadRecentDoors(),
        loadProgressBars(),
    ]);
}

async function loadTodayStats() {
    try {
        const stats = await Statistics.load('today');
        Statistics.display('todayStats', stats);
    } catch (error) {
        const container = document.getElementById('todayStats');
        if (container) {
            container.innerHTML = '<div class="error">Nepodařilo se načíst statistiky</div>';
        }
    }
}

async function loadRecentDoors() {
    try {
        const doors = await API.get('doors.php', { recent: 10 });
        const container = document.getElementById('recentDoors');
        
        if (!container) return;
        
        if (!doors || doors.length === 0) {
            const basePath = typeof BASE_PATH !== 'undefined' ? BASE_PATH : '';
            container.innerHTML = '<p class="empty-state">Zatím žádné návštěvy. <a href="' + basePath + '/door-logger.php">Zaznamenejte svou první návštěvu</a></p>';
            return;
        }
        
        container.innerHTML = doors.map(door => `
            <div class="door-item">
                <div class="door-main">
                    <div class="door-time">${formatDateTime(door.date, door.time)}</div>
                    <div class="door-result badge badge-${getResultClass(door.result)}">${formatResult(door.result)}</div>
                </div>
                ${door.door_number ? `<div class="door-details">Dveře #${escapeHtml(door.door_number)}</div>` : ''}
                ${door.building_name ? `<div class="door-details">${escapeHtml(door.building_name)}</div>` : ''}
                ${door.scenario_name ? `<div class="door-details">Scénář: ${escapeHtml(door.scenario_name)}</div>` : ''}
                ${door.notes ? `<div class="door-notes">${escapeHtml(door.notes)}</div>` : ''}
            </div>
        `).join('');
    } catch (error) {
        const container = document.getElementById('recentDoors');
        if (container) {
            container.innerHTML = '<div class="error">Nepodařilo se načíst nedávné návštěvy</div>';
        }
    }
}

async function loadProgressBars() {
    try {
        // This will be implemented in progress.js
        if (typeof Progress !== 'undefined') {
            await Progress.loadToday();
        }
    } catch (error) {
        console.error('Failed to load progress bars:', error);
    }
}

function formatDateTime(date, time) {
    const dateObj = new Date(date + 'T' + time);
    const today = new Date();
    const yesterday = new Date(today);
    yesterday.setDate(yesterday.getDate() - 1);
    
    if (dateObj.toDateString() === today.toDateString()) {
        return `Dnes ${time}`;
    } else if (dateObj.toDateString() === yesterday.toDateString()) {
        return `Včera ${time}`;
    } else {
        return dateObj.toLocaleDateString('cs-CZ') + ' ' + time;
    }
}

function formatResult(result) {
    const results = {
        'no_answer': 'Bez odpovědi',
        'not_interested': 'Nezájem',
        'busy': 'Zaneprázdněn',
        'aggressive': 'Agresivní',
        'neutral': 'Neutrální',
        'interested': 'Zájem',
        'follow_up': 'Následný kontakt',
        'sale_closed': 'Prodej uzavřen',
    };
    return results[result] || result;
}

function getResultClass(result) {
    const classes = {
        'no_answer': 'secondary',
        'not_interested': 'warning',
        'busy': 'secondary',
        'aggressive': 'danger',
        'neutral': 'info',
        'interested': 'info',
        'follow_up': 'info',
        'sale_closed': 'success',
    };
    return classes[result] || 'secondary';
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

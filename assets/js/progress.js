/**
 * Progress Bars
 * 
 * Calculates and displays progress bars for goals
 */

const Progress = {
    /**
     * Calculate progress percentage
     */
    calculate(current, goal) {
        if (!goal || goal === 0) return 0;
        return Math.min(100, Math.round((current / goal) * 100));
    },
    
    /**
     * Get progress bar color class
     */
    getColorClass(percentage) {
        if (percentage >= 80) return 'success';
        if (percentage >= 50) return 'warning';
        return 'danger';
    },
    
    /**
     * Render progress bar
     */
    renderBar(label, current, goal, unit = '') {
        const percentage = this.calculate(current, goal);
        const colorClass = this.getColorClass(percentage);
        
        return `
            <div class="progress-item">
                <div class="progress-header">
                    <span class="progress-label">${label}</span>
                    <span class="progress-value">${current} / ${goal} ${unit}</span>
                </div>
                <div class="progress-bar-container">
                    <div class="progress-bar progress-${colorClass}" style="width: ${percentage}%">
                        <span class="progress-text">${percentage}%</span>
                    </div>
                </div>
            </div>
        `;
    },
    
    /**
     * Load and display today's progress
     */
    async loadToday() {
        try {
            // Load today's stats
            const stats = await Statistics.load('today');
            
            // Load goals
            const goals = await API.get('goals.php', { type: 'doors', period: 'daily' }).catch(() => null);
            const salesGoals = await API.get('goals.php', { type: 'sales', period: 'daily' }).catch(() => null);
            const revenueGoals = await API.get('goals.php', { type: 'revenue', period: 'daily' }).catch(() => null);
            
            // Load revenue
            const revenue = await API.get('revenue.php', { period: 'today' }).catch(() => ({ revenue: 0 }));
            
            const container = document.getElementById('progressBars');
            if (!container) return;
            
            let html = '';
            
            // Doors progress
            if (goals && goals.length > 0) {
                const goal = goals[0];
                html += this.renderBar('Dveře dnes', stats.doors, goal.goal_value, 'dveří');
            }
            
            // Sales progress
            if (salesGoals && salesGoals.length > 0) {
                const goal = salesGoals[0];
                html += this.renderBar('Prodeje dnes', stats.sales, goal.goal_value, 'prodejů');
            }
            
            // Revenue progress
            if (revenueGoals && revenueGoals.length > 0) {
                const goal = revenueGoals[0];
                html += this.renderBar('Příjmy dnes', revenue.revenue || 0, goal.goal_value, 'Kč');
            }
            
            if (html) {
                container.innerHTML = html;
            } else {
                const basePath = typeof BASE_PATH !== 'undefined' ? BASE_PATH : '';
                container.innerHTML = '<p class="empty-state">Pro dnešek nejsou nastaveny žádné cíle. <a href="' + basePath + '/goals.php">Nastavit cíle</a></p>';
            }
        } catch (error) {
            console.error('Failed to load progress:', error);
            const container = document.getElementById('progressBars');
            if (container) {
                container.innerHTML = '<div class="error">Nepodařilo se načíst pokrok</div>';
            }
        }
    },
};

/**
 * Statistics Display
 * 
 * Fetches and displays statistics
 */

const Statistics = {
    /**
     * Load statistics for a period
     */
    async load(period = 'today') {
        try {
            const data = await API.get('statistics.php', { period });
            return data;
        } catch (error) {
            console.error('Failed to load statistics:', error);
            throw error;
        }
    },
    
    /**
     * Format number with commas
     */
    formatNumber(num) {
        return num.toLocaleString();
    },
    
    /**
     * Format percentage
     */
    formatPercentage(num) {
        return num.toFixed(1) + '%';
    },
    
    /**
     * Display statistics in a container
     */
    display(containerId, stats) {
        const container = document.getElementById(containerId);
        if (!container) return;
        
        container.innerHTML = `
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Dveře</div>
                    <div class="stat-value">${this.formatNumber(stats.doors)}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Konverzace</div>
                    <div class="stat-value">${this.formatNumber(stats.conversations)}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Prodeje</div>
                    <div class="stat-value">${this.formatNumber(stats.sales)}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Míra konverzace</div>
                    <div class="stat-value">${this.formatPercentage(stats.conversation_rate)}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Úspěšnost</div>
                    <div class="stat-value">${this.formatPercentage(stats.close_rate)}</div>
                </div>
            </div>
        `;
    },
    
    /**
     * Load trend data
     */
    async loadTrend(trendType) {
        try {
            const data = await API.get('statistics.php', { trend: trendType });
            return data;
        } catch (error) {
            console.error('Failed to load trend:', error);
            throw error;
        }
    },
    
    /**
     * Load comparison data
     */
    async loadComparison(type = 'week') {
        try {
            const data = await API.get('statistics.php', { compare: type });
            return data;
        } catch (error) {
            console.error('Failed to load comparison:', error);
            throw error;
        }
    },
};

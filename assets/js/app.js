/**
 * Main Application Logic
 * 
 * Handles routing, initialization, and global state
 */

const App = {
    /**
     * Initialize application
     */
    init() {
        this.setupRouting();
        this.checkAuth();
    },
    
    /**
     * Simple hash-based routing
     */
    setupRouting() {
        // Handle hash changes
        window.addEventListener('hashchange', () => {
            this.handleRoute();
        });
        
        // Handle initial route
        this.handleRoute();
    },
    
    /**
     * Handle current route
     */
    handleRoute() {
        const hash = window.location.hash.slice(1) || 'dashboard';
        // Routing can be extended here if needed
    },
    
    /**
     * Check authentication status (removed - no authentication needed)
     */
    async checkAuth() {
        // Authentication removed - all pages are public
    },
    
    /**
     * Show loading state
     */
    showLoading(elementId) {
        const element = document.getElementById(elementId);
        if (element) {
            element.innerHTML = '<div class="loading">Loading...</div>';
        }
    },
    
    /**
     * Show error message
     */
    showError(elementId, message) {
        const element = document.getElementById(elementId);
        if (element) {
            element.innerHTML = `<div class="error">${message}</div>`;
        }
    },
};

// Initialize app when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => App.init());
} else {
    App.init();
}

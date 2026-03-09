/**
 * Charts Integration
 * 
 * Uses Chart.js to display statistics charts
 */

const Charts = {
    doorsChart: null,
    salesChart: null,
    conversionChart: null,
    
    /**
     * Initialize all charts
     */
    async init() {
        await Promise.all([
            this.initDoorsChart(),
            this.initSalesChart(),
            this.initConversionChart(),
        ]);
    },
    
    /**
     * Initialize doors trend chart
     */
    async initDoorsChart() {
        try {
            const trendData = await Statistics.loadTrend('doors');
            const ctx = document.getElementById('doorsChart');
            
            if (!ctx) return;
            
            const labels = trendData.data.map(item => item.day);
            const data = trendData.data.map(item => item.count);
            
            this.doorsChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Dveře za den',
                        data: data,
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        } catch (error) {
            console.error('Failed to initialize doors chart:', error);
        }
    },
    
    /**
     * Initialize sales trend chart
     */
    async initSalesChart() {
        try {
            const trendData = await Statistics.loadTrend('sales');
            const ctx = document.getElementById('salesChart');
            
            if (!ctx) return;
            
            const labels = trendData.data.map(item => item.day);
            const data = trendData.data.map(item => item.count);
            
            this.salesChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Prodeje za den',
                        data: data,
                        borderColor: 'rgb(54, 162, 235)',
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        } catch (error) {
            console.error('Failed to initialize sales chart:', error);
        }
    },
    
    /**
     * Initialize conversion rate chart
     */
    async initConversionChart() {
        try {
            const trendData = await Statistics.loadTrend('conversion');
            const ctx = document.getElementById('conversionChart');
            
            if (!ctx) return;
            
            const labels = trendData.data.map(item => item.day);
            const data = trendData.data.map(item => parseFloat(item.conversion_rate));
            
            this.conversionChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Konverzní poměr (%)',
                        data: data,
                        borderColor: 'rgb(255, 99, 132)',
                        backgroundColor: 'rgba(255, 99, 132, 0.2)',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });
        } catch (error) {
            console.error('Failed to initialize conversion chart:', error);
        }
    },
    
    /**
     * Update all charts
     */
    async update() {
        if (this.doorsChart) this.doorsChart.destroy();
        if (this.salesChart) this.salesChart.destroy();
        if (this.conversionChart) this.conversionChart.destroy();
        
        await this.init();
    }
};

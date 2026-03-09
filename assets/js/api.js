/**
 * API Communication Layer
 * 
 * Centralized API communication with error handling
 */

const API = {
    baseURL: (typeof BASE_PATH !== 'undefined' ? BASE_PATH : '') + '/api',
    
    /**
     * Make API request
     */
    async request(endpoint, options = {}) {
        const url = `${this.baseURL}/${endpoint}`;
        const defaultOptions = {
            headers: {
                'Content-Type': 'application/json',
            },
        };
        
        const config = { ...defaultOptions, ...options };
        
        try {
            const response = await fetch(url, config);
            const data = await response.json();
            
            if (!response.ok) {
                throw new Error(data.error || `HTTP error! status: ${response.status}`);
            }
            
            return data;
        } catch (error) {
            console.error('API request failed:', error);
            throw error;
        }
    },
    
    /**
     * GET request
     */
    async get(endpoint, params = {}) {
        const queryString = new URLSearchParams(params).toString();
        const url = queryString ? `${endpoint}?${queryString}` : endpoint;
        return this.request(url, { method: 'GET' });
    },
    
    /**
     * POST request
     */
    async post(endpoint, data) {
        return this.request(endpoint, {
            method: 'POST',
            body: JSON.stringify(data),
        });
    },
    
    /**
     * PUT request
     */
    async put(endpoint, data, id) {
        const url = id ? `${endpoint}?id=${id}` : endpoint;
        return this.request(url, {
            method: 'PUT',
            body: JSON.stringify(data),
        });
    },
    
    /**
     * DELETE request
     */
    async delete(endpoint, id) {
        const url = id ? `${endpoint}?id=${id}` : endpoint;
        return this.request(url, { method: 'DELETE' });
    },
    
    /**
     * Form data POST (for file uploads or form submissions)
     */
    async postForm(endpoint, formData) {
        return this.request(endpoint, {
            method: 'POST',
            body: formData,
            headers: {}, // Let browser set Content-Type with boundary
        });
    },
};

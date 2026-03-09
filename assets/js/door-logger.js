/**
 * Door Logger Interface
 * 
 * Handles fast door logging with one-tap result selection
 */

document.addEventListener('DOMContentLoaded', function() {
    initializeDoorLogger();
});

function initializeDoorLogger() {
    // Set default date and time to now
    const now = new Date();
    const dateInput = document.getElementById('date');
    const timeInput = document.getElementById('time');
    
    if (dateInput && !dateInput.value) {
        dateInput.value = now.toISOString().split('T')[0];
    }
    
    if (timeInput && !timeInput.value) {
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        timeInput.value = `${hours}:${minutes}`;
    }
    
    // Load scenarios and objections
    loadScenarios();
    loadObjections();
    
    // Setup quick result buttons
    setupQuickButtons();
    
    // Setup form submission
    const form = document.getElementById('doorForm');
    if (form) {
        form.addEventListener('submit', handleFormSubmit);
    }
}

function setupQuickButtons() {
    const quickButtons = document.querySelectorAll('.quick-btn');
    const resultInput = document.getElementById('result');
    const saleDetails = document.getElementById('saleDetails');
    
    quickButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            quickButtons.forEach(b => b.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            // Set result value
            const result = this.dataset.result;
            resultInput.value = result;
            
            // Show/hide sale details
            if (result === 'sale_closed' && saleDetails) {
                saleDetails.style.display = 'block';
                // Load default commission from localStorage
                const defaultCommission = localStorage.getItem('defaultCommission');
                if (defaultCommission) {
                    document.getElementById('commission_value').value = defaultCommission;
                }
            } else if (saleDetails) {
                saleDetails.style.display = 'none';
            }
        });
    });
}

async function loadScenarios() {
    try {
        const scenarios = await API.get('scenarios.php');
        const select = document.getElementById('scenario_id');
        
        if (select && scenarios) {
            scenarios.forEach(scenario => {
                const option = document.createElement('option');
                option.value = scenario.id;
                option.textContent = scenario.name;
                select.appendChild(option);
            });
        }
    } catch (error) {
        console.error('Failed to load scenarios:', error);
    }
}

async function loadObjections() {
    try {
        const objections = await API.get('objections.php');
        const select = document.getElementById('objection_id');
        
        if (select && objections) {
            objections.forEach(objection => {
                const option = document.createElement('option');
                option.value = objection.id;
                option.textContent = objection.name;
                select.appendChild(option);
            });
        }
    } catch (error) {
        console.error('Failed to load objections:', error);
    }
}

async function handleFormSubmit(e) {
    e.preventDefault();
    
    const form = document.getElementById('doorForm');
    const errorDiv = document.getElementById('errorMessage');
    const successDiv = document.getElementById('successMessage');
    
    // Hide previous messages
    if (errorDiv) errorDiv.style.display = 'none';
    if (successDiv) successDiv.style.display = 'none';
    
    // Collect form data
    const formData = {
        date: document.getElementById('date').value,
        time: document.getElementById('time').value,
        result: document.getElementById('result').value,
        door_number: document.getElementById('door_number').value || null,
        building_name: document.getElementById('building_name').value || null,
        location: document.getElementById('location').value || null,
        scenario_id: document.getElementById('scenario_id').value || null,
        objection_id: document.getElementById('objection_id').value || null,
        notes: document.getElementById('notes').value || null,
    };
    
    // Add sale details if sale_closed
    if (formData.result === 'sale_closed') {
        formData.product_type = document.getElementById('product_type').value || null;
        formData.commission_value = parseFloat(document.getElementById('commission_value').value) || 0;
    }
    
    // Validate
    if (!formData.date || !formData.time || !formData.result) {
        if (errorDiv) {
            errorDiv.textContent = 'Vyplňte prosím všechna povinná pole';
            errorDiv.style.display = 'block';
        }
        return;
    }
    
    try {
        const result = await API.post('doors.php', formData);
        
        if (result.success) {
            if (successDiv) {
                successDiv.textContent = 'Návštěva byla úspěšně zaznamenána!';
                successDiv.style.display = 'block';
            }
            
            // Reset form after short delay
            setTimeout(() => {
                resetForm();
                // Optionally redirect to dashboard
                // window.location.href = '/index.php';
            }, 1500);
        }
    } catch (error) {
        if (errorDiv) {
            errorDiv.textContent = error.message || 'Nepodařilo se uložit návštěvu';
            errorDiv.style.display = 'block';
        }
    }
}

function resetForm() {
    const form = document.getElementById('doorForm');
    if (form) {
        form.reset();
        
        // Reset date and time to now
        const now = new Date();
        const dateInput = document.getElementById('date');
        const timeInput = document.getElementById('time');
        
        if (dateInput) {
            dateInput.value = now.toISOString().split('T')[0];
        }
        
        if (timeInput) {
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            timeInput.value = `${hours}:${minutes}`;
        }
        
        // Clear quick buttons
        document.querySelectorAll('.quick-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        
        // Hide sale details
        const saleDetails = document.getElementById('saleDetails');
        if (saleDetails) saleDetails.style.display = 'none';
        
        // Clear messages
        const errorDiv = document.getElementById('errorMessage');
        const successDiv = document.getElementById('successMessage');
        if (errorDiv) errorDiv.style.display = 'none';
        if (successDiv) successDiv.style.display = 'none';
    }
}

/**
 * JavaScript principal - REHOBOTH
 * Fonctionnalités globales et utilitaires
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialiser les fonctionnalités globales
    initNotifications();
    initFormValidation();
    initDatepickers();
});

/**
 * Système de notifications
 */
const Notification = {
    show: function(message, type = 'info', duration = 3000) {
        const id = 'notification-' + Date.now();
        const notificationHTML = `
            <div id="${id}" class="fixed top-4 right-4 px-6 py-4 rounded-lg text-white shadow-lg z-50 animation-slideIn ${this.getColorClass(type)}">
                <div class="flex items-center justify-between">
                    <span>${message}</span>
                    <button onclick="document.getElementById('${id}').remove()" class="ml-4 text-white hover:text-gray-200">
                        ✕
                    </button>
                </div>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', notificationHTML);
        
        if (duration > 0) {
            setTimeout(() => {
                const el = document.getElementById(id);
                if (el) el.remove();
            }, duration);
        }
    },
    
    getColorClass: function(type) {
        const colors = {
            'success': 'bg-green-500',
            'error': 'bg-red-500',
            'warning': 'bg-yellow-500',
            'info': 'bg-blue-500'
        };
        return colors[type] || colors['info'];
    },
    
    success: function(message) {
        this.show(message, 'success');
    },
    
    error: function(message) {
        this.show(message, 'error', 5000);
    },
    
    warning: function(message) {
        this.show(message, 'warning');
    },
    
    info: function(message) {
        this.show(message, 'info');
    }
};

/**
 * Validation des formulaires
 */
function initFormValidation() {
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    });
}

function validateForm(form) {
    let isValid = true;
    
    form.querySelectorAll('[required]').forEach(field => {
        if (!field.value.trim()) {
            showFieldError(field, 'Ce champ est requis');
            isValid = false;
        } else if (field.type === 'email' && !isValidEmail(field.value)) {
            showFieldError(field, 'Adresse email invalide');
            isValid = false;
        }
    });
    
    return isValid;
}

function isValidEmail(email) {
    const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return pattern.test(email);
}

function showFieldError(field, message) {
    field.classList.add('border-red-500');
    
    let errorEl = field.parentElement.querySelector('.error-message');
    if (!errorEl) {
        errorEl = document.createElement('span');
        errorEl.className = 'error-message text-red-500 text-sm mt-1';
        field.parentElement.appendChild(errorEl);
    }
    errorEl.textContent = message;
}

/**
 * Utilitaires de date
 */
const DateUtils = {
    formatDate: function(date) {
        if (typeof date === 'string') {
            date = new Date(date);
        }
        
        const options = { year: 'numeric', month: '2-digit', day: '2-digit' };
        return date.toLocaleDateString('fr-FR', options);
    },
    
    formatDateTime: function(date) {
        if (typeof date === 'string') {
            date = new Date(date);
        }
        
        const dateStr = this.formatDate(date);
        const timeStr = date.toLocaleTimeString('fr-FR', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });
        return `${dateStr} ${timeStr}`;
    },
    
    addDays: function(date, days) {
        const result = new Date(date);
        result.setDate(result.getDate() + days);
        return result;
    }
};

/**
 * Utilitaires de devise
 */
const Currency = {
    format: function(amount, currency = 'CDF') {
        return new Intl.NumberFormat('fr-FR', {
            style: 'currency',
            currency: currency
        }).format(amount);
    },
    
    parse: function(formatted) {
        return parseFloat(formatted.replace(/[^\d.-]/g, ''));
    }
};

/**
 * Utilitaires API
 */
const API = {
    baseURL: document.querySelector('meta[data-api-url]')?.content || '/rehoboth_facturation/api/',
    
    async fetch(endpoint, options = {}) {
        const url = this.baseURL + endpoint;
        const defaultOptions = {
            headers: {
                'Content-Type': 'application/json'
            }
        };
        
        const finalOptions = { ...defaultOptions, ...options };
        
        try {
            const response = await fetch(url, finalOptions);
            const data = await response.json();
            
            if (!response.ok) {
                throw new Error(data.message || 'Erreur API');
            }
            
            return data;
        } catch (error) {
            Notification.error(error.message);
            throw error;
        }
    },
    
    async get(endpoint) {
        return this.fetch(endpoint, { method: 'GET' });
    },
    
    async post(endpoint, body) {
        return this.fetch(endpoint, {
            method: 'POST',
            body: JSON.stringify(body)
        });
    },
    
    async put(endpoint, body) {
        return this.fetch(endpoint, {
            method: 'PUT',
            body: JSON.stringify(body)
        });
    }
};

/**
 * Utilitaires de stockage local
 */
const Storage = {
    set: function(key, value) {
        localStorage.setItem(key, JSON.stringify(value));
    },
    
    get: function(key) {
        const value = localStorage.getItem(key);
        return value ? JSON.parse(value) : null;
    },
    
    remove: function(key) {
        localStorage.removeItem(key);
    },
    
    clear: function() {
        localStorage.clear();
    }
};

/**
 * Initialiser les datepickers
 */
function initDatepickers() {
    document.querySelectorAll('input[type="date"]').forEach(input => {
        input.addEventListener('change', function() {
            this.value = formatDateForInput(new Date(this.value));
        });
    });
}

function formatDateForInput(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

/**
 * Utilitaire de confirmation
 */
function confirm(message) {
    return window.confirm(message || 'Êtes-vous sûr?');
}

/**
 * Exporter tableau en CSV
 */
function exportTableToCSV(tableID, filename = 'export.csv') {
    const table = document.getElementById(tableID);
    let csv = [];
    
    // En-têtes
    const headers = [];
    table.querySelectorAll('thead th').forEach(th => {
        headers.push(th.textContent.trim());
    });
    csv.push(headers.join(','));
    
    // Lignes
    table.querySelectorAll('tbody tr').forEach(tr => {
        const row = [];
        tr.querySelectorAll('td').forEach(td => {
            row.push(`"${td.textContent.trim()}"`);
        });
        csv.push(row.join(','));
    });
    
    // Télécharger
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = filename;
    link.click();
}

/**
 * Imprimer un élément
 */
function printElement(elementID) {
    const element = document.getElementById(elementID);
    const printWindow = window.open('', '', 'height=400,width=800');
    printWindow.document.write(element.innerHTML);
    printWindow.document.close();
    printWindow.print();
}

// Export pour utilisation globale
window.Notification = Notification;
window.DateUtils = DateUtils;
window.Currency = Currency;
window.API = API;
window.Storage = Storage;

// Main JavaScript for Portable Indoor Feedback
// Theme toggle and interactive features

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    initThemeToggle();
    initFormValidation();
    initTooltips();
    initConfirmDialogs();
});

// Theme Toggle Functionality
function initThemeToggle() {
    const themeToggle = document.getElementById('themeToggle');
    
    if (!themeToggle) {
        return;
    }
    
    // Load saved theme from localStorage
    const savedTheme = localStorage.getItem('pif_theme') || 'light';
    setTheme(savedTheme);
    
    // Add click event
    themeToggle.addEventListener('click', function() {
        const currentTheme = document.body.classList.contains('dark-theme') ? 'dark' : 'light';
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';
        setTheme(newTheme);
        localStorage.setItem('pif_theme', newTheme);
    });
}

// Set theme
function setTheme(theme) {
    const body = document.body;
    const themeToggle = document.getElementById('themeToggle');
    
    if (theme === 'dark') {
        body.classList.add('dark-theme');
        if (themeToggle) {
            themeToggle.innerHTML = '<i class="bi bi-sun-fill"></i>';
        }
    } else {
        body.classList.remove('dark-theme');
        if (themeToggle) {
            themeToggle.innerHTML = '<i class="bi bi-moon-fill"></i>';
        }
    }
}

// Form Validation
function initFormValidation() {
    const forms = document.querySelectorAll('.needs-validation');
    
    Array.from(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
}

// Initialize Bootstrap Tooltips
function initTooltips() {
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
}

// Confirm Dialogs for Delete Actions
function initConfirmDialogs() {
    const deleteButtons = document.querySelectorAll('.confirm-delete');
    
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function(event) {
            const message = this.getAttribute('data-confirm-message') || 'Möchten Sie dies wirklich löschen?';
            if (!confirm(message)) {
                event.preventDefault();
            }
        });
    });
}

// Show/Hide Password Toggle
function togglePasswordVisibility(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}

// Format Date for Input Fields
function formatDateTimeLocal(dateString) {
    if (!dateString) {
        return '';
    }
    const date = new Date(dateString);
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    return year + '-' + month + '-' + day + 'T' + hours + ':' + minutes;
}

// Auto-dismiss Alerts
function autoDismissAlerts() {
    const alerts = document.querySelectorAll('.alert.auto-dismiss');
    
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
}

// Call on page load
document.addEventListener('DOMContentLoaded', autoDismissAlerts);

// Station Serial Number Validator
function validateSerialNumber(input) {
    const value = input.value.trim();
    const pattern = /^[A-Z]{2}-\d{4}$/;
    
    if (pattern.test(value)) {
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
        return true;
    } else {
        input.classList.remove('is-valid');
        input.classList.add('is-invalid');
        return false;
    }
}

// Username Validator
function validateUsername(input) {
    const value = input.value.trim();
    const pattern = /^[a-zA-Z0-9_]{3,50}$/;
    
    if (pattern.test(value)) {
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
        return true;
    } else {
        input.classList.remove('is-valid');
        input.classList.add('is-invalid');
        return false;
    }
}

// Email Validator
function validateEmail(input) {
    const value = input.value.trim();
    const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    if (pattern.test(value)) {
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
        return true;
    } else {
        input.classList.remove('is-valid');
        input.classList.add('is-invalid');
        return false;
    }
}

// Password Strength Checker
function checkPasswordStrength(password) {
    let strength = 0;
    
    if (password.length >= 6) {
        strength += 1;
    }
    if (password.length >= 10) {
        strength += 1;
    }
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) {
        strength += 1;
    }
    if (/\d/.test(password)) {
        strength += 1;
    }
    if (/[^a-zA-Z\d]/.test(password)) {
        strength += 1;
    }
    
    return strength;
}

// Update Password Strength Indicator
function updatePasswordStrength(inputId, indicatorId) {
    const input = document.getElementById(inputId);
    const indicator = document.getElementById(indicatorId);
    
    if (!input || !indicator) {
        return;
    }
    
    const strength = checkPasswordStrength(input.value);
    
    indicator.className = 'progress-bar';
    
    if (strength === 0) {
        indicator.style.width = '0%';
        indicator.classList.add('bg-secondary');
    } else if (strength <= 2) {
        indicator.style.width = '33%';
        indicator.classList.add('bg-danger');
        indicator.textContent = 'Schwach';
    } else if (strength <= 3) {
        indicator.style.width = '66%';
        indicator.classList.add('bg-warning');
        indicator.textContent = 'Mittel';
    } else {
        indicator.style.width = '100%';
        indicator.classList.add('bg-success');
        indicator.textContent = 'Stark';
    }
}

// Filter Table Rows
function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    const filter = input.value.toLowerCase();
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) {
        const row = rows[i];
        const cells = row.getElementsByTagName('td');
        let found = false;
        
        for (let j = 0; j < cells.length; j++) {
            const cell = cells[j];
            if (cell) {
                const textValue = cell.textContent || cell.innerText;
                if (textValue.toLowerCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
        }
        
        if (found) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    }
}

// Create Chart (for measurements display)
function createMeasurementChart(canvasId, labels, temperatureData, humidityData) {
    const ctx = document.getElementById(canvasId);
    
    if (!ctx) {
        return;
    }
    
    const isDarkTheme = document.body.classList.contains('dark-theme');
    const textColor = isDarkTheme ? '#E8E8E8' : '#2C3E2C';
    const gridColor = isDarkTheme ? 'rgba(232, 232, 232, 0.1)' : 'rgba(44, 62, 44, 0.1)';
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Temperatur (°C)',
                    data: temperatureData,
                    borderColor: '#89986D',
                    backgroundColor: 'rgba(137, 152, 109, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y'
                },
                {
                    label: 'Luftfeuchtigkeit (%)',
                    data: humidityData,
                    borderColor: '#9CAB84',
                    backgroundColor: 'rgba(156, 171, 132, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                legend: {
                    labels: {
                        color: textColor
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: textColor
                    },
                    grid: {
                        color: gridColor
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    ticks: {
                        color: textColor
                    },
                    grid: {
                        color: gridColor
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    ticks: {
                        color: textColor
                    },
                    grid: {
                        drawOnChartArea: false
                    }
                }
            }
        }
    });
}

// Show Loading Spinner
function showLoading(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.innerHTML = '<div class="text-center"><div class="spinner-border" role="status"><span class="visually-hidden">Laden...</span></div></div>';
    }
}

// Hide Loading Spinner
function hideLoading(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.innerHTML = '';
    }
}

// Copy to Clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        showToast('In Zwischenablage kopiert');
    }).catch(function(err) {
        console.error('Fehler beim Kopieren:', err);
    });
}

// Show Toast Notification
function showToast(message) {
    const toastContainer = document.getElementById('toastContainer');
    
    if (!toastContainer) {
        const container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'position-fixed bottom-0 end-0 p-3';
        container.style.zIndex = '11';
        document.body.appendChild(container);
    }
    
    const toastHtml = '<div class="toast" role="alert"><div class="toast-body">' + message + '</div></div>';
    document.getElementById('toastContainer').innerHTML = toastHtml;
    
    const toastElement = document.querySelector('.toast');
    const toast = new bootstrap.Toast(toastElement);
    toast.show();
}

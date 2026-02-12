// Kiahuho SACCO Management System
// Premium JavaScript File - Navy & Gold Theme

document.addEventListener('DOMContentLoaded', function() {
    
    // ===== INITIALIZE ALL COMPONENTS =====
    initSmoothScroll();
    initNavbarScroll();
    initPasswordToggle();
    initModalHandling();
    initCounters();
    initTooltips();
    initLoanCalculator();
    initCharts();
    initFormValidation();
    initDateTime();
    initDataTables();
    initNotifications();
    
});

// ===== CORE INITIALIZATION FUNCTIONS =====

function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]:not([href="#"])').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if(target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

function initNavbarScroll() {
    window.addEventListener('scroll', function() {
        const nav = document.querySelector('.navbar, nav');
        if(nav) {
            if(window.scrollY > 50) {
                nav.style.background = 'rgba(10, 25, 41, 0.98)';
                nav.style.backdropFilter = 'blur(20px)';
                nav.style.borderBottom = '1px solid rgba(201, 168, 76, 0.3)';
            } else {
                nav.style.background = 'rgba(10, 25, 41, 0.95)';
                nav.style.borderBottom = '1px solid rgba(201, 168, 76, 0.2)';
            }
        }
    });
}

function initPasswordToggle() {
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
    });
}

function initModalHandling() {
    // Open modal function
    window.openModal = function(modalId) {
        const modal = document.getElementById(modalId);
        if(modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            
            // Add animation class
            const modalContent = modal.querySelector('.modal-content');
            if(modalContent) {
                modalContent.style.animation = 'modalSlideIn 0.3s ease';
            }
        }
    };

    // Close modal function
    window.closeModal = function(modalId) {
        const modal = document.getElementById(modalId);
        if(modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    };

    // Close modal when clicking outside
    window.addEventListener('click', function(e) {
        if(e.target.classList.contains('modal')) {
            e.target.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });

    // Close modal with ESC key
    document.addEventListener('keydown', function(e) {
        if(e.key === 'Escape') {
            document.querySelectorAll('.modal').forEach(modal => {
                if(modal.style.display === 'flex') {
                    modal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
            });
        }
    });
}

// ===== COUNTER ANIMATIONS =====

function initCounters() {
    const counterElements = document.querySelectorAll('.stat-number, .counter');
    
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                const element = entry.target;
                const targetValue = parseFloat(element.getAttribute('data-target') || element.textContent.replace(/[^0-9.]/g, ''));
                const prefix = element.getAttribute('data-prefix') || '';
                const suffix = element.getAttribute('data-suffix') || '';
                
                if(!isNaN(targetValue)) {
                    animateCounter(element, targetValue, prefix, suffix);
                }
                counterObserver.unobserve(element);
            }
        });
    }, { threshold: 0.5, rootMargin: '0px' });

    counterElements.forEach(el => counterObserver.observe(el));
}

function animateCounter(element, target, prefix = '', suffix = '', duration = 2000) {
    let start = null;
    const startValue = 0;
    
    function step(timestamp) {
        if (!start) start = timestamp;
        const progress = Math.min((timestamp - start) / duration, 1);
        const easedProgress = 1 - Math.pow(1 - progress, 3); // Cubic ease-out
        const current = Math.floor(easedProgress * target);
        
        element.textContent = prefix + current.toLocaleString() + suffix;
        
        if (progress < 1) {
            window.requestAnimationFrame(step);
        } else {
            element.textContent = prefix + target.toLocaleString() + suffix;
        }
    }
    
    window.requestAnimationFrame(step);
}

// ===== LOAN CALCULATOR =====

function initLoanCalculator() {
    window.calculateLoan = function() {
        const amount = parseFloat(document.getElementById('loan_amount')?.value) || 0;
        const period = parseFloat(document.getElementById('repayment_period')?.value) || 0;
        const rate = parseFloat(document.getElementById('interest_rate')?.value) || 12;
        
        if(amount > 0 && period > 0) {
            const monthlyRate = rate / 100 / 12;
            const monthlyPayment = amount * monthlyRate * Math.pow(1 + monthlyRate, period) / (Math.pow(1 + monthlyRate, period) - 1);
            const totalRepayable = monthlyPayment * period;
            const totalInterest = totalRepayable - amount;
            
            // Update fields with gold formatting
            const monthlyEl = document.getElementById('monthly_installment');
            if(monthlyEl) {
                monthlyEl.value = 'KES ' + monthlyPayment.toFixed(2);
                monthlyEl.style.color = '#C9A84C';
                monthlyEl.style.fontWeight = '600';
            }
            
            const totalEl = document.getElementById('total_repayable');
            if(totalEl) {
                totalEl.value = 'KES ' + totalRepayable.toFixed(2);
                totalEl.style.color = '#C9A84C';
                totalEl.style.fontWeight = '600';
            }
            
            const interestEl = document.getElementById('total_interest');
            if(interestEl) {
                interestEl.value = 'KES ' + totalInterest.toFixed(2);
                interestEl.style.color = '#C9A84C';
                interestEl.style.fontWeight = '600';
            }
            
            // Show results container
            const resultsContainer = document.getElementById('loan-results');
            if(resultsContainer) {
                resultsContainer.style.display = 'block';
                resultsContainer.classList.add('animate-fade-in');
            }
        }
    };

    // Auto-calculate on input change
    ['loan_amount', 'repayment_period', 'interest_rate'].forEach(id => {
        const element = document.getElementById(id);
        if(element) {
            element.addEventListener('input', calculateLoan);
        }
    });
}

// ===== CHART INITIALIZATION =====

function initCharts() {
    // Contribution Chart
    const contributionCanvas = document.getElementById('contributions-chart');
    if(contributionCanvas && typeof Chart !== 'undefined') {
        const ctx = contributionCanvas.getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Monthly Contributions (KES)',
                    data: [45000, 52000, 48000, 61000, 55000, 67000],
                    backgroundColor: 'rgba(201, 168, 76, 0.2)',
                    borderColor: '#C9A84C',
                    borderWidth: 2,
                    borderRadius: 6,
                    hoverBackgroundColor: 'rgba(201, 168, 76, 0.3)',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#9AA8B9',
                            font: { family: 'DM Sans', size: 12 }
                        }
                    }
                },
                scales: {
                    y: {
                        grid: { color: 'rgba(201, 168, 76, 0.1)' },
                        ticks: { color: '#9AA8B9' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#9AA8B9' }
                    }
                }
            }
        });
    }

    // Loan Portfolio Chart
    const loanCanvas = document.getElementById('loans-chart');
    if(loanCanvas && typeof Chart !== 'undefined') {
        const ctx = loanCanvas.getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Active', 'Repaid', 'Pending', 'Defaulted'],
                datasets: [{
                    data: [65, 20, 10, 5],
                    backgroundColor: ['#C9A84C', '#2D6A4F', '#F57C00', '#D32F2F'],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#9AA8B9',
                            font: { family: 'DM Sans', size: 12 }
                        }
                    }
                }
            }
        });
    }
}

// ===== DATA TABLES =====

function initDataTables() {
    // Add search functionality to tables
    document.querySelectorAll('.data-table').forEach(table => {
        const searchInput = document.createElement('input');
        searchInput.type = 'text';
        searchInput.placeholder = 'Search records...';
        searchInput.className = 'form-control table-search';
        searchInput.style.cssText = `
            margin-bottom: 1.5rem;
            width: 300px;
            background: var(--navy-deep);
            border: 1px solid var(--border-gold);
            color: white;
        `;
        
        const parent = table.parentElement;
        if(parent && !parent.querySelector('.table-search')) {
            parent.insertBefore(searchInput, table);
            
            searchInput.addEventListener('keyup', function() {
                const value = this.value.toLowerCase();
                const rows = table.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(value) ? '' : 'none';
                });
            });
        }
    });
}

// ===== NOTIFICATIONS =====

function initNotifications() {
    window.showNotification = function(message, type = 'success', duration = 5000) {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.style.cssText = `
            position: fixed;
            top: 100px;
            right: 30px;
            padding: 1rem 2rem;
            background: var(--navy-dark);
            border: 1px solid var(--border-gold);
            border-left: 4px solid ${type === 'success' ? '#2D6A4F' : type === 'error' ? '#D32F2F' : '#F57C00'};
            border-radius: 8px;
            color: white;
            display: flex;
            align-items: center;
            gap: 1rem;
            z-index: 9999;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            animation: slideInRight 0.3s ease;
            font-family: 'DM Sans', sans-serif;
        `;
        
        const icon = document.createElement('i');
        icon.className = `fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}`;
        icon.style.color = type === 'success' ? '#2D6A4F' : type === 'error' ? '#D32F2F' : '#F57C00';
        
        const text = document.createElement('span');
        text.textContent = message;
        
        notification.appendChild(icon);
        notification.appendChild(text);
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, duration);
    };
}

// ===== FORM VALIDATION =====

function initFormValidation() {
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', event => {
            if(!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                
                // Highlight invalid fields
                form.querySelectorAll(':invalid').forEach(field => {
                    field.style.borderColor = '#D32F2F';
                    field.style.boxShadow = '0 0 0 3px rgba(211, 47, 47, 0.1)';
                });
            }
            form.classList.add('was-validated');
        }, false);
        
        // Remove error styling on input
        form.querySelectorAll('input, select, textarea').forEach(field => {
            field.addEventListener('input', function() {
                this.style.borderColor = 'var(--border-gold)';
                this.style.boxShadow = 'none';
            });
        });
    });
}

// ===== DATE & TIME =====

function initDateTime() {
    function updateDateTime() {
        const dateTimeElements = document.querySelectorAll('.date-time');
        if(dateTimeElements.length > 0) {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric'
            };
            const timeOptions = {
                hour: '2-digit',
                minute: '2-digit'
            };
            const formattedDate = now.toLocaleDateString('en-US', options);
            const formattedTime = now.toLocaleTimeString('en-US', timeOptions);
            
            dateTimeElements.forEach(el => {
                el.innerHTML = `
                    <i class="fas fa-calendar-alt" style="color: #C9A84C;"></i>
                    <span>${formattedDate}</span>
                    <i class="fas fa-clock" style="color: #C9A84C; margin-left: 12px;"></i>
                    <span>${formattedTime}</span>
                `;
            });
        }
    }
    
    updateDateTime();
    setInterval(updateDateTime, 60000);
}

// ===== TOOLTIPS =====

function initTooltips() {
    const tooltips = document.querySelectorAll('[data-tooltip]');
    tooltips.forEach(el => {
        el.addEventListener('mouseenter', function(e) {
            const tooltip = document.createElement('div');
            tooltip.className = 'custom-tooltip';
            tooltip.textContent = this.dataset.tooltip;
            tooltip.style.cssText = `
                position: fixed;
                background: var(--navy-dark);
                border: 1px solid var(--border-gold);
                color: white;
                padding: 0.5rem 1rem;
                border-radius: 6px;
                font-size: 0.8rem;
                z-index: 10000;
                pointer-events: none;
                box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                animation: fadeIn 0.2s ease;
            `;
            
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
            
            this.addEventListener('mouseleave', function() {
                tooltip.remove();
            }, { once: true });
        });
    });
}

// ===== REPORT FUNCTIONS =====

window.printReport = function(reportId, title = 'SACCO Report') {
    const printContent = document.getElementById(reportId);
    if(printContent) {
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
                <head>
                    <title>Kiahuho SACCO - ${title}</title>
                    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
                    <style>
                        * { margin: 0; padding: 0; box-sizing: border-box; }
                        body { 
                            font-family: 'DM Sans', sans-serif; 
                            padding: 40px; 
                            background: white;
                            color: #0D1B2A;
                        }
                        .report-header { 
                            text-align: center; 
                            margin-bottom: 40px;
                            padding-bottom: 20px;
                            border-bottom: 2px solid #C9A84C;
                        }
                        .report-title {
                            font-family: 'Playfair Display', serif;
                            font-size: 2rem;
                            font-weight: 900;
                            color: #0A1929;
                            margin-bottom: 10px;
                        }
                        .report-subtitle {
                            color: #666;
                            font-size: 0.9rem;
                        }
                        table { 
                            width: 100%; 
                            border-collapse: collapse; 
                            margin-top: 20px;
                        }
                        th { 
                            background: #0A1929;
                            color: #C9A84C;
                            padding: 12px; 
                            text-align: left; 
                            font-weight: 600;
                        }
                        td { 
                            padding: 12px; 
                            border-bottom: 1px solid #ddd; 
                        }
                        .footer {
                            margin-top: 40px;
                            text-align: center;
                            color: #666;
                            font-size: 0.8rem;
                            padding-top: 20px;
                            border-top: 1px solid #ddd;
                        }
                        @media print {
                            .no-print { display: none; }
                            body { padding: 20px; }
                        }
                    </style>
                </head>
                <body>
                    <div class="report-header">
                        <div class="report-title">Kiahuho SACCO</div>
                        <div class="report-subtitle">${title} · Generated on ${new Date().toLocaleDateString()}</div>
                    </div>
                    ${printContent.outerHTML}
                    <div class="footer">
                        <p>Kiahuho SACCO Management System · Developed by Antony Njihia</p>
                        <p class="no-print" style="margin-top: 20px;">
                            <button onclick="window.print()" style="
                                background: #C9A84C;
                                color: #0A1929;
                                border: none;
                                padding: 12px 24px;
                                border-radius: 8px;
                                font-weight: 600;
                                cursor: pointer;
                            ">🖨️ Print Report</button>
                        </p>
                    </div>
                </body>
            </html>
        `);
        printWindow.document.close();
    }
};

window.exportToCSV = function(tableId, filename = 'sacco-export.csv') {
    const table = document.getElementById(tableId);
    if(table) {
        let csv = [];
        const rows = table.querySelectorAll('tr');
        
        rows.forEach(row => {
            const cols = row.querySelectorAll('td, th');
            const rowData = Array.from(cols).map(col => {
                return '"' + col.innerText.replace(/"/g, '""').replace(/,/g, '') + '"';
            });
            csv.push(rowData.join(','));
        });
        
        const csvContent = csv.join('\n');
        const blob = new Blob(["\uFEFF" + csvContent], { type: 'text/csv;charset=utf-8;' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        a.style.display = 'none';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
        
        showNotification('Report exported successfully!', 'success');
    }
};

// ===== DASHBOARD FUNCTIONS =====

window.loadDashboardStats = function() {
    // This would typically fetch data from server
    // For now, we'll animate the existing stats
    document.querySelectorAll('.stat-card').forEach((card, index) => {
        setTimeout(() => {
            card.style.animation = 'slideUp 0.6s ease';
            card.style.opacity = '1';
        }, index * 100);
    });
};

window.refreshDashboard = function() {
    showNotification('Refreshing dashboard data...', 'info');
    setTimeout(() => {
        window.location.reload();
    }, 1000);
};

// ===== ANIMATION STYLES =====

// Add animation keyframes to document
const style = document.createElement('style');
style.textContent = `
    @keyframes modalSlideIn {
        from {
            transform: translateY(30px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }

    @keyframes slideUp {
        from {
            transform: translateY(20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    .animate-fade-in {
        animation: fadeIn 0.6s ease;
    }

    .animate-slide-up {
        animation: slideUp 0.6s ease;
    }

    .animate-pulse {
        animation: pulse 2s infinite;
    }

    /* Loading Spinner */
    .spinner {
        width: 40px;
        height: 40px;
        border: 3px solid rgba(201, 168, 76, 0.1);
        border-top-color: #C9A84C;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #0A1929;
    }

    ::-webkit-scrollbar-thumb {
        background: #C9A84C;
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #D4B45C;
    }
`;

document.head.appendChild(style);

// Initialize dashboard when page loads
window.addEventListener('load', function() {
    // Add animation classes to elements
    document.querySelectorAll('.stat-card, .feature-card, .dashboard-section').forEach((el, i) => {
        el.classList.add('animate-slide-up');
        el.style.animationDelay = (i * 0.1) + 's';
    });
    
    // Initialize tooltips
    initTooltips();
    
    // Log successful initialization
    console.log('✅ Kiahuho SACCO Management System initialized successfully');
});

export default {
    showNotification,
    calculateLoan,
    printReport,
    exportToCSV,
    refreshDashboard
};

// Updated switchUserType function to set hidden field
function switchUserType(type, event) {
    event.preventDefault();
    // ...
    document.getElementById('user_type').value = type;
    // ...
}

// Set default user type on page load
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('user_type').value = 'admin';
});
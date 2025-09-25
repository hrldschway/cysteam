document.addEventListener('DOMContentLoaded', function() {
    // Initialize datepicker
    initializeDatepicker();
    
    // Initialize smooth scrolling
    initializeSmoothScrolling();
    
    // Initialize tooltips
    initializeTooltips();
    
    // Initialize form enhancements
    initializeFormEnhancements();
    
    // Listen for Livewire updates
    setupLivewireListeners();
});

function initializeDatepicker() {
    // Initialize datepicker for disburse date
    const datepickers = document.querySelectorAll('.datepicker');
    datepickers.forEach(function(element) {
        if (typeof flatpickr !== 'undefined') {
            flatpickr(element, {
                dateFormat: "m/d/Y",
                allowInput: true,
                defaultDate: new Date(),
                theme: "material_blue"
            });
        } else {
            // Fallback to basic date input
            element.type = 'date';
        }
    });
}

function initializeSmoothScrolling() {
    // Smooth scroll to payable transactions when partner is selected
    document.addEventListener('partner-selected', function() {
        setTimeout(function() {
            const payableSection = document.querySelector('.payable-transactions-list');
            if (payableSection) {
                payableSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }, 300);
    });
}

function initializeTooltips() {
    // Initialize Bootstrap tooltips if available
    if (typeof bootstrap !== 'undefined') {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
}

function initializeFormEnhancements() {
    // Auto-format currency inputs
    const currencyInputs = document.querySelectorAll('input[type="number"]');
    currencyInputs.forEach(function(input) {
        input.addEventListener('blur', function() {
            if (this.value) {
                const value = parseFloat(this.value);
                if (!isNaN(value)) {
                    this.value = value.toFixed(2);
                }
            }
        });
    });

    // Enhanced search functionality
    const searchInput = document.querySelector('input[wire\\:model\\.debounce\\.300ms="partnerSearch"]');
    if (searchInput) {
        searchInput.addEventListener('focus', function() {
            this.parentElement.classList.add('search-focused');
        });
        
        searchInput.addEventListener('blur', function() {
            setTimeout(() => {
                this.parentElement.classList.remove('search-focused');
            }, 200);
        });
    }

    // Enhanced transaction selection
    const transactionItems = document.querySelectorAll('.transaction-item');
    transactionItems.forEach(function(item) {
        item.addEventListener('click', function(e) {
            if (e.target.type !== 'checkbox') {
                const checkbox = this.querySelector('input[type="checkbox"]');
                if (checkbox) {
                    checkbox.click();
                }
            }
        });
    });
}

function setupLivewireListeners() {
    // Listen for Livewire events
    document.addEventListener('livewire:load', function () {
        // Reinitialize components after Livewire loads
        initializeDatepicker();
        initializeFormEnhancements();
    });

    document.addEventListener('livewire:update', function () {
        // Reinitialize components after Livewire updates
        initializeDatepicker();
        initializeFormEnhancements();
        
        // Animate new elements
        animateNewElements();
    });

    // Listen for custom Livewire events
    window.addEventListener('partner-selected', function(event) {
        // Animate partner details appearance
        const partnerDetails = document.querySelector('.partner-details-card');
        if (partnerDetails) {
            partnerDetails.style.opacity = '0';
            partnerDetails.style.transform = 'translateY(20px)';
            
            setTimeout(function() {
                partnerDetails.style.transition = 'all 0.5s ease';
                partnerDetails.style.opacity = '1';
                partnerDetails.style.transform = 'translateY(0)';
            }, 100);
        }

        // Animate payment section
        const paymentSection = document.querySelector('.payment-section');
        if (paymentSection) {
            paymentSection.style.opacity = '0';
            paymentSection.style.transform = 'translateY(20px)';
            
            setTimeout(function() {
                paymentSection.style.transition = 'all 0.5s ease 0.2s';
                paymentSection.style.opacity = '1';
                paymentSection.style.transform = 'translateY(0)';
            }, 200);
        }
    });

    window.addEventListener('disbursement-created', function(event) {
        // Show success animation
        showSuccessAnimation();
        
        // Reset form animations
        resetFormAnimations();
    });
}

function animateNewElements() {
    // Animate transaction items
    const transactionItems = document.querySelectorAll('.transaction-item');
    transactionItems.forEach(function(item, index) {
        item.style.animationDelay = `${index * 0.1}s`;
        item.classList.add('animate-fade-in');
    });
}

function showSuccessAnimation() {
    // Create success notification
    const notification = document.createElement('div');
    notification.className = 'success-notification';
    notification.innerHTML = `
        <div class="success-content">
            <i class="fas fa-check-circle"></i>
            <span>Disbursement Created Successfully!</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(function() {
        notification.classList.add('show');
    }, 100);
    
    // Remove after delay
    setTimeout(function() {
        notification.classList.remove('show');
        setTimeout(function() {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

function resetFormAnimations() {
    const animatedElements = document.querySelectorAll('.partner-details-card, .payment-section');
    animatedElements.forEach(function(element) {
        element.style.transition = 'none';
        element.style.opacity = '';
        element.style.transform = '';
    });
}

// Utility functions
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP'
    }).format(amount);
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Enhanced search with keyboard navigation
document.addEventListener('keydown', function(e) {
    const searchResults = document.querySelector('.position-absolute.w-100.mt-1.bg-white');
    if (!searchResults || !searchResults.style.display !== 'none') return;
    
    const items = searchResults.querySelectorAll('.dropdown-item-custom');
    let currentIndex = Array.from(items).findIndex(item => item.classList.contains('active'));
    
    switch(e.key) {
        case 'ArrowDown':
            e.preventDefault();
            currentIndex = currentIndex < items.length - 1 ? currentIndex + 1 : 0;
            updateActiveItem(items, currentIndex);
            break;
        case 'ArrowUp':
            e.preventDefault();
            currentIndex = currentIndex > 0 ? currentIndex - 1 : items.length - 1;
            updateActiveItem(items, currentIndex);
            break;
        case 'Enter':
            e.preventDefault();
            if (currentIndex >= 0 && items[currentIndex]) {
                items[currentIndex].click();
            }
            break;
        case 'Escape':
            searchResults.style.display = 'none';
            break;
    }
});

function updateActiveItem(items, activeIndex) {
    items.forEach((item, index) => {
        if (index === activeIndex) {
            item.classList.add('active', 'bg-primary', 'text-white');
        } else {
            item.classList.remove('active', 'bg-primary', 'text-white');
        }
    });
}

// CSS Animations (injected via JavaScript)
const animationStyles = `
<style>
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideIn {
    from {
        transform: translateX(-100%);
    }
    to {
        transform: translateX(0);
    }
}

@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
    100% {
        transform: scale(1);
    }
}

.animate-fade-in {
    animation: fadeIn 0.5s ease forwards;
}

.animate-slide-in {
    animation: slideIn 0.3s ease forwards;
}

.search-focused {
    transform: scale(1.02);
    transition: transform 0.2s ease;
}

.success-notification {
    position: fixed;
    top: 20px;
    right: 20px;
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    padding: 15px 25px;
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(40, 167, 69, 0.3);
    transform: translateX(100%);
    transition: transform 0.3s ease;
    z-index: 9999;
}

.success-notification.show {
    transform: translateX(0);
}

.success-content {
    display: flex;
    align-items: center;
    gap: 10px;
}

.success-content i {
    font-size: 1.2em;
}

.transaction-item.selected {
    animation: pulse 0.3s ease;
}

.dropdown-item-custom.active {
    background-color: #667eea !important;
    color: white !important;
}

.form-control:focus {
    animation: pulse 0.3s ease;
}

@media (prefers-reduced-motion: reduce) {
    * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}
</style>
`;

// Inject animations
document.head.insertAdjacentHTML('beforeend', animationStyles);
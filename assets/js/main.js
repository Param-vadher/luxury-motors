// Luxury Motors - Main JavaScript File

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== '#' && document.querySelector(href)) {
            e.preventDefault();
            document.querySelector(href).scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

// Navbar Scroll Effect
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar-premium');
    if (navbar) {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }
});

// Form Validation Helper
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    let isValid = true;
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            isValid = false;
            input.classList.add('is-invalid');
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

// Email Validation
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Phone Validation (Indian format)
function validatePhone(phone) {
    let normalized = String(phone || '').replace(/\D/g, '');

    if (normalized.length === 12 && normalized.startsWith('91')) {
        normalized = normalized.slice(2);
    } else if (normalized.length === 11 && normalized.startsWith('0')) {
        normalized = normalized.slice(1);
    }

    const re = /^[6-9]\d{9}$/;
    return re.test(normalized);
}

// Password Strength Checker
function checkPasswordStrength(password) {
    let strength = 0;
    if (password.length >= 8) strength++;
    if (password.match(/[a-z]+/)) strength++;
    if (password.match(/[A-Z]+/)) strength++;
    if (password.match(/[0-9]+/)) strength++;
    if (password.match(/[$@#&!]+/)) strength++;
    
    return strength;
}

// Display password strength
function displayPasswordStrength(password, elementId) {
    const strength = checkPasswordStrength(password);
    const element = document.getElementById(elementId);
    if (!element) return;
    
    const strengthText = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
    const strengthColor = ['#dc3545', '#fd7e14', '#ffc107', '#20c997', '#28a745'];
    
    if (password.length === 0) {
        element.innerHTML = '';
        return;
    }
    
    element.innerHTML = `<small style="color: ${strengthColor[strength - 1]}">Password Strength: ${strengthText[strength - 1]}</small>`;
}

// Car Filter Function (for showroom page)
function filterCars() {
    const searchInput = document.getElementById('searchInput');
    const bodyType = document.getElementById('bodyTypeFilter');
    const fuelType = document.getElementById('fuelTypeFilter');
    const priceRange = document.getElementById('priceRangeFilter');
    
    const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
    const selectedBodyType = bodyType ? bodyType.value.toLowerCase() : '';
    const selectedFuelType = fuelType ? fuelType.value.toLowerCase() : '';
    const selectedPriceRange = priceRange ? priceRange.value : '';
    
    const carCards = document.querySelectorAll('.car-card-item');
    
    carCards.forEach(card => {
        const carName = card.getAttribute('data-name').toLowerCase();
        const carBodyType = card.getAttribute('data-body').toLowerCase();
        const carFuelType = card.getAttribute('data-fuel').toLowerCase();
        const carPrice = parseFloat(card.getAttribute('data-price'));
        
        let showCard = true;
        
        // Search filter
        if (searchTerm && !carName.includes(searchTerm)) {
            showCard = false;
        }
        
        // Body type filter
        if (selectedBodyType && carBodyType !== selectedBodyType) {
            showCard = false;
        }
        
        // Fuel type filter
        if (selectedFuelType && !carFuelType.includes(selectedFuelType)) {
            showCard = false;
        }
        
        // Price range filter
        if (selectedPriceRange) {
            const [min, max] = selectedPriceRange.split('-').map(Number);
            if (max) {
                if (carPrice < min || carPrice > max) {
                    showCard = false;
                }
            } else {
                if (carPrice < min) {
                    showCard = false;
                }
            }
        }
        
        // Show or hide card
        if (showCard) {
            card.style.display = 'block';
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'scale(1)';
            }, 10);
        } else {
            card.style.opacity = '0';
            card.style.transform = 'scale(0.9)';
            setTimeout(() => {
                card.style.display = 'none';
            }, 300);
        }
    });
    
    // Check if no cars are visible
    const visibleCars = document.querySelectorAll('.car-card-item[style*="display: block"]');
    const noResultsDiv = document.getElementById('noResults');
    if (noResultsDiv) {
        if (visibleCars.length === 0) {
            noResultsDiv.style.display = 'block';
        } else {
            noResultsDiv.style.display = 'none';
        }
    }
}

// Reset Filters
function resetFilters() {
    const searchInput = document.getElementById('searchInput');
    const bodyType = document.getElementById('bodyTypeFilter');
    const fuelType = document.getElementById('fuelTypeFilter');
    const priceRange = document.getElementById('priceRangeFilter');
    
    if (searchInput) searchInput.value = '';
    if (bodyType) bodyType.value = '';
    if (fuelType) fuelType.value = '';
    if (priceRange) priceRange.value = '';
    
    filterCars();
}

// Initialize tooltips (Bootstrap 5)
document.addEventListener('DOMContentLoaded', function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});

// Form submit with loading state
function submitFormWithLoading(formId, buttonId) {
    const form = document.getElementById(formId);
    const button = document.getElementById(buttonId);
    
    if (!form || !button) return;
    
    form.addEventListener('submit', function() {
        button.disabled = true;
        button.innerHTML = '<span class="loading"></span> Processing...';
    });
}

// Confirm before delete/cancel
function confirmAction(message) {
    return confirm(message || 'Are you sure you want to proceed?');
}

// Format Indian Currency
function formatIndianCurrency(amount) {
    return '₹' + amount.toLocaleString('en-IN');
}

// Date picker min date (today)
document.addEventListener('DOMContentLoaded', function() {
    const datePickers = document.querySelectorAll('input[type="date"]');
    const today = new Date().toISOString().split('T')[0];
    datePickers.forEach(picker => {
        if (!picker.hasAttribute('min')) {
            picker.setAttribute('min', today);
        }
    });
});

// Print functionality
function printPage() {
    window.print();
}

// Back to top button
window.addEventListener('scroll', function() {
    const backToTop = document.getElementById('backToTop');
    if (backToTop) {
        if (window.pageYOffset > 300) {
            backToTop.style.display = 'block';
        } else {
            backToTop.style.display = 'none';
        }
    }
});

function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Image lazy loading fallback
document.addEventListener('DOMContentLoaded', function() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                imageObserver.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
});

// Console log to prevent errors
console.log('Luxury Motors Portal - Loaded Successfully');

// Main JavaScript file for Online Computer Store

// Get base URL from body data attribute or default to '/'
function getBaseUrl() {
    const body = document.body;
    if (body && body.dataset.baseUrl) {
        return body.dataset.baseUrl;
    }
    // Try to determine from current path
    const path = window.location.pathname;
    if (path.includes('/admin/')) {
        return path.substring(0, path.indexOf('/admin/') + 1);
    }
    return '/';
}

// Update cart count in navbar
function updateCartCount() {
    const baseUrl = getBaseUrl();
    fetch(baseUrl + 'api/get_cart_count.php')
        .then(response => response.json())
        .then(data => {
            const cartCount = document.getElementById('cart-count');
            if (cartCount) {
                if (data.count > 0) {
                    cartCount.textContent = data.count;
                    cartCount.style.display = 'inline';
                } else {
                    cartCount.style.display = 'none';
                }
            }
        })
        .catch(error => console.error('Error updating cart count:', error));
}

// Add to cart with AJAX
function addToCart(productId, quantity = 1) {
    const baseUrl = getBaseUrl();
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    
    fetch(baseUrl + 'api/add_to_cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Product added to cart!', 'success');
            updateCartCount();
        } else {
            showAlert(data.message || 'Error adding product to cart', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('An error occurred. Please try again.', 'danger');
    });
}

// Remove from cart
function removeFromCart(cartId) {
    if (!confirm('Are you sure you want to remove this item from cart?')) {
        return;
    }
    
    const baseUrl = getBaseUrl();
    const formData = new FormData();
    formData.append('cart_id', cartId);
    
    fetch(baseUrl + 'api/remove_from_cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            showAlert(data.message || 'Error removing item', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('An error occurred. Please try again.', 'danger');
    });
}

// Update cart quantity
function updateCartQuantity(cartId, quantity) {
    if (quantity < 1) {
        removeFromCart(cartId);
        return;
    }
    
    const baseUrl = getBaseUrl();
    const formData = new FormData();
    formData.append('cart_id', cartId);
    formData.append('quantity', quantity);
    
    fetch(baseUrl + 'api/update_cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            showAlert(data.message || 'Error updating cart', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('An error occurred. Please try again.', 'danger');
    });
}

// Show alert message
function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.setAttribute('role', 'alert');
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.container');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);
        
        // Auto dismiss after 3 seconds
        setTimeout(() => {
            alertDiv.remove();
        }, 3000);
    }
}

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return false;
    }
    return true;
}

// Search functionality
function searchProducts() {
    const baseUrl = getBaseUrl();
    const searchTerm = document.getElementById('search-input')?.value;
    if (searchTerm) {
        window.location.href = `${baseUrl}products.php?search=${encodeURIComponent(searchTerm)}`;
    }
}

// Filter by category
function filterByCategory(category) {
    const baseUrl = getBaseUrl();
    window.location.href = `${baseUrl}products.php?category=${encodeURIComponent(category)}`;
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Update cart count if user is logged in
    const userId = document.body.getAttribute('data-user-id');
    if (userId) {
        updateCartCount();
    }
    
    // Enable Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});


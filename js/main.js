// Add to Cart Function
function addToCart(productId) {
    const xhttp = new XMLHttpRequest();
    
    xhttp.onload = function() {
        const response = JSON.parse(this.responseText);
        if (response.success) {
            showNotification('✅ Product added to cart!', 'success');
            updateCartBadge();
        } else {
            if (response.message === 'not_logged_in') {
                showNotification('❌ Please login to add items to cart', 'error');
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 1500);
            } else {
                showNotification('❌ ' + response.message, 'error');
            }
        }
    };
    
    xhttp.open('POST', 'add_to_cart.php');
    xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhttp.send('product_id=' + productId + '&quantity=1');
}

// Update Cart Badge
function updateCartBadge() {
    const xhttp = new XMLHttpRequest();
    
    xhttp.onload = function() {
        const count = this.responseText;
        const cartLink = document.querySelector('.cart-badge');
        if (cartLink) {
            cartLink.textContent = count;
        }
    };
    
    xhttp.open('GET', 'get_cart_count.php');
    xhttp.send();
}

// Show Notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${type === 'success' ? '#d4edda' : type === 'error' ? '#f8d7da' : '#d1ecf1'};
        color: ${type === 'success' ? '#155724' : type === 'error' ? '#721c24' : '#0c5460'};
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 9999;
        animation: slideIn 0.3s ease-out;
        max-width: 300px;
    `;
    
    notification.textContent = message;
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Animation styles
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(100px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideOut {
        from {
            opacity: 1;
            transform: translateX(0);
        }
        to {
            opacity: 0;
            transform: translateX(100px);
        }
    }
`;
document.head.appendChild(style);

// Search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('.search-bar input');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const query = this.value;
                window.location.href = 'search.php?q=' + encodeURIComponent(query);
            }
        });

        document.querySelector('.search-bar button').addEventListener('click', function() {
            const query = searchInput.value;
            window.location.href = 'search.php?q=' + encodeURIComponent(query);
        });
    }

    // Lazy load images
    const images = document.querySelectorAll('img[src*="placeholder"]');
    images.forEach(img => {
        img.addEventListener('error', function() {
            this.src = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 300 300%22%3E%3Crect fill=%22%23ddd%22 width=%22300%22 height=%22300%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 font-size=%2248%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22 fill=%22%23999%22%3E📦%3C/text%3E%3C/svg%3E';
        });
    });
});

// Remove item from cart
function removeFromCart(cartId, button) {
    if (confirm('Are you sure you want to remove this item?')) {
        const xhttp = new XMLHttpRequest();
        
        xhttp.onload = function() {
            const response = JSON.parse(this.responseText);
            if (response.success) {
                button.closest('tr').remove();
                showNotification('✅ Item removed from cart', 'success');
                location.reload();
            } else {
                showNotification('❌ Unable to remove item', 'error');
            }
        };
        
        xhttp.open('POST', 'remove_from_cart.php');
        xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        xhttp.send('cart_id=' + cartId);
    }
}

// Update cart quantity
function updateQuantity(cartId, quantity) {
    if (quantity < 1) {
        removeFromCart(cartId, event.target);
        return;
    }
    
    const xhttp = new XMLHttpRequest();
    
    xhttp.onload = function() {
        const response = JSON.parse(this.responseText);
        if (response.success) {
            location.reload();
        }
    };
    
    xhttp.open('POST', 'update_cart.php');
    xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhttp.send('cart_id=' + cartId + '&quantity=' + quantity);
}

// Form validation
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const re = /^[0-9]{10,}$/;
    return re.test(phone);
}

// Smooth scroll
function smoothScroll(target) {
    const element = document.querySelector(target);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth' });
    }
}

// Format price
function formatPrice(price) {
    return '৳' + price.toLocaleString('en-BD');
}

// Password strength checker
function checkPasswordStrength(password) {
    let strength = 0;
    
    if (password.length >= 8) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^a-zA-Z0-9]/.test(password)) strength++;
    
    return strength;
}

// Toggle password visibility
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    if (input.type === 'password') {
        input.type = 'text';
    } else {
        input.type = 'password';
    }
}

console.log('✅ Daraz JS loaded successfully');

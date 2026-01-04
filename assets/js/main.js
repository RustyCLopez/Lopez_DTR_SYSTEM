// DTR System JavaScript Functions

// Function to handle user deletion confirmation
function confirmDelete() {
    return confirm('Are you sure you want to delete this user? This action cannot be undone.');
}

// Function to handle account deletion confirmation
function confirmAccountDelete() {
    return confirm('Are you sure you want to delete your account? This action cannot be undone and all your data will be permanently removed.');
}

// Function to handle form submissions with loading states
function setLoadingState(button, loadingText) {
    const originalText = button.innerHTML;
    button.innerHTML = `<span class="loading"></span> ${loadingText}`;
    button.disabled = true;
    
    // Reset after 3 seconds (or when the request completes)
    setTimeout(() => {
        button.innerHTML = originalText;
        button.disabled = false;
    }, 3000);
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Add event listeners for delete confirmations
    const deleteButtons = document.querySelectorAll('.delete-confirm');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirmDelete()) {
                e.preventDefault();
            }
        });
    });
    
    // Add event listeners for account deletion
    const accountDeleteButtons = document.querySelectorAll('.account-delete-confirm');
    accountDeleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirmAccountDelete()) {
                e.preventDefault();
            }
        });
    });
});

// Function to handle search form submission
function handleSearch() {
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput && searchInput.value.trim() === '') {
        // If search is empty, redirect to clear search
        window.location.href = window.location.pathname;
        return false;
    }
    return true;
}

// Function to handle sorting
function handleSort(column, currentSort, currentOrder) {
    const newOrder = (currentSort === column && currentOrder === 'asc') ? 'desc' : 'asc';
    const searchParams = new URLSearchParams(window.location.search);
    searchParams.set('sort', column);
    searchParams.set('order', newOrder);
    
    window.location.search = searchParams.toString();
}

// Add smooth scrolling for navigation
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});
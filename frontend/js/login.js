// Login functionality
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('login-form');
    const errorMessage = document.getElementById('error-message');
    
    if (loginForm) {
        // Remove the event listener that was preventing form submission
        // The form will now submit to the backend login.php file
        // We'll keep the basic validation but remove the simulated login
        loginForm.addEventListener('submit', function(e) {
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            // Simple validation
            if (!username || !password) {
                e.preventDefault();
                showError('Please enter both username and password.');
                return false;
            }
            
            // If validation passes, let the form submit normally to login.php
            // The backend will handle authentication
        });
    }
    
    function showError(message) {
        errorMessage.textContent = message;
        errorMessage.style.display = 'block';
        
        // Hide error after 5 seconds
        setTimeout(() => {
            errorMessage.style.display = 'none';
        }, 5000);
    }
});
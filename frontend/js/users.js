/**
 * users.js
 * Handles the client-side logic for User Management:
 * Fetching, Displaying, Adding, Editing, and Deleting users via AJAX
 * communicating with userdataprocess.php.
 */

document.addEventListener('DOMContentLoaded', () => {
    // DOM Elements
    const userFormContainer = document.getElementById('user-form-container');
    const userForm = document.getElementById('user-form');
    const formTitle = document.getElementById('form-title');
    const addUserBtn = document.getElementById('add-user-btn');
    const cancelBtn = document.getElementById('cancel-btn');
    const usersTableBody = document.querySelector('#users-table tbody');
    const userIdInput = document.getElementById('user-id');
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    const roleInput = document.getElementById('role');

    // --- Utility Functions ---

    /**
     * Shows a simple alert message.
     * @param {string} message - The message to display.
     * @param {string} type - 'success' or 'error'.
     */
    function showAlert(message, type = 'success') {
        // In a production app, replace this with a better UI notification
        alert(`${type.toUpperCase()}: ${message}`); 
    }

    /**
     * Resets the form and prepares it for a new user.
     */
    function resetForm() {
        userForm.reset();
        userIdInput.value = '';
        formTitle.textContent = 'Add New User';
        passwordInput.placeholder = '';
        passwordInput.setAttribute('required', 'required'); // Password required for NEW user
        passwordInput.value = ''; // Ensure password field is truly empty
        userForm.querySelector('button[type="submit"]').textContent = 'Save User';
    }
    
    // --- Core Interaction Functions ---

    /**
     * Fetches all users from the backend using the 'fetch' action.
     */
    async function fetchUsers() {
        usersTableBody.innerHTML = '<tr><td colspan="4">Loading users...</td></tr>';
        try {
            const response = await fetch('../backend/includes/userdataprocess.php?action=fetch');
            const result = await response.json();

            if (result.success) {
                renderUsers(result.data);
            } else {
                showAlert(result.message, 'error');
                usersTableBody.innerHTML = `<tr><td colspan="4">Error: ${result.message}</td></tr>`;
            }
        } catch (error) {
            console.error('Fetch Users Error:', error);
            showAlert('Network error occurred while fetching users.', 'error');
            usersTableBody.innerHTML = '<tr><td colspan="4">Could not connect to the server.</td></tr>';
        }
    }

    /**
     * Renders the user data into the HTML table.
     * @param {Array<Object>} users - Array of user objects.
     */
    function renderUsers(users) {
        usersTableBody.innerHTML = '';
        if (users.length === 0) {
            usersTableBody.innerHTML = '<tr><td colspan="4">No users found.</td></tr>';
            return;
        }

        users.forEach(user => {
            const row = usersTableBody.insertRow();
            row.insertCell().textContent = user.username;
            row.insertCell().textContent = user.role.charAt(0).toUpperCase() + user.role.slice(1);
            row.insertCell().textContent = user.created_at ? user.created_at.substring(0, 10) : 'N/A';
            
            const actionsCell = row.insertCell();
            actionsCell.innerHTML = `
                <button class="btn-secondary edit-btn" data-id="${user.id}" 
                        data-username="${user.username}" data-role="${user.role}">Edit</button>
                <button class="btn-danger delete-btn" data-id="${user.id}">Delete</button>
            `;
        });
    }

    /**
     * Deletes a user via AJAX using the 'delete' action.
     * @param {string} userId - The ID of the user to delete.
     */
    async function deleteUser(userId) {
        if (!confirm('Are you sure you want to delete this user? This cannot be undone.')) {
            return;
        }

        try {
            // Note: Using GET for simple requests is common, but POST is generally safer for deletion.
            // Since PHP uses $_REQUEST, both work, but we'll stick to a simple GET here for deletion.
            const url = `../backend/includes/userdataprocess.php?action=delete&id=${userId}`;
            const response = await fetch(url);
            const result = await response.json();

            if (result.success) {
                showAlert(result.message);
                fetchUsers(); // Refresh the user list
            } else {
                showAlert(result.message, 'error');
            }
        } catch (error) {
            console.error('Delete User Error:', error);
            showAlert('An unexpected error occurred during deletion.', 'error');
        }
    }


    // --- Event Listeners ---

    // 1. Show Add User Form
    addUserBtn.addEventListener('click', () => {
        resetForm();
        userFormContainer.style.display = 'block';
        addUserBtn.style.display = 'none';
    });

    // 2. Cancel Button
    cancelBtn.addEventListener('click', () => {
        userFormContainer.style.display = 'none';
        addUserBtn.style.display = 'block';
        resetForm();
    });

    // 3. Edit and Delete Handlers (Event Delegation)
    usersTableBody.addEventListener('click', (e) => {
        if (e.target.classList.contains('edit-btn')) {
            // Handle Edit
            const userId = e.target.getAttribute('data-id');
            const username = e.target.getAttribute('data-username');
            const role = e.target.getAttribute('data-role');

            formTitle.textContent = 'Edit User (ID: ' + userId + ')';
            userIdInput.value = userId;
            usernameInput.value = username;
            roleInput.value = role;
            
            // Adjust password field for update
            passwordInput.placeholder = 'Leave blank to keep current password';
            passwordInput.removeAttribute('required'); 
            passwordInput.value = ''; // Clear field for security

            userForm.querySelector('button[type="submit"]').textContent = 'Update User';
            userFormContainer.style.display = 'block';
            addUserBtn.style.display = 'none';

        } else if (e.target.classList.contains('delete-btn')) {
            // Handle Delete
            const userId = e.target.getAttribute('data-id');
            deleteUser(userId);
        }
    });

    // 4. Form Submission (Add/Update) using 'save' action
    userForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        // The form includes the action=save and all necessary fields
        const formData = new FormData(userForm); 

        try {
            const response = await fetch(userForm.action, {
                method: 'POST',
                body: formData
            });
            const result = await response.json();

            if (result.success) {
                showAlert(result.message);
                
                // Hide form and refresh table
                userFormContainer.style.display = 'none';
                addUserBtn.style.display = 'block';
                
                fetchUsers();
            } else {
                showAlert(result.message, 'error');
            }
        } catch (error) {
            console.error('Save User Error:', error);
            showAlert('An unexpected network error occurred while saving the user.', 'error');
        }
    });

    // --- Initialization ---
    fetchUsers(); // Load users on page load
});
// Sponsor Profile functionality
document.addEventListener('DOMContentLoaded', function() {
    // Load profile data from backend
    loadProfileData();
    
    // Edit photo button functionality
    const editPhotoBtn = document.getElementById('editPhotoBtn');
    if (editPhotoBtn) {
        editPhotoBtn.addEventListener('click', function() {
            // In a real application, this would open a file upload dialog
            alert('In a full implementation, this would open a file upload dialog to change your profile photo.');
        });
    }
    
    // Edit profile button functionality
    const editProfileBtn = document.getElementById('editProfileBtn');
    if (editProfileBtn) {
        editProfileBtn.addEventListener('click', function() {
            // In a real application, this would open an edit profile form
            alert('In a full implementation, this would open an edit profile form.');
        });
    }
    
    // Change password button functionality
    const changePasswordBtn = document.getElementById('changePasswordBtn');
    if (changePasswordBtn) {
        changePasswordBtn.addEventListener('click', function() {
            // In a real application, this would open a change password form
            alert('In a full implementation, this would open a change password form.');
        });
    }
    
    function loadProfileData() {
        fetch('/backend/api/sponsor-profile.php')
            .then(response => response.json())
            .then(data => {
                // Populate profile data
                document.getElementById('sponsorName').textContent = data.sponsor_name || '';
                document.getElementById('contactPerson').textContent = data.contact_person || '';
                document.getElementById('email').textContent = data.email || '';
                document.getElementById('phone').textContent = data.phone || '';
                document.getElementById('address').textContent = data.address || '';
                document.getElementById('sponsorshipAmount').textContent = '$' + parseFloat(data.sponsorship_amount || 0).toFixed(2);
                document.getElementById('startDate').textContent = data.start_date || '';
                document.getElementById('endDate').textContent = data.end_date || '';
                document.getElementById('status').textContent = data.status || '';
            })
            .catch(error => {
                console.error('Error loading profile data:', error);
                // Show error message to user
                alert('Error loading profile data. Please try again later.');
            });
    }
});
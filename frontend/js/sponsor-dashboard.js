// Sponsor Dashboard functionality
document.addEventListener('DOMContentLoaded', function() {
    // Load dashboard stats from backend
    loadDashboardStats();
    
    function loadDashboardStats() {
        fetch('/backend/api/sponsor-dashboard.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('scholar-count').textContent = data.scholar_count || 0;
                document.getElementById('contribution-total').textContent = '$' + parseFloat(data.contribution_total || 0).toFixed(2);
                document.getElementById('ongoing-count').textContent = data.ongoing_count || 0;
            })
            .catch(error => {
                console.error('Error loading dashboard stats:', error);
                // Show error message to user
                document.getElementById('scholar-count').textContent = 'Error';
                document.getElementById('contribution-total').textContent = 'Error';
                document.getElementById('ongoing-count').textContent = 'Error';
            });
    }
});
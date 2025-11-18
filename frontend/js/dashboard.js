// Admin Dashboard functionality
document.addEventListener('DOMContentLoaded', function() {
    // Load dashboard stats from backend
    loadDashboardStats();
    loadRecentActivity();
    
    function loadDashboardStats() {
        fetch('/backend/api/dashboard.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('student-count').textContent = data.students;
                document.getElementById('sponsor-count').textContent = data.sponsors;
                document.getElementById('scholarship-count').textContent = data.scholarships;
                document.getElementById('gpa-count').textContent = data.average_gpa;
                renderRecentActivity(data.recent_activity);
            })
            .catch(error => {
                console.error('Error loading dashboard stats:', error);
                // Show error message to user
                document.getElementById('student-count').textContent = 'Error';
                document.getElementById('sponsor-count').textContent = 'Error';
                document.getElementById('scholarship-count').textContent = 'Error';
                document.getElementById('gpa-count').textContent = 'Error';
            });
    }
    
    function loadRecentActivity() {
        fetch('/backend/api/dashboard.php')
            .then(response => response.json())
            .then(data => {
                renderRecentActivity(data.recent_activity);
            })
            .catch(error => {
                console.error('Error loading recent activity:', error);
                // Show error message to user
                const activityList = document.getElementById('activity-list');
                activityList.innerHTML = '<li class="activity-item"><p>Error loading recent activity. Please try again later.</p></li>';
            });
    }
    
    function renderRecentActivity(activities) {
        const activityList = document.getElementById('activity-list');
        activityList.innerHTML = '';
        
        if (!activities || activities.length === 0) {
            activityList.innerHTML = '<li class="activity-item"><p>No recent activity found.</p></li>';
            return;
        }
        
        activities.forEach(activity => {
            const listItem = document.createElement('li');
            listItem.className = 'activity-item';
            
            let iconClass = 'fas fa-info-circle';
            if (activity.type === 'student') {
                iconClass = 'fas fa-user-graduate';
            } else if (activity.type === 'sponsor') {
                iconClass = 'fas fa-hand-holding-usd';
            } else if (activity.type === 'progress') {
                iconClass = 'fas fa-chart-bar';
            } else if (activity.type === 'scholarship') {
                iconClass = 'fas fa-file-invoice-dollar';
            }
            
            listItem.innerHTML = `
                <div class="activity-icon">
                    <i class="${iconClass}"></i>
                </div>
                <div class="activity-content">
                    <p><strong>${activity.message}</strong></p>
                    <small>${activity.time}</small>
                </div>
            `;
            
            activityList.appendChild(listItem);
        });
    }
});
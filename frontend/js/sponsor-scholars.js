// Sponsor Scholars functionality
document.addEventListener('DOMContentLoaded', function() {
    // Load scholar data from backend
    loadScholarData();
    
    // Add new scholar button functionality
    const addScholarBtn = document.getElementById('addScholarBtn');
    if (addScholarBtn) {
        addScholarBtn.addEventListener('click', function() {
            alert('In a full implementation, this would open a form to add a new scholar.');
        });
    }
    
    // Search button functionality
    const searchBtn = document.getElementById('searchBtn');
    if (searchBtn) {
        searchBtn.addEventListener('click', function() {
            const searchTerm = document.getElementById('searchInput').value;
            // In a real application, this would filter the scholars based on the search term
            alert(`In a full implementation, this would search for scholars matching: ${searchTerm}`);
        });
    }
    
    // Apply filter button functionality
    const applyFilterBtn = document.getElementById('applyFilter');
    if (applyFilterBtn) {
        applyFilterBtn.addEventListener('click', function() {
            const university = document.getElementById('university').value;
            const major = document.getElementById('major').value;
            const year = document.getElementById('year').value;
            const status = document.getElementById('status').value;
            
            // In a real application, this would filter the scholars based on the selected criteria
            alert(`In a full implementation, this would filter scholars based on:\nUniversity: ${university}\nMajor: ${major}\nYear: ${year}\nStatus: ${status}`);
        });
    }
    
    // View details button functionality
    const viewDetailsButtons = document.querySelectorAll('.btn-primary.btn-sm');
    viewDetailsButtons.forEach(button => {
        button.addEventListener('click', function() {
            const scholarId = this.closest('tr').dataset.scholarId;
            if (scholarId) {
                viewScholarDetails(scholarId);
            } else {
                alert('In a full implementation, this would show detailed information about the scholar.');
            }
        });
    });
    
    // Send message button functionality
    const sendMessageButtons = document.querySelectorAll('.btn-secondary.btn-sm');
    sendMessageButtons.forEach(button => {
        button.addEventListener('click', function() {
            alert('In a full implementation, this would open a messaging interface to contact the scholar.');
        });
    });
    
    function loadScholarData() {
        fetch('/backend/api/sponsor-scholars.php')
            .then(response => response.json())
            .then(data => {
                renderScholarData(data);
            })
            .catch(error => {
                console.error('Error loading scholar data:', error);
                // Show error message to user
                const tbody = document.querySelector('.table tbody');
                if (tbody) {
                    tbody.innerHTML = '<tr><td colspan="7">Error loading scholar data. Please try again later.</td></tr>';
                }
            });
    }
    
    function renderScholarData(scholars) {
        const tbody = document.querySelector('.table tbody');
        if (!tbody) return;
        
        tbody.innerHTML = '';
        
        scholars.forEach(scholar => {
            const row = document.createElement('tr');
            row.dataset.scholarId = scholar.id;
            
            row.innerHTML = `
                <td>${scholar.student_id || ''}</td>
                <td>${scholar.first_name || ''} ${scholar.last_name || ''}</td>
                <td>${scholar.email || ''}</td>
                <td>${scholar.phone || ''}</td>
                <td>$${parseFloat(scholar.amount || 0).toFixed(2)}</td>
                <td>${scholar.scholarship_status || ''}</td>
                <td>
                    <button class="btn btn-primary btn-sm">View Details</button>
                    <button class="btn btn-secondary btn-sm">Send Message</button>
                </td>
            `;
            
            tbody.appendChild(row);
        });
        
        // Reattach event listeners to view details buttons
        document.querySelectorAll('.btn-primary.btn-sm').forEach(button => {
            button.addEventListener('click', function() {
                const scholarId = this.closest('tr').dataset.scholarId;
                if (scholarId) {
                    viewScholarDetails(scholarId);
                } else {
                    alert('In a full implementation, this would show detailed information about the scholar.');
                }
            });
        });
    }
    
    function viewScholarDetails(scholarId) {
        fetch(`/backend/api/sponsor-scholars.php?id=${scholarId}`)
            .then(response => response.json())
            .then(scholar => {
                // Create a modal or alert with detailed information
                let details = `Scholar Details:\n\n`;
                details += `Student ID: ${scholar.student_id || 'N/A'}\n`;
                details += `Name: ${scholar.first_name || ''} ${scholar.last_name || ''}\n`;
                details += `Email: ${scholar.email || 'N/A'}\n`;
                details += `Phone: ${scholar.phone || 'N/A'}\n`;
                details += `Scholarship Amount: $${parseFloat(scholar.amount || 0).toFixed(2)}\n`;
                details += `Start Date: ${scholar.start_date || 'N/A'}\n`;
                details += `End Date: ${scholar.end_date || 'N/A'}\n`;
                details += `Status: ${scholar.scholarship_status || 'N/A'}\n`;
                
                alert(details);
            })
            .catch(error => {
                console.error('Error fetching scholar details:', error);
                alert('Error fetching scholar details. Please try again.');
            });
    }
});
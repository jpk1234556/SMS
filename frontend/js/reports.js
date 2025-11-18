// Reports & Data Retrieval functionality
document.addEventListener('DOMContentLoaded', function() {
    const reportButtons = document.querySelectorAll('[data-report]');
    const reportContainer = document.getElementById('report-container');
    const reportTitle = document.getElementById('report-title');
    const reportContent = document.getElementById('report-content');
    const closeReportBtn = document.getElementById('close-report');
    
    // Load dashboard stats on page load
    loadDashboardStats();
    
    // Event listeners for report buttons
    reportButtons.forEach(button => {
        button.addEventListener('click', function() {
            const reportType = this.getAttribute('data-report');
            loadReport(reportType);
        });
    });
    
    // Close report button
    closeReportBtn.addEventListener('click', function() {
        reportContainer.style.display = 'none';
    });
    
    function loadDashboardStats() {
        fetch('/backend/api/dashboard.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-students').textContent = data.students;
                document.getElementById('total-sponsors').textContent = data.sponsors;
                document.getElementById('average-gpa').textContent = data.average_gpa;
                
                // Calculate total funding from sponsors
                fetch('/backend/api/reports.php?type=financial')
                    .then(response => response.json())
                    .then(financialData => {
                        document.getElementById('total-funding').textContent = '$' + parseFloat(financialData.total_sponsorship_amount || 0).toFixed(2);
                    })
                    .catch(error => {
                        console.error('Error loading financial data:', error);
                        document.getElementById('total-funding').textContent = 'Error';
                    });
            })
            .catch(error => {
                console.error('Error loading dashboard stats:', error);
                // Show error message to user
                document.getElementById('total-students').textContent = 'Error';
                document.getElementById('total-sponsors').textContent = 'Error';
                document.getElementById('average-gpa').textContent = 'Error';
                document.getElementById('total-funding').textContent = 'Error';
            });
    }
    
    function loadReport(reportType) {
        // Show loading state
        reportTitle.textContent = 'Loading Report...';
        reportContent.innerHTML = '<p>Loading report data...</p>';
        reportContainer.style.display = 'block';
        
        // Scroll to report
        reportContainer.scrollIntoView({ behavior: 'smooth' });
        
        // Fetch report data from backend
        fetch(`/backend/api/reports.php?type=${reportType}`)
            .then(response => response.json())
            .then(data => {
                switch (reportType) {
                    case 'students':
                        renderStudentReport(data);
                        break;
                    case 'sponsors':
                        renderSponsorReport(data);
                        break;
                    case 'progress':
                        renderProgressReport(data);
                        break;
                    case 'financial':
                        renderFinancialReport(data);
                        break;
                    default:
                        reportTitle.textContent = 'Unknown Report';
                        reportContent.innerHTML = '<p>Unknown report type.</p>';
                }
            })
            .catch(error => {
                console.error('Error loading report:', error);
                reportTitle.textContent = 'Error Loading Report';
                reportContent.innerHTML = '<p>Error loading report data. Please try again.</p>';
            });
    }
    
    function renderStudentReport(data) {
        reportTitle.textContent = 'Student Report';
        
        // Build status summary
        let statusSummary = '';
        if (data.by_status && data.by_status.length > 0) {
            data.by_status.forEach(status => {
                statusSummary += `<p>${status.status}: ${status.count}</p>`;
            });
        }
        
        // Build recent enrollments table
        let recentEnrollmentsRows = '';
        if (data.recent_enrollments && data.recent_enrollments.length > 0) {
            data.recent_enrollments.forEach(student => {
                recentEnrollmentsRows += `
                    <tr>
                        <td>${student.student_id}</td>
                        <td>${student.name}</td>
                        <td>${student.enrollment_date}</td>
                        <td>${student.status}</td>
                    </tr>
                `;
            });
        }
        
        reportContent.innerHTML = `
            <div class="report-summary">
                <h3>Summary</h3>
                <p>Total Students: ${data.total_students || 0}</p>
                ${statusSummary}
            </div>
            
            <div class="report-details">
                <h3>Recent Enrollments</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Enrollment Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${recentEnrollmentsRows}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    }
    
    function renderSponsorReport(data) {
        reportTitle.textContent = 'Sponsor Report';
        
        // Build status summary
        let statusSummary = '';
        if (data.by_status && data.by_status.length > 0) {
            data.by_status.forEach(status => {
                statusSummary += `<p>${status.status}: ${status.count}</p>`;
            });
        }
        
        // Build recent sponsors table
        let recentSponsorsRows = '';
        if (data.recent_sponsors && data.recent_sponsors.length > 0) {
            data.recent_sponsors.forEach(sponsor => {
                recentSponsorsRows += `
                    <tr>
                        <td>${sponsor.sponsor_name}</td>
                        <td>${sponsor.contact_person}</td>
                        <td>${sponsor.email}</td>
                        <td>$${parseFloat(sponsor.sponsorship_amount || 0).toFixed(2)}</td>
                    </tr>
                `;
            });
        }
        
        reportContent.innerHTML = `
            <div class="report-summary">
                <h3>Summary</h3>
                <p>Total Sponsors: ${data.total_sponsors || 0}</p>
                ${statusSummary}
                <p>Total Sponsorship Amount: $${parseFloat(data.total_sponsorship_amount || 0).toFixed(2)}</p>
            </div>
            
            <div class="report-details">
                <h3>Recent Sponsors</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Sponsor Name</th>
                                <th>Contact Person</th>
                                <th>Email</th>
                                <th>Contribution</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${recentSponsorsRows}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    }
    
    function renderProgressReport(data) {
        reportTitle.textContent = 'Progress Report';
        
        // Build top performing students table
        let topStudentsRows = '';
        if (data.top_performing_students && data.top_performing_students.length > 0) {
            data.top_performing_students.forEach(student => {
                topStudentsRows += `
                    <tr>
                        <td>${student.student_id}</td>
                        <td>${student.name}</td>
                        <td>${parseFloat(student.highest_gpa || 0).toFixed(2)}</td>
                    </tr>
                `;
            });
        }
        
        reportContent.innerHTML = `
            <div class="report-summary">
                <h3>Summary</h3>
                <p>Total Progress Records: ${data.total_records || 0}</p>
                <p>Average GPA: ${data.average_gpa || 0}</p>
                <p>Average Attendance: ${data.average_attendance || 0}%</p>
            </div>
            
            <div class="report-details">
                <h3>Top Performing Students</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Highest GPA</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${topStudentsRows}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    }
    
    function renderFinancialReport(data) {
        reportTitle.textContent = 'Financial Report';
        
        // Build top sponsors table
        let topSponsorsRows = '';
        if (data.top_sponsors && data.top_sponsors.length > 0) {
            data.top_sponsors.forEach(sponsor => {
                topSponsorsRows += `
                    <tr>
                        <td>${sponsor.sponsor_name}</td>
                        <td>$${parseFloat(sponsor.sponsorship_amount || 0).toFixed(2)}</td>
                    </tr>
                `;
            });
        }
        
        reportContent.innerHTML = `
            <div class="report-summary">
                <h3>Summary</h3>
                <p>Total Sponsorship Amount: $${parseFloat(data.total_sponsorship_amount || 0).toFixed(2)}</p>
                <p>Active Scholarships: ${data.total_active_scholarships || 0}</p>
                <p>Total Scholarship Amount: $${parseFloat(data.total_scholarship_amount || 0).toFixed(2)}</p>
            </div>
            
            <div class="report-details">
                <h3>Top Sponsors</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Sponsor Name</th>
                                <th>Contribution</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${topSponsorsRows}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    }
});
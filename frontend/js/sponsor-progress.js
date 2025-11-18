// Sponsor Progress Reports functionality
document.addEventListener('DOMContentLoaded', function() {
    // Load progress data from backend
    loadProgressData();
    
    // Download report button functionality
    const downloadBtn = document.getElementById('downloadBtn');
    if (downloadBtn) {
        downloadBtn.addEventListener('click', function() {
            alert('In a full implementation, this would download a progress report as PDF or CSV.');
        });
    }
    
    // Apply filter button functionality
    const applyFilterBtn = document.getElementById('applyFilter');
    if (applyFilterBtn) {
        applyFilterBtn.addEventListener('click', function() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            const scholar = document.getElementById('scholar').value;
            const metric = document.getElementById('metric').value;
            
            // In a real application, this would filter the progress data
            alert(`In a full implementation, this would filter progress reports based on:\nFrom: ${dateFrom}\nTo: ${dateTo}\nScholar: ${scholar}\nMetric: ${metric}`);
        });
    }
    
    // GPA timeframe selector functionality
    const gpaTimeframeSelect = document.getElementById('gpaTimeframe');
    if (gpaTimeframeSelect) {
        gpaTimeframeSelect.addEventListener('change', function() {
            alert(`In a full implementation, this would update the GPA chart to show data for: ${this.value}`);
        });
    }
    
    // Attendance timeframe selector functionality
    const attendanceTimeframeSelect = document.getElementById('attendanceTimeframe');
    if (attendanceTimeframeSelect) {
        attendanceTimeframeSelect.addEventListener('change', function() {
            alert(`In a full implementation, this would update the attendance chart to show data for: ${this.value}`);
        });
    }
    
    function loadProgressData() {
        fetch('/backend/api/sponsor-progress.php')
            .then(response => response.json())
            .then(data => {
                renderProgressData(data);
            })
            .catch(error => {
                console.error('Error loading progress data:', error);
                // Show error message to user
                const tbody = document.querySelector('.table tbody');
                if (tbody) {
                    tbody.innerHTML = '<tr><td colspan="7">Error loading progress data. Please try again later.</td></tr>';
                }
            });
    }
    
    function renderProgressData(reports) {
        const tbody = document.querySelector('.table tbody');
        if (!tbody) return;
        
        tbody.innerHTML = '';
        
        reports.forEach(report => {
            const row = document.createElement('tr');
            
            row.innerHTML = `
                <td>${report.student_name || ''}</td>
                <td>${report.student_id || ''}</td>
                <td>${report.academic_year || ''}</td>
                <td>${report.semester || ''}</td>
                <td>${parseFloat(report.gpa || 0).toFixed(2)}</td>
                <td>${parseFloat(report.attendance_rate || 0).toFixed(1)}%</td>
                <td>${report.last_updated || ''}</td>
            `;
            
            tbody.appendChild(row);
        });
    }
});
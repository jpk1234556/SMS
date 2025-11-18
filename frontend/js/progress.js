// Education Progress Tracking functionality
document.addEventListener('DOMContentLoaded', function() {
    const progressForm = document.getElementById('progress-form');
    const progressFormContainer = document.getElementById('progress-form-container');
    const addProgressBtn = document.getElementById('add-progress-btn');
    const cancelBtn = document.getElementById('cancel-btn');
    const progressTable = document.getElementById('progress-table').getElementsByTagName('tbody')[0];
    const studentSelect = document.getElementById('student-id');
    
    // Load progress records and students on page load
    loadProgressRecords();
    loadStudents();
    
    // Event listeners
    addProgressBtn.addEventListener('click', function() {
        showProgressForm();
    });
    
    cancelBtn.addEventListener('click', function() {
        hideProgressForm();
    });
    
    progressForm.addEventListener('submit', function(e) {
        e.preventDefault();
        saveProgressRecord();
    });
    
    function loadProgressRecords() {
        fetch('/backend/api/progress.php')
            .then(response => response.json())
            .then(data => {
                renderProgressRecords(data);
            })
            .catch(error => {
                console.error('Error loading progress records:', error);
                progressTable.innerHTML = '<tr><td colspan="7">Error loading progress records. Please try again.</td></tr>';
            });
    }
    
    function loadStudents() {
        fetch('/backend/api/students.php')
            .then(response => response.json())
            .then(students => {
                // Clear existing options
                studentSelect.innerHTML = '<option value="">Select Student</option>';
                
                // Add students to select
                students.forEach(student => {
                    const option = document.createElement('option');
                    option.value = student.id;
                    option.textContent = `${student.first_name} ${student.last_name} (${student.student_id})`;
                    studentSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error loading students:', error);
            });
    }
    
    function renderProgressRecords(progressRecords) {
        // Clear existing rows
        progressTable.innerHTML = '';
        
        // Add progress records to table
        progressRecords.forEach(record => {
            const row = progressTable.insertRow();
            
            row.innerHTML = `
                <td>${record.student_name || 'N/A'}</td>
                <td>${record.academic_year}</td>
                <td>Semester ${record.semester}</td>
                <td>${record.grade_level}</td>
                <td>${record.gpa ? parseFloat(record.gpa).toFixed(2) : 'N/A'}</td>
                <td>${record.attendance_rate ? parseFloat(record.attendance_rate).toFixed(1) + '%' : 'N/A'}</td>
                <td>
                    <button class="btn-edit" data-id="${record.id}">Edit</button>
                    <button class="btn-delete" data-id="${record.id}">Delete</button>
                    <button class="btn-view" data-id="${record.id}">View</button>
                </td>
            `;
        });
        
        // Add event listeners to buttons
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function() {
                const recordId = this.getAttribute('data-id');
                editProgressRecord(recordId);
            });
        });
        
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                const recordId = this.getAttribute('data-id');
                deleteProgressRecord(recordId);
            });
        });
        
        document.querySelectorAll('.btn-view').forEach(button => {
            button.addEventListener('click', function() {
                const recordId = this.getAttribute('data-id');
                viewProgressRecord(recordId);
            });
        });
    }
    
    function showProgressForm(record = null) {
        progressFormContainer.style.display = 'block';
        
        if (record) {
            // Editing existing record
            document.getElementById('form-title').textContent = 'Edit Progress Record';
            document.getElementById('progress-id').value = record.id;
            document.getElementById('student-id').value = record.student_id;
            document.getElementById('academic-year').value = record.academic_year;
            document.getElementById('semester').value = record.semester;
            document.getElementById('grade-level').value = record.grade_level;
            document.getElementById('school-name').value = record.school_name || '';
            document.getElementById('gpa').value = record.gpa || '';
            document.getElementById('attendance-rate').value = record.attendance_rate || '';
            document.getElementById('courses').value = record.courses || '';
            document.getElementById('achievements').value = record.achievements || '';
            document.getElementById('challenges').value = record.challenges || '';
            document.getElementById('comments').value = record.comments || '';
        } else {
            // Adding new record
            document.getElementById('form-title').textContent = 'Add Progress Record';
            progressForm.reset();
            document.getElementById('progress-id').value = '';
        }
        
        // Scroll to form
        progressFormContainer.scrollIntoView({ behavior: 'smooth' });
    }
    
    function hideProgressForm() {
        progressFormContainer.style.display = 'none';
    }
    
    function saveProgressRecord() {
        const progressData = {
            student_id: document.getElementById('student-id').value,
            academic_year: document.getElementById('academic-year').value,
            semester: document.getElementById('semester').value,
            grade_level: document.getElementById('grade-level').value,
            school_name: document.getElementById('school-name').value,
            gpa: document.getElementById('gpa').value,
            attendance_rate: document.getElementById('attendance-rate').value,
            courses: document.getElementById('courses').value,
            achievements: document.getElementById('achievements').value,
            challenges: document.getElementById('challenges').value,
            comments: document.getElementById('comments').value
        };
        
        const progressId = document.getElementById('progress-id').value;
        const method = progressId ? 'POST' : 'POST';
        const url = progressId 
            ? `/backend/api/progress.php?id=${progressId}`
            : '/backend/api/progress.php';
        
        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(progressData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert('Error saving progress record: ' + data.error);
            } else {
                alert('Progress record saved successfully!');
                hideProgressForm();
                loadProgressRecords(); // Reload the progress records list
            }
        })
        .catch(error => {
            console.error('Error saving progress record:', error);
            alert('Error saving progress record. Please try again.');
        });
    }
    
    function editProgressRecord(recordId) {
        fetch(`/backend/api/progress.php?id=${recordId}`)
            .then(response => response.json())
            .then(record => {
                if (record.error) {
                    alert('Error fetching progress record: ' + record.error);
                } else {
                    showProgressForm(record);
                }
            })
            .catch(error => {
                console.error('Error fetching progress record:', error);
                alert('Error fetching progress record. Please try again.');
            });
    }
    
    function deleteProgressRecord(recordId) {
        if (confirm('Are you sure you want to delete this progress record?')) {
            fetch(`/backend/api/progress.php?id=${recordId}`, {
                method: 'DELETE'
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    alert('Error deleting progress record: ' + data.error);
                } else {
                    alert('Progress record deleted successfully!');
                    loadProgressRecords(); // Reload the progress records list
                }
            })
            .catch(error => {
                console.error('Error deleting progress record:', error);
                alert('Error deleting progress record. Please try again.');
            });
        }
    }
    
    function viewProgressRecord(recordId) {
        fetch(`/backend/api/progress.php?id=${recordId}`)
            .then(response => response.json())
            .then(record => {
                if (record.error) {
                    alert('Error fetching progress record: ' + record.error);
                } else {
                    // Create a modal or alert with detailed information
                    let details = `Progress Record Details:\n\n`;
                    details += `Student: ${record.student_name || 'N/A'}\n`;
                    details += `Academic Year: ${record.academic_year}\n`;
                    details += `Semester: ${record.semester}\n`;
                    details += `Grade Level: ${record.grade_level}\n`;
                    details += `School: ${record.school_name || 'N/A'}\n`;
                    details += `GPA: ${record.gpa ? record.gpa : 'N/A'}\n`;
                    details += `Attendance Rate: ${record.attendance_rate ? record.attendance_rate + '%' : 'N/A'}\n`;
                    details += `Courses: ${record.courses || 'N/A'}\n`;
                    details += `Achievements: ${record.achievements || 'N/A'}\n`;
                    details += `Challenges: ${record.challenges || 'N/A'}\n`;
                    details += `Comments: ${record.comments || 'N/A'}\n`;
                    
                    alert(details);
                }
            })
            .catch(error => {
                console.error('Error fetching progress record:', error);
                alert('Error fetching progress record. Please try again.');
            });
    }
});
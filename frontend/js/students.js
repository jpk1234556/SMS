// Student Management functionality
document.addEventListener('DOMContentLoaded', function() {
    const studentForm = document.getElementById('student-form');
    const studentFormContainer = document.getElementById('student-form-container');
    const addStudentBtn = document.getElementById('add-student-btn');
    const cancelBtn = document.getElementById('cancel-btn');
    const studentsTable = document.getElementById('students-table').getElementsByTagName('tbody')[0];
    
    // Load students on page load
    loadStudents();
    
    // Event listeners
    addStudentBtn.addEventListener('click', function() {
        showStudentForm();
    });
    
    cancelBtn.addEventListener('click', function() {
        hideStudentForm();
    });
    
    studentForm.addEventListener('submit', function(e) {
        e.preventDefault();
        saveStudent();
    });
    
    function loadStudents() {
        fetch('/backend/api/students.php')
            .then(response => response.json())
            .then(data => {
                renderStudents(data);
            })
            .catch(error => {
                console.error('Error loading students:', error);
                studentsTable.innerHTML = '<tr><td colspan="7">Error loading students. Please try again.</td></tr>';
            });
    }
    
    function renderStudents(students) {
        // Clear existing rows
        studentsTable.innerHTML = '';
        
        // Add students to table
        students.forEach(student => {
            const row = studentsTable.insertRow();
            
            row.innerHTML = `
                <td>${student.student_id}</td>
                <td>${student.first_name} ${student.last_name}</td>
                <td>${student.email || '-'}</td>
                <td>${student.phone || '-'}</td>
                <td>${student.enrollment_date}</td>
                <td>${student.status}</td>
                <td>
                    <button class="btn-edit" data-id="${student.id}">Edit</button>
                    <button class="btn-delete" data-id="${student.id}">Delete</button>
                </td>
            `;
        });
        
        // Add event listeners to edit and delete buttons
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function() {
                const studentId = this.getAttribute('data-id');
                editStudent(studentId);
            });
        });
        
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                const studentId = this.getAttribute('data-id');
                deleteStudent(studentId);
            });
        });
    }
    
    function showStudentForm(student = null) {
        studentFormContainer.style.display = 'block';
        
        if (student) {
            // Editing existing student
            document.getElementById('form-title').textContent = 'Edit Student';
            document.getElementById('student-id').value = student.id;
            document.getElementById('student-number').value = student.student_id;
            document.getElementById('first-name').value = student.first_name;
            document.getElementById('last-name').value = student.last_name;
            document.getElementById('date-of-birth').value = student.date_of_birth;
            document.getElementById('gender').value = student.gender;
            document.getElementById('email').value = student.email || '';
            document.getElementById('phone').value = student.phone || '';
            document.getElementById('address').value = student.address || '';
            document.getElementById('enrollment-date').value = student.enrollment_date;
            document.getElementById('status').value = student.status;
        } else {
            // Adding new student
            document.getElementById('form-title').textContent = 'Add New Student';
            studentForm.reset();
            document.getElementById('student-id').value = '';
        }
        
        // Scroll to form
        studentFormContainer.scrollIntoView({ behavior: 'smooth' });
    }
    
    function hideStudentForm() {
        studentFormContainer.style.display = 'none';
    }
    
    function saveStudent() {
        const studentData = {
            student_id: document.getElementById('student-number').value,
            first_name: document.getElementById('first-name').value,
            last_name: document.getElementById('last-name').value,
            date_of_birth: document.getElementById('date-of-birth').value,
            gender: document.getElementById('gender').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            address: document.getElementById('address').value,
            enrollment_date: document.getElementById('enrollment-date').value,
            status: document.getElementById('status').value
        };
        
        const studentId = document.getElementById('student-id').value;
        const method = studentId ? 'POST' : 'POST';
        const url = studentId 
            ? `/backend/api/students.php?id=${studentId}`
            : '/backend/api/students.php';
        
        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(studentData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert('Error saving student: ' + data.error);
            } else {
                alert('Student saved successfully!');
                hideStudentForm();
                loadStudents(); // Reload the student list
            }
        })
        .catch(error => {
            console.error('Error saving student:', error);
            alert('Error saving student. Please try again.');
        });
    }
    
    function editStudent(studentId) {
        fetch(`/backend/api/students.php?id=${studentId}`)
            .then(response => response.json())
            .then(student => {
                if (student.error) {
                    alert('Error fetching student: ' + student.error);
                } else {
                    showStudentForm(student);
                }
            })
            .catch(error => {
                console.error('Error fetching student:', error);
                alert('Error fetching student. Please try again.');
            });
    }
    
    function deleteStudent(studentId) {
        if (confirm('Are you sure you want to delete this student?')) {
            fetch(`/backend/api/students.php?id=${studentId}`, {
                method: 'DELETE'
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    alert('Error deleting student: ' + data.error);
                } else {
                    alert('Student deleted successfully!');
                    loadStudents(); // Reload the student list
                }
            })
            .catch(error => {
                console.error('Error deleting student:', error);
                alert('Error deleting student. Please try again.');
            });
        }
    }
});
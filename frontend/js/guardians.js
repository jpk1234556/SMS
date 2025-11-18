// Guardian Management functionality
document.addEventListener('DOMContentLoaded', function() {
    const guardianForm = document.getElementById('guardian-form');
    const guardianFormContainer = document.getElementById('guardian-form-container');
    const addGuardianBtn = document.getElementById('add-guardian-btn');
    const cancelBtn = document.getElementById('cancel-btn');
    const guardiansTable = document.getElementById('guardians-table').getElementsByTagName('tbody')[0];
    const studentSelect = document.getElementById('student-id');
    
    // Load guardians and students on page load
    loadGuardians();
    loadStudents();
    
    // Event listeners
    addGuardianBtn.addEventListener('click', function() {
        showGuardianForm();
    });
    
    cancelBtn.addEventListener('click', function() {
        hideGuardianForm();
    });
    
    guardianForm.addEventListener('submit', function(e) {
        e.preventDefault();
        saveGuardian();
    });
    
    function loadGuardians() {
        fetch('/backend/api/guardians.php')
            .then(response => response.json())
            .then(data => {
                renderGuardians(data);
            })
            .catch(error => {
                console.error('Error loading guardians:', error);
                guardiansTable.innerHTML = '<tr><td colspan="7">Error loading guardians. Please try again.</td></tr>';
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
    
    function renderGuardians(guardians) {
        // Clear existing rows
        guardiansTable.innerHTML = '';
        
        // Add guardians to table
        guardians.forEach(guardian => {
            const row = guardiansTable.insertRow();
            
            row.innerHTML = `
                <td>${guardian.student_name || 'N/A'}</td>
                <td>${guardian.first_name} ${guardian.last_name}</td>
                <td>${guardian.relationship}</td>
                <td>${guardian.email || '-'}</td>
                <td>${guardian.phone || '-'}</td>
                <td>${guardian.occupation || '-'}</td>
                <td>
                    <button class="btn-edit" data-id="${guardian.id}">Edit</button>
                    <button class="btn-delete" data-id="${guardian.id}">Delete</button>
                </td>
            `;
        });
        
        // Add event listeners to edit and delete buttons
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function() {
                const guardianId = this.getAttribute('data-id');
                editGuardian(guardianId);
            });
        });
        
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                const guardianId = this.getAttribute('data-id');
                deleteGuardian(guardianId);
            });
        });
    }
    
    function showGuardianForm(guardian = null) {
        guardianFormContainer.style.display = 'block';
        
        if (guardian) {
            // Editing existing guardian
            document.getElementById('form-title').textContent = 'Edit Guardian';
            document.getElementById('guardian-id').value = guardian.id;
            document.getElementById('student-id').value = guardian.student_id;
            document.getElementById('first-name').value = guardian.first_name;
            document.getElementById('last-name').value = guardian.last_name;
            document.getElementById('relationship').value = guardian.relationship;
            document.getElementById('email').value = guardian.email || '';
            document.getElementById('phone').value = guardian.phone || '';
            document.getElementById('address').value = guardian.address || '';
            document.getElementById('occupation').value = guardian.occupation || '';
        } else {
            // Adding new guardian
            document.getElementById('form-title').textContent = 'Add New Guardian';
            guardianForm.reset();
            document.getElementById('guardian-id').value = '';
        }
        
        // Scroll to form
        guardianFormContainer.scrollIntoView({ behavior: 'smooth' });
    }
    
    function hideGuardianForm() {
        guardianFormContainer.style.display = 'none';
    }
    
    function saveGuardian() {
        const guardianData = {
            student_id: document.getElementById('student-id').value,
            first_name: document.getElementById('first-name').value,
            last_name: document.getElementById('last-name').value,
            relationship: document.getElementById('relationship').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            address: document.getElementById('address').value,
            occupation: document.getElementById('occupation').value
        };
        
        const guardianId = document.getElementById('guardian-id').value;
        const method = guardianId ? 'POST' : 'POST';
        const url = guardianId 
            ? `/backend/api/guardians.php?id=${guardianId}`
            : '/backend/api/guardians.php';
        
        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(guardianData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert('Error saving guardian: ' + data.error);
            } else {
                alert('Guardian saved successfully!');
                hideGuardianForm();
                loadGuardians(); // Reload the guardian list
                loadStudents(); // Reload students in case any were added
            }
        })
        .catch(error => {
            console.error('Error saving guardian:', error);
            alert('Error saving guardian. Please try again.');
        });
    }
    
    function editGuardian(guardianId) {
        fetch(`/backend/api/guardians.php?id=${guardianId}`)
            .then(response => response.json())
            .then(guardian => {
                if (guardian.error) {
                    alert('Error fetching guardian: ' + guardian.error);
                } else {
                    showGuardianForm(guardian);
                }
            })
            .catch(error => {
                console.error('Error fetching guardian:', error);
                alert('Error fetching guardian. Please try again.');
            });
    }
    
    function deleteGuardian(guardianId) {
        if (confirm('Are you sure you want to delete this guardian?')) {
            fetch(`/backend/api/guardians.php?id=${guardianId}`, {
                method: 'DELETE'
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    alert('Error deleting guardian: ' + data.error);
                } else {
                    alert('Guardian deleted successfully!');
                    loadGuardians(); // Reload the guardian list
                }
            })
            .catch(error => {
                console.error('Error deleting guardian:', error);
                alert('Error deleting guardian. Please try again.');
            });
        }
    }
});
// Sponsor Management functionality
document.addEventListener('DOMContentLoaded', function() {
    const sponsorForm = document.getElementById('sponsor-form');
    const sponsorFormContainer = document.getElementById('sponsor-form-container');
    const addSponsorBtn = document.getElementById('add-sponsor-btn');
    const cancelBtn = document.getElementById('cancel-btn');
    const sponsorsTable = document.getElementById('sponsors-table').getElementsByTagName('tbody')[0];
    
    // Load sponsors on page load
    loadSponsors();
    
    // Event listeners
    addSponsorBtn.addEventListener('click', function() {
        showSponsorForm();
    });
    
    cancelBtn.addEventListener('click', function() {
        hideSponsorForm();
    });
    
    sponsorForm.addEventListener('submit', function(e) {
        e.preventDefault();
        saveSponsor();
    });
    
    function loadSponsors() {
        fetch('/backend/api/sponsors.php')
            .then(response => response.json())
            .then(data => {
                renderSponsors(data);
            })
            .catch(error => {
                console.error('Error loading sponsors:', error);
                sponsorsTable.innerHTML = '<tr><td colspan="7">Error loading sponsors. Please try again.</td></tr>';
            });
    }
    
    function renderSponsors(sponsors) {
        // Clear existing rows
        sponsorsTable.innerHTML = '';
        
        // Add sponsors to table
        sponsors.forEach(sponsor => {
            const row = sponsorsTable.insertRow();
            
            row.innerHTML = `
                <td>${sponsor.sponsor_name}</td>
                <td>${sponsor.contact_person}</td>
                <td>${sponsor.email}</td>
                <td>${sponsor.phone}</td>
                <td>$${sponsor.sponsorship_amount ? parseFloat(sponsor.sponsorship_amount).toFixed(2) : '0.00'}</td>
                <td>${sponsor.status}</td>
                <td>
                    <button class="btn-edit" data-id="${sponsor.id}">Edit</button>
                    <button class="btn-delete" data-id="${sponsor.id}">Delete</button>
                </td>
            `;
        });
        
        // Add event listeners to edit and delete buttons
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function() {
                const sponsorId = this.getAttribute('data-id');
                editSponsor(sponsorId);
            });
        });
        
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                const sponsorId = this.getAttribute('data-id');
                deleteSponsor(sponsorId);
            });
        });
    }
    
    function showSponsorForm(sponsor = null) {
        sponsorFormContainer.style.display = 'block';
        
        if (sponsor) {
            // Editing existing sponsor
            document.getElementById('form-title').textContent = 'Edit Sponsor';
            document.getElementById('sponsor-id').value = sponsor.id;
            document.getElementById('sponsor-name').value = sponsor.sponsor_name;
            document.getElementById('contact-person').value = sponsor.contact_person;
            document.getElementById('email').value = sponsor.email;
            document.getElementById('phone').value = sponsor.phone;
            document.getElementById('sponsorship-amount').value = sponsor.sponsorship_amount || '';
            document.getElementById('address').value = sponsor.address || '';
            document.getElementById('start-date').value = sponsor.start_date || '';
            document.getElementById('end-date').value = sponsor.end_date || '';
            document.getElementById('status').value = sponsor.status;
        } else {
            // Adding new sponsor
            document.getElementById('form-title').textContent = 'Add New Sponsor';
            sponsorForm.reset();
            document.getElementById('sponsor-id').value = '';
        }
        
        // Scroll to form
        sponsorFormContainer.scrollIntoView({ behavior: 'smooth' });
    }
    
    function hideSponsorForm() {
        sponsorFormContainer.style.display = 'none';
    }
    
    function saveSponsor() {
        const sponsorData = {
            sponsor_name: document.getElementById('sponsor-name').value,
            contact_person: document.getElementById('contact-person').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            sponsorship_amount: document.getElementById('sponsorship-amount').value,
            address: document.getElementById('address').value,
            start_date: document.getElementById('start-date').value,
            end_date: document.getElementById('end-date').value,
            status: document.getElementById('status').value
        };
        
        const sponsorId = document.getElementById('sponsor-id').value;
        const method = sponsorId ? 'POST' : 'POST';
        const url = sponsorId 
            ? `/backend/api/sponsors.php?id=${sponsorId}`
            : '/backend/api/sponsors.php';
        
        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(sponsorData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert('Error saving sponsor: ' + data.error);
            } else {
                alert('Sponsor saved successfully!');
                hideSponsorForm();
                loadSponsors(); // Reload the sponsor list
            }
        })
        .catch(error => {
            console.error('Error saving sponsor:', error);
            alert('Error saving sponsor. Please try again.');
        });
    }
    
    function editSponsor(sponsorId) {
        fetch(`/backend/api/sponsors.php?id=${sponsorId}`)
            .then(response => response.json())
            .then(sponsor => {
                if (sponsor.error) {
                    alert('Error fetching sponsor: ' + sponsor.error);
                } else {
                    showSponsorForm(sponsor);
                }
            })
            .catch(error => {
                console.error('Error fetching sponsor:', error);
                alert('Error fetching sponsor. Please try again.');
            });
    }
    
    function deleteSponsor(sponsorId) {
        if (confirm('Are you sure you want to delete this sponsor?')) {
            fetch(`/backend/api/sponsors.php?id=${sponsorId}`, {
                method: 'DELETE'
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    alert('Error deleting sponsor: ' + data.error);
                } else {
                    alert('Sponsor deleted successfully!');
                    loadSponsors(); // Reload the sponsor list
                }
            })
            .catch(error => {
                console.error('Error deleting sponsor:', error);
                alert('Error deleting sponsor. Please try again.');
            });
        }
    }
});
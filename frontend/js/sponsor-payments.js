// Sponsor Payment History functionality
document.addEventListener('DOMContentLoaded', function() {
    // Load payment data from backend
    loadPaymentData();
    
    // Download report button functionality
    const downloadBtn = document.getElementById('downloadBtn');
    if (downloadBtn) {
        downloadBtn.addEventListener('click', function() {
            alert('In a full implementation, this would download a payment report as PDF or CSV.');
        });
    }
    
    // Apply filter button functionality
    const applyFilterBtn = document.getElementById('applyFilter');
    if (applyFilterBtn) {
        applyFilterBtn.addEventListener('click', function() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            const scholar = document.getElementById('scholar').value;
            const status = document.getElementById('status').value;
            
            // In a real application, this would filter the payment data
            alert(`In a full implementation, this would filter payments based on:\nFrom: ${dateFrom}\nTo: ${dateTo}\nScholar: ${scholar}\nStatus: ${status}`);
        });
    }
    
    // View receipt button functionality
    const receiptButtons = document.querySelectorAll('.btn-sm');
    receiptButtons.forEach(button => {
        button.addEventListener('click', function() {
            const paymentId = this.closest('tr').dataset.paymentId;
            if (paymentId) {
                viewReceipt(paymentId);
            } else {
                alert('In a full implementation, this would display or download the payment receipt.');
            }
        });
    });
    
    // Pagination functionality
    const paginationButtons = document.querySelectorAll('.pagination button');
    paginationButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            paginationButtons.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            // In a real application, this would load the selected page of data
            if (!this.textContent.includes('Next')) {
                alert(`In a full implementation, this would load page ${this.textContent}`);
            }
        });
    });
    
    function loadPaymentData() {
        fetch('/backend/api/sponsor-payments.php')
            .then(response => response.json())
            .then(data => {
                renderPaymentData(data);
            })
            .catch(error => {
                console.error('Error loading payment data:', error);
                // Show error message to user
                const tbody = document.querySelector('.table tbody');
                if (tbody) {
                    tbody.innerHTML = '<tr><td colspan="6">Error loading payment data. Please try again later.</td></tr>';
                }
            });
    }
    
    function renderPaymentData(payments) {
        const tbody = document.querySelector('.table tbody');
        if (!tbody) return;
        
        tbody.innerHTML = '';
        
        payments.forEach(payment => {
            const row = document.createElement('tr');
            row.dataset.paymentId = payment.id;
            
            row.innerHTML = `
                <td>${payment.date || ''}</td>
                <td>${payment.student_name || ''}</td>
                <td>${payment.student_id || ''}</td>
                <td>$${parseFloat(payment.amount || 0).toFixed(2)}</td>
                <td>${payment.status || ''}</td>
                <td>
                    <button class="btn btn-primary btn-sm">View Receipt</button>
                </td>
            `;
            
            tbody.appendChild(row);
        });
        
        // Reattach event listeners to receipt buttons
        document.querySelectorAll('.btn-sm').forEach(button => {
            button.addEventListener('click', function() {
                const paymentId = this.closest('tr').dataset.paymentId;
                if (paymentId) {
                    viewReceipt(paymentId);
                } else {
                    alert('In a full implementation, this would display or download the payment receipt.');
                }
            });
        });
    }
    
    function viewReceipt(paymentId) {
        fetch(`/backend/api/sponsor-payments.php?id=${paymentId}`)
            .then(response => response.json())
            .then(payment => {
                // Create a modal or alert with detailed information
                let details = `Payment Receipt:\n\n`;
                details += `Payment ID: ${payment.id}\n`;
                details += `Student: ${payment.student_name || ''} (${payment.student_id || ''})\n`;
                details += `Amount: $${parseFloat(payment.amount || 0).toFixed(2)}\n`;
                details += `Date: ${payment.date || ''}\n`;
                details += `Status: ${payment.status || ''}\n`;
                details += `Description: ${payment.description || 'N/A'}\n`;
                details += `Payment Method: ${payment.payment_method || 'N/A'}\n`;
                
                alert(details);
            })
            .catch(error => {
                console.error('Error fetching payment receipt:', error);
                alert('Error fetching payment receipt. Please try again.');
            });
    }
});
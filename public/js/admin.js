/**
 * Admin Panel JavaScript
 */

(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        initializeAdminPanel();
    });

    function initializeAdminPanel() {
        // Initialize DataTables if available
        initializeDataTables();
        
        // Handle delete confirmations
        initializeDeleteConfirmations();
        
        // Handle form submissions
        initializeFormSubmissions();
        
        // Initialize image preview
        initializeImagePreview();
        
        // Initialize status toggles
        initializeStatusToggles();
    }

    // Initialize DataTables
    function initializeDataTables() {
        if (typeof $.fn.DataTable !== 'undefined') {
            $('.data-table').DataTable({
                responsive: true,
                pageLength: 25,
                order: [[0, 'desc']],
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "Showing 0 to 0 of 0 entries",
                    infoFiltered: "(filtered from _MAX_ total entries)",
                    zeroRecords: "No matching records found",
                    emptyTable: "No data available in table"
                }
            });
        }
    }

    // Delete Confirmations
    function initializeDeleteConfirmations() {
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('delete-btn') || e.target.closest('.delete-btn')) {
                e.preventDefault();
                
                const button = e.target.classList.contains('delete-btn') ? e.target : e.target.closest('.delete-btn');
                const itemName = button.getAttribute('data-name') || 'this item';
                
                if (confirm(`Are you sure you want to delete ${itemName}? This action cannot be undone.`)) {
                    const form = button.closest('form');
                    if (form) {
                        form.submit();
                    }
                }
            }
        });
    }

    // Form Submissions with Validation
    function initializeFormSubmissions() {
        const forms = document.querySelectorAll('.admin-form');
        
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!this.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                this.classList.add('was-validated');
            });
        });
    }

    // Image Preview
    function initializeImagePreview() {
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function() {
                const file = this.files[0];
                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        const previewId = input.getAttribute('data-preview');
                        const preview = document.getElementById(previewId);
                        
                        if (preview) {
                            preview.src = e.target.result;
                            preview.style.display = 'block';
                        } else {
                            // Create preview if doesn't exist
                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.className = 'img-thumbnail mt-2';
                            img.style.maxWidth = '200px';
                            input.parentNode.appendChild(img);
                        }
                    };
                    
                    reader.readAsDataURL(file);
                }
            });
        });
    }

    // Status Toggles
    function initializeStatusToggles() {
        document.querySelectorAll('.status-toggle').forEach(toggle => {
            toggle.addEventListener('change', function() {
                const itemId = this.getAttribute('data-id');
                const itemType = this.getAttribute('data-type');
                const newStatus = this.checked ? 'active' : 'inactive';
                
                // Make AJAX request to update status
                updateStatus(itemType, itemId, newStatus);
            });
        });
    }

    function updateStatus(type, id, status) {
        const formData = new FormData();
        formData.append('action', 'update_status');
        formData.append('id', id);
        formData.append('status', status);

        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAdminToast('Status updated successfully', 'success');
            } else {
                showAdminToast('Failed to update status', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAdminToast('An error occurred', 'danger');
        });
    }

    // Admin Toast Notifications
    window.showAdminToast = function(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        toast.style.cssText = 'top: 80px; right: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 150);
        }, 3000);
    };

    // Bulk Actions
    window.handleBulkAction = function() {
        const checkboxes = document.querySelectorAll('.item-checkbox:checked');
        const action = document.getElementById('bulk-action').value;
        
        if (checkboxes.length === 0) {
            alert('Please select at least one item');
            return;
        }
        
        if (!action) {
            alert('Please select an action');
            return;
        }
        
        if (confirm(`Are you sure you want to ${action} ${checkboxes.length} items?`)) {
            const ids = Array.from(checkboxes).map(cb => cb.value);
            // Process bulk action
            console.log('Bulk action:', action, 'IDs:', ids);
        }
    };

    // Select All Checkboxes
    window.toggleAllCheckboxes = function(source) {
        const checkboxes = document.querySelectorAll('.item-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = source.checked;
        });
    };

    // Export Data
    window.exportData = function(format) {
        window.location.href = `${window.location.pathname}?export=${format}`;
    };

    // Filter Table
    window.filterTable = function(columnIndex, value) {
        const table = document.querySelector('.data-table');
        if (table && $.fn.DataTable) {
            $(table).DataTable().column(columnIndex).search(value).draw();
        }
    };

    // Refresh Data
    window.refreshData = function() {
        showAdminToast('Refreshing data...', 'info');
        setTimeout(() => {
            window.location.reload();
        }, 500);
    };

})();
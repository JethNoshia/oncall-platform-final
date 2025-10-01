/* Admin JavaScript - assets/js/admin.js */
document.addEventListener('DOMContentLoaded', function() {
    // User status toggle
    const statusToggles = document.querySelectorAll('.status-toggle');
    statusToggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const userId = this.getAttribute('data-user-id');
            const isActive = this.checked;
            
            fetch('../../api/admin/toggle-user-status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    user_id: userId,
                    is_active: isActive
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('User status updated successfully', 'success');
                } else {
                    showNotification('Failed to update user status', 'error');
                    this.checked = !isActive; // Revert toggle
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('An error occurred', 'error');
                this.checked = !isActive; // Revert toggle
            });
        });
    });
    
    // Bulk actions
    const bulkActionForm = document.querySelector('#bulk-action-form');
    if (bulkActionForm) {
        bulkActionForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const checkedItems = document.querySelectorAll('input[name="selected_items[]"]:checked');
            const action = document.querySelector('#bulk-action').value;
            
            if (checkedItems.length === 0) {
                showNotification('Please select at least one item', 'warning');
                return;
            }
            
            if (!confirm(`Are you sure you want to ${action} ${checkedItems.length} items?`)) {
                return;
            }
            
            // Process bulk action
            const formData = new FormData(this);
            fetch('../../api/admin/bulk-actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(`Successfully ${action}ed ${data.affected} items`, 'success');
                    setTimeout(() => location.reload(), 2000);
                } else {
                    showNotification(data.message || 'Bulk action failed', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('An error occurred during bulk action', 'error');
            });
        });
    }
    
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.textContent = message;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.classList.add('show');
        }, 100);
        
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 4000);
    }
});
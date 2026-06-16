// Notification handling JavaScript

class NotificationHandler {
    constructor() {
        this.notifications = [];
    }
    
    // Show success notification
    showSuccess(message) {
        this.showNotification(message, 'success');
    }
    
    // Show error notification
    showError(message) {
        this.showNotification(message, 'error');
    }
    
    // Show warning notification
    showWarning(message) {
        this.showNotification(message, 'warning');
    }
    
    // Show info notification
    showInfo(message) {
        this.showNotification(message, 'info');
    }
    
    // Generic notification display
    showNotification(message, type = 'info', duration = 5000) {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type} fixed top-4 right-4 p-4 rounded-lg shadow-lg`;
        
        let bgColor = 'bg-blue-500';
        if (type === 'success') bgColor = 'bg-green-500';
        else if (type === 'error') bgColor = 'bg-red-500';
        else if (type === 'warning') bgColor = 'bg-yellow-500';
        
        notification.innerHTML = `
            <div class="${bgColor} text-white p-4 rounded-lg">
                <p>${message}</p>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Auto-remove after duration
        setTimeout(() => {
            notification.remove();
        }, duration);
    }
    
    // Fetch and display unread notifications
    loadNotifications() {
        // Implementation for loading notifications from server
        makeRequest('/api/notifications')
            .then(data => {
                if (data.success) {
                    this.displayNotifications(data.notifications);
                }
            });
    }
    
    displayNotifications(notifications) {
        const notificationPanel = document.querySelector('[data-notifications-panel]');
        if (!notificationPanel) return;
        
        notificationPanel.innerHTML = '';
        
        if (notifications.length === 0) {
            notificationPanel.innerHTML = '<p class="text-gray-600">No notifications</p>';
            return;
        }
        
        notifications.forEach(notif => {
            const element = document.createElement('div');
            element.className = 'notification-item p-3 border-b hover:bg-gray-50';
            element.innerHTML = `
                <h4 class="font-bold text-gray-800">${notif.title}</h4>
                <p class="text-sm text-gray-600">${notif.message}</p>
                <p class="text-xs text-gray-400">${formatDate(notif.created_at)}</p>
            `;
            notificationPanel.appendChild(element);
        });
    }
}

// Initialize notification handler
const notificationHandler = new NotificationHandler();

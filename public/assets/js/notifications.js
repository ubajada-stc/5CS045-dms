/**
 * Notification Manager
 * Handles real-time notification polling and UI updates
 */
class NotificationManager {
    constructor() {
        this.pollInterval = 15000; // 15 seconds
        this.pollTimer = null;
        this.isPolling = false;

        // DOM elements
        this.bell = document.getElementById('notificationBellToggle');
        this.badge = document.getElementById('notificationBadge');
        this.panel = document.getElementById('notificationPanel');
        this.list = document.getElementById('notificationList');
        this.emptyState = document.getElementById('emptyState');
        this.markAllBtn = document.getElementById('markAllReadBtn');

        this.init();
    }

    /**
     * Initialize the notification system
     */
    init() {
        if (!this.bell || !this.panel) {
            console.warn('Notification elements not found in DOM');
            return;
        }

        // Set up event listeners
        this.setupEventListeners();

        // Start polling
        this.startPolling();

        // Initial fetch
        this.fetchNotifications();
    }

    /**
     * Set up DOM event listeners
     */
    setupEventListeners() {
        // Toggle notification panel
        this.bell.addEventListener('click', (e) => {
            e.stopPropagation();
            this.togglePanel();
        });

        // Close panel when clicking outside
        document.addEventListener('click', (e) => {
            if (!this.bell.contains(e.target) && !this.panel.contains(e.target)) {
                this.closePanel();
            }
        });

        // Close panel on ESC key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.closePanel();
            }
        });

        // Mark all as read
        if (this.markAllBtn) {
            this.markAllBtn.addEventListener('click', () => {
                this.markAllAsRead();
            });
        }
    }

    /**
     * Start polling for notifications
     */
    startPolling() {
        if (this.isPolling) return;

        this.isPolling = true;
        this.pollTimer = setInterval(() => {
            this.fetchNotifications();
        }, this.pollInterval);
    }

    /**
     * Stop polling
     */
    stopPolling() {
        if (this.pollTimer) {
            clearInterval(this.pollTimer);
            this.pollTimer = null;
        }
        this.isPolling = false;
    }

    /**
     * Fetch notifications from server
     */
    async fetchNotifications() {
        try {
            const response = await fetch('/dms/notifications/unread');

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();

            if (result.success) {
                this.updateUI(result.data.notifications, result.data.unreadCount);
            } else {
                console.error('Failed to fetch notifications:', result.message);
            }
        } catch (error) {
            console.error('Error fetching notifications:', error);
        }
    }

    /**
     * Update the UI with new notification data
     */
    updateUI(notifications, unreadCount) {
        // Update badge
        this.updateBadge(unreadCount);

        // Update notification list
        this.renderNotifications(notifications);

        // Show/hide "Mark all as read" button
        if (this.markAllBtn) {
            if (unreadCount > 0) {
                this.markAllBtn.classList.remove('hidden');
            } else {
                this.markAllBtn.classList.add('hidden');
            }
        }
    }

    /**
     * Update the notification badge
     */
    updateBadge(count) {
        if (!this.badge) return;

        if (count > 0) {
            this.badge.textContent = count > 99 ? '99+' : count;
            this.badge.classList.remove('hidden');
        } else {
            this.badge.classList.add('hidden');
        }
    }

    /**
     * Render notifications in the list
     */
    renderNotifications(notifications) {
        if (!this.list) return;

        // Clear current list
        this.list.innerHTML = '';

        if (notifications.length === 0) {
            // Show empty state
            this.list.appendChild(this.emptyState);
        } else {
            // Hide empty state if it exists in the DOM
            if (this.emptyState && this.emptyState.parentNode) {
                this.emptyState.remove();
            }

            // Render each notification
            notifications.forEach(notification => {
                const item = this.createNotificationItem(notification);
                this.list.appendChild(item);
            });
        }
    }

    /**
     * Create a notification item element
     */
    createNotificationItem(notification) {
        const item = document.createElement('div');
        item.className = 'notification-item unread';
        item.dataset.guid = notification.guid;

        item.innerHTML = `
            <div class="notification-icon ${notification.colorClass}">
                ${notification.icon}
            </div>
            <div class="notification-content">
                <p class="notification-title">${this.escapeHtml(notification.title)}</p>
                <p class="notification-message">${this.escapeHtml(notification.message)}</p>
                <span class="notification-time">${this.escapeHtml(notification.timeAgo)}</span>
            </div>
        `;

        // Add click handler to mark as read
        item.addEventListener('click', () => {
            this.markAsRead(notification.guid);
        });

        return item;
    }

    /**
     * Mark a notification as read
     */
    async markAsRead(guid) {
        try {
            const response = await fetch(`/dms/notifications/mark-read/${guid}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();

            if (result.success) {
                // Remove the notification from UI
                const item = document.querySelector(`[data-guid="${guid}"]`);
                if (item) {
                    item.style.transition = 'opacity 0.3s';
                    item.style.opacity = '0';
                    setTimeout(() => {
                        item.remove();

                        // Check if list is now empty
                        if (this.list.children.length === 0) {
                            this.list.appendChild(this.emptyState);
                        }
                    }, 300);
                }

                // Update badge
                this.updateBadge(result.data.unreadCount);

                // Hide "Mark all as read" button if no unread notifications
                if (result.data.unreadCount === 0 && this.markAllBtn) {
                    this.markAllBtn.classList.add('hidden');
                }
            } else {
                console.error('Failed to mark notification as read:', result.message);
            }
        } catch (error) {
            console.error('Error marking notification as read:', error);
        }
    }

    /**
     * Mark all notifications as read
     */
    async markAllAsRead() {
        try {
            const response = await fetch('/dms/notifications/mark-all-read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();

            if (result.success) {
                // Clear all notifications from UI
                this.list.innerHTML = '';
                this.list.appendChild(this.emptyState);

                // Update badge
                this.updateBadge(0);

                // Hide "Mark all as read" button
                if (this.markAllBtn) {
                    this.markAllBtn.classList.add('hidden');
                }
            } else {
                console.error('Failed to mark all notifications as read:', result.message);
            }
        } catch (error) {
            console.error('Error marking all notifications as read:', error);
        }
    }

    /**
     * Toggle notification panel
     */
    togglePanel() {
        const isOpen = this.panel.classList.contains('show');

        if (isOpen) {
            this.closePanel();
        } else {
            this.openPanel();
        }
    }

    /**
     * Open notification panel
     */
    openPanel() {
        this.panel.classList.add('show');
        this.bell.setAttribute('aria-expanded', 'true');
    }

    /**
     * Close notification panel
     */
    closePanel() {
        this.panel.classList.remove('show');
        this.bell.setAttribute('aria-expanded', 'false');
    }

    /**
     * Escape HTML to prevent XSS
     */
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    /**
     * Destroy the notification manager (cleanup)
     */
    destroy() {
        this.stopPolling();
    }
}

// Initialize notification manager when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    window.notificationManager = new NotificationManager();
});

// Cleanup on page unload
window.addEventListener('beforeunload', function() {
    if (window.notificationManager) {
        window.notificationManager.destroy();
    }
});

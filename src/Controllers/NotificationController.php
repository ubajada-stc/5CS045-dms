<?php

namespace App\Controllers;

use App\Repositories\NotificationRepository;
use App\Config\Database;

class NotificationController
{
    private NotificationRepository $notificationRepository;

    public function __construct()
    {
        $db = Database::getInstance()->getConnection();
        $this->notificationRepository = new NotificationRepository($db);
    }

    /**
     * GET /notifications/unread
     * Returns unread notifications with count (for polling)
     */
    public function getUnread(): void
    {
        requireAuth();

        try {
            $userId = getCurrentUserId();
            $notifications = $this->notificationRepository->findUnreadByUserId($userId, 10);
            $count = $this->notificationRepository->countUnreadByUserId($userId);

            // Format notifications for JSON response
            $formattedNotifications = array_map(function($notification) {
                return [
                    'id' => $notification->getId(),
                    'guid' => $notification->getGuid(),
                    'type' => $notification->getType(),
                    'title' => $notification->getTitle(),
                    'message' => $notification->getMessage(),
                    'orderId' => $notification->getOrderId(),
                    'icon' => $notification->getIcon(),
                    'colorClass' => $notification->getColorClass(),
                    'timeAgo' => $notification->getTimeAgo(),
                    'createdAt' => $notification->getFormattedTime(),
                ];
            }, $notifications);

            echo json_encode([
                'success' => true,
                'data' => [
                    'notifications' => $formattedNotifications,
                    'unreadCount' => $count
                ]
            ]);
        } catch (\Exception $e) {
            error_log("Error fetching notifications: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Failed to fetch notifications'
            ]);
        }
    }

    /**
     * POST /notifications/mark-read/{guid}
     * Marks a notification as read
     */
    public function markAsRead(string $guid): void
    {
        requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            return;
        }

        try {
            $notification = $this->notificationRepository->findByGuid($guid);

            if (!$notification) {
                echo json_encode(['success' => false, 'message' => 'Notification not found']);
                return;
            }

            // Verify ownership
            if ($notification->getUserId() !== getCurrentUserId()) {
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                return;
            }

            $success = $this->notificationRepository->markAsRead($notification->getId());

            echo json_encode([
                'success' => $success,
                'data' => [
                    'unreadCount' => $this->notificationRepository->countUnreadByUserId(getCurrentUserId())
                ]
            ]);
        } catch (\Exception $e) {
            error_log("Error marking notification as read: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Server error']);
        }
    }

    /**
     * POST /notifications/mark-all-read
     * Marks all notifications as read for current user
     */
    public function markAllAsRead(): void
    {
        requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            return;
        }

        try {
            $userId = getCurrentUserId();
            $success = $this->notificationRepository->markAllAsReadByUserId($userId);

            echo json_encode([
                'success' => $success,
                'data' => ['unreadCount' => 0]
            ]);
        } catch (\Exception $e) {
            error_log("Error marking all notifications as read: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Server error']);
        }
    }
}

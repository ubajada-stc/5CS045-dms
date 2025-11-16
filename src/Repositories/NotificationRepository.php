<?php

namespace App\Repositories;

use App\Config\Database;
use App\Models\Notification;
use PDO;

class NotificationRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Create a new notification
     */
    public function create(Notification $notification): ?Notification
    {
        $sql = "INSERT INTO notifications (guid, user_id, order_id, type, title, message, is_read) 
                VALUES (:guid, :user_id, :order_id, :type, :title, :message, :is_read)";

        try {
            $stmt = $this->db->prepare($sql);
            
            $guid = generateGuid();
            
            $stmt->execute([
                ':guid' => $guid,
                ':user_id' => $notification->getUserId(),
                ':order_id' => $notification->getOrderId(),
                ':type' => $notification->getType(),
                ':title' => $notification->getTitle(),
                ':message' => $notification->getMessage(),
                ':is_read' => $notification->getIsRead() ? 1 : 0
            ]);

            $notificationId = $this->db->lastInsertId();
            return $this->findById($notificationId);

        } catch (\PDOException $e) {
            error_log("Error creating notification: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find notification by ID
     */
    public function findById(int $id): ?Notification
    {
        $sql = "SELECT * FROM notifications WHERE id = :id LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            $data = $stmt->fetch();
            
            if ($data) {
                return Notification::fromArray($data);
            }
            
            return null;

        } catch (\PDOException $e) {
            error_log("Error finding notification by ID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find notification by GUID
     */
    public function findByGuid(string $guid): ?Notification
    {
        $sql = "SELECT * FROM notifications WHERE guid = :guid LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':guid' => $guid]);
            
            $data = $stmt->fetch();
            
            if ($data) {
                return Notification::fromArray($data);
            }
            
            return null;

        } catch (\PDOException $e) {
            error_log("Error finding notification by GUID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find all notifications for a user
     */
    public function findByUserId(int $userId, int $limit = 50): array
    {
        $sql = "SELECT * FROM notifications 
                WHERE user_id = :user_id 
                ORDER BY created_at DESC 
                LIMIT :limit";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            $notifications = [];
            while ($data = $stmt->fetch()) {
                $notifications[] = Notification::fromArray($data);
            }
            
            return $notifications;

        } catch (\PDOException $e) {
            error_log("Error finding notifications by user: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Find unread notifications for a user
     */
    public function findUnreadByUserId(int $userId, int $limit = 50): array
    {
        $sql = "SELECT * FROM notifications 
                WHERE user_id = :user_id AND is_read = 0 
                ORDER BY created_at DESC 
                LIMIT :limit";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            $notifications = [];
            while ($data = $stmt->fetch()) {
                $notifications[] = Notification::fromArray($data);
            }
            
            return $notifications;

        } catch (\PDOException $e) {
            error_log("Error finding unread notifications: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Find notifications for an order
     */
    public function findByOrderId(int $orderId): array
    {
        $sql = "SELECT * FROM notifications 
                WHERE order_id = :order_id 
                ORDER BY created_at DESC";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':order_id' => $orderId]);
            
            $notifications = [];
            while ($data = $stmt->fetch()) {
                $notifications[] = Notification::fromArray($data);
            }
            
            return $notifications;

        } catch (\PDOException $e) {
            error_log("Error finding notifications by order: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Find notifications by type
     */
    public function findByType(string $type): array
    {
        $sql = "SELECT * FROM notifications 
                WHERE type = :type 
                ORDER BY created_at DESC";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':type' => $type]);
            
            $notifications = [];
            while ($data = $stmt->fetch()) {
                $notifications[] = Notification::fromArray($data);
            }
            
            return $notifications;

        } catch (\PDOException $e) {
            error_log("Error finding notifications by type: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(int $notificationId): bool
    {
        $sql = "UPDATE notifications SET is_read = 1 WHERE id = :id";

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $notificationId]);

        } catch (\PDOException $e) {
            error_log("Error marking notification as read: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mark all notifications as read for a user
     */
    public function markAllAsReadByUserId(int $userId): bool
    {
        $sql = "UPDATE notifications SET is_read = 1 WHERE user_id = :user_id AND is_read = 0";

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':user_id' => $userId]);

        } catch (\PDOException $e) {
            error_log("Error marking all notifications as read: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Count unread notifications for a user
     */
    public function countUnreadByUserId(int $userId): int
    {
        $sql = "SELECT COUNT(*) as count FROM notifications 
                WHERE user_id = :user_id AND is_read = 0";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':user_id' => $userId]);
            
            $result = $stmt->fetch();
            return $result['count'];

        } catch (\PDOException $e) {
            error_log("Error counting unread notifications: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Count all notifications for a user
     */
    public function countByUserId(int $userId): int
    {
        $sql = "SELECT COUNT(*) as count FROM notifications WHERE user_id = :user_id";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':user_id' => $userId]);
            
            $result = $stmt->fetch();
            return $result['count'];

        } catch (\PDOException $e) {
            error_log("Error counting notifications: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Delete notification
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM notifications WHERE id = :id";
        
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $id]);

        } catch (\PDOException $e) {
            error_log("Error deleting notification: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete all notifications for a user
     */
    public function deleteByUserId(int $userId): bool
    {
        $sql = "DELETE FROM notifications WHERE user_id = :user_id";
        
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':user_id' => $userId]);

        } catch (\PDOException $e) {
            error_log("Error deleting user notifications: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete old read notifications (cleanup)
     */
    public function deleteOldRead(int $daysOld = 30): bool
    {
        $sql = "DELETE FROM notifications 
                WHERE is_read = 1 
                AND created_at < DATE_SUB(NOW(), INTERVAL :days DAY)";
        
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':days' => $daysOld]);

        } catch (\PDOException $e) {
            error_log("Error deleting old notifications: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Notify user (convenience method)
     */
    public function notify(
        int $userId,
        string $type,
        string $title,
        string $message,
        ?int $orderId = null
    ): ?Notification {
        $notification = Notification::create($userId, $type, $title, $message, $orderId);
        return $this->create($notification);
    }

    /**
     * Notify multiple users at once
     */
    public function notifyMultiple(
        array $userIds,
        string $type,
        string $title,
        string $message,
        ?int $orderId = null
    ): int {
        $count = 0;
        foreach ($userIds as $userId) {
            if ($this->notify($userId, $type, $title, $message, $orderId)) {
                $count++;
            }
        }
        return $count;
    }
}
<?php

namespace App\Models;

class Notification
{
    private $id;
    private $guid;
    private $userId;
    private $orderId;
    private $type;
    private $title;
    private $message;
    private $isRead;
    private $createdAt;

    // Empty constructor
    public function __construct() {}

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getGuid(): ?string
    {
        return $this->guid;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getOrderId(): ?int
    {
        return $this->orderId;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function getIsRead(): ?bool
    {
        return $this->isRead;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    // Setters
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setGuid(string $guid): void
    {
        $this->guid = $guid;
    }

    public function setUserId(int $userId): void
    {
        $this->userId = $userId;
    }

    public function setOrderId(?int $orderId): void
    {
        $this->orderId = $orderId;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function setMessage(string $message): void
    {
        $this->message = $message;
    }

    public function setIsRead(bool $isRead): void
    {
        $this->isRead = $isRead;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    // Factory Methods

    /**
     * Create a new Notification instance
     */
    public static function create(
        int $userId,
        string $type,
        string $title,
        string $message,
        ?int $orderId = null
    ): self {
        $notification = new self();
        $notification->setUserId($userId);
        $notification->setType($type);
        $notification->setTitle($title);
        $notification->setMessage($message);
        $notification->setOrderId($orderId);
        $notification->setIsRead(false);
        return $notification;
    }

    /**
     * Create a Notification instance from database row
     */
    public static function fromArray(array $data): self
    {
        $notification = new self();
        
        if (isset($data['id'])) {
            $notification->setId($data['id']);
        }
        
        if (isset($data['guid'])) {
            $notification->setGuid($data['guid']);
        }
        
        if (isset($data['user_id'])) {
            $notification->setUserId($data['user_id']);
        }
        
        if (isset($data['order_id'])) {
            $notification->setOrderId($data['order_id']);
        }
        
        if (isset($data['type'])) {
            $notification->setType($data['type']);
        }
        
        if (isset($data['title'])) {
            $notification->setTitle($data['title']);
        }
        
        if (isset($data['message'])) {
            $notification->setMessage($data['message']);
        }
        
        if (isset($data['is_read'])) {
            $notification->setIsRead((bool)$data['is_read']);
        }
        
        if (isset($data['created_at'])) {
            $notification->setCreatedAt($data['created_at']);
        }
        
        return $notification;
    }

    // Helper methods

    /**
     * Check if notification is unread
     */
    public function isUnread(): bool
    {
        return $this->isRead === false;
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(): void
    {
        $this->isRead = true;
    }

    /**
     * Check if notification is related to an order
     */
    public function hasOrder(): bool
    {
        return $this->orderId !== null;
    }

    /**
     * Get notification icon based on type
     */
    public function getIcon(): string
    {
        $icons = [
            'order_created' => '📦',
            'order_assigned' => '👤',
            'driver_assigned' => '🚗',
            'status_changed' => '🔄',
            'order_picked_up' => '📤',
            'order_in_transit' => '🚚',
            'order_delivered' => '✅',
            'order_cancelled' => '❌',
            'system' => '⚙️',
            'warning' => '⚠️',
            'info' => 'ℹ️'
        ];
        
        return $icons[$this->type] ?? '🔔';
    }

    /**
     * Get notification color class based on type
     */
    public function getColorClass(): string
    {
        $colors = [
            'order_created' => 'primary',
            'order_assigned' => 'info',
            'driver_assigned' => 'info',
            'status_changed' => 'secondary',
            'order_picked_up' => 'warning',
            'order_in_transit' => 'primary',
            'order_delivered' => 'success',
            'order_cancelled' => 'danger',
            'system' => 'secondary',
            'warning' => 'warning',
            'info' => 'info'
        ];
        
        return $colors[$this->type] ?? 'secondary';
    }

    /**
     * Get formatted time (e.g., "2 hours ago")
     */
    public function getTimeAgo(): string
    {
        $timestamp = strtotime($this->createdAt);
        $diff = time() - $timestamp;
        
        if ($diff < 60) {
            return 'Just now';
        } elseif ($diff < 3600) {
            $minutes = floor($diff / 60);
            return $minutes . ' minute' . ($minutes > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 604800) {
            $days = floor($diff / 86400);
            return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
        } else {
            return formatDate($this->createdAt, 'M d, Y');
        }
    }

    /**
     * Get formatted timestamp
     */
    public function getFormattedTime(): string
    {
        return formatDate($this->createdAt);
    }
}
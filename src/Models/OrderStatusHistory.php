<?php

namespace App\Models;

class OrderStatusHistory
{
    private $id;
    private $guid;
    private $orderId;
    private $status;
    private $changedBy;
    private $notes;
    private $locationLat;
    private $locationLng;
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

    public function getOrderId(): ?int
    {
        return $this->orderId;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getChangedBy(): ?int
    {
        return $this->changedBy;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function getLocationLat(): ?float
    {
        return $this->locationLat;
    }

    public function getLocationLng(): ?float
    {
        return $this->locationLng;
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

    public function setOrderId(int $orderId): void
    {
        $this->orderId = $orderId;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function setChangedBy(?int $changedBy): void
    {
        $this->changedBy = $changedBy;
    }

    public function setNotes(?string $notes): void
    {
        $this->notes = $notes;
    }

    public function setLocationLat(?float $locationLat): void
    {
        $this->locationLat = $locationLat;
    }

    public function setLocationLng(?float $locationLng): void
    {
        $this->locationLng = $locationLng;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    // Factory Methods

    /**
     * Create a new OrderStatusHistory instance
     */
    public static function create(
        int $orderId,
        string $status,
        ?int $changedBy = null,
        ?string $notes = null,
        ?float $locationLat = null,
        ?float $locationLng = null
    ): self {
        $history = new self();
        $history->setOrderId($orderId);
        $history->setStatus($status);
        $history->setChangedBy($changedBy);
        $history->setNotes($notes);
        $history->setLocationLat($locationLat);
        $history->setLocationLng($locationLng);
        return $history;
    }

    /**
     * Create an OrderStatusHistory instance from database row
     */
    public static function fromArray(array $data): self
    {
        $history = new self();
        
        if (isset($data['id'])) {
            $history->setId($data['id']);
        }
        
        if (isset($data['guid'])) {
            $history->setGuid($data['guid']);
        }
        
        if (isset($data['order_id'])) {
            $history->setOrderId($data['order_id']);
        }
        
        if (isset($data['status'])) {
            $history->setStatus($data['status']);
        }
        
        if (isset($data['changed_by'])) {
            $history->setChangedBy($data['changed_by']);
        }
        
        if (isset($data['notes'])) {
            $history->setNotes($data['notes']);
        }
        
        if (isset($data['location_lat'])) {
            $history->setLocationLat($data['location_lat']);
        }
        
        if (isset($data['location_lng'])) {
            $history->setLocationLng($data['location_lng']);
        }
        
        if (isset($data['created_at'])) {
            $history->setCreatedAt($data['created_at']);
        }
        
        return $history;
    }

    // Helper methods

    /**
     * Check if this history entry has location data
     */
    public function hasLocation(): bool
    {
        return $this->locationLat !== null && $this->locationLng !== null;
    }

    /**
     * Get location as array
     */
    public function getLocation(): ?array
    {
        if ($this->hasLocation()) {
            return [
                'lat' => $this->locationLat,
                'lng' => $this->locationLng
            ];
        }
        return null;
    }

    /**
     * Get status display information
     */
    public function getStatusInfo(): array
    {
        $statusInfo = [
            'pending' => ['label' => 'Pending', 'icon' => '⏳'],
            'assigned' => ['label' => 'Assigned', 'icon' => '👤'],
            'picked_up' => ['label' => 'Picked Up', 'icon' => '📦'],
            'in_transit' => ['label' => 'In Transit', 'icon' => '🚚'],
            'delivered' => ['label' => 'Delivered', 'icon' => '✅'],
            'cancelled' => ['label' => 'Cancelled', 'icon' => '❌']
        ];
        
        return $statusInfo[$this->status] ?? ['label' => 'Unknown', 'icon' => '❓'];
    }

    /**
     * Get formatted timestamp
     */
    public function getFormattedTime(): string
    {
        return formatDate($this->createdAt);
    }
}
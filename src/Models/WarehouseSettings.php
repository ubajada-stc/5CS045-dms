<?php

namespace App\Models;

class WarehouseSettings
{
    private $id;
    private $guid;
    private $name;
    private $address;
    private $lat;
    private $lng;
    private $contactName;
    private $contactPhone;
    private $isDefault;
    private $status;
    private $createdAt;
    private $updatedAt;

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

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function getLat(): ?float
    {
        return $this->lat;
    }

    public function getLng(): ?float
    {
        return $this->lng;
    }

    public function getContactName(): ?string
    {
        return $this->contactName;
    }

    public function getContactPhone(): ?string
    {
        return $this->contactPhone;
    }

    public function getIsDefault(): ?bool
    {
        return $this->isDefault;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updatedAt;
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

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setAddress(string $address): void
    {
        $this->address = $address;
    }

    public function setLat(float $lat): void
    {
        $this->lat = $lat;
    }

    public function setLng(float $lng): void
    {
        $this->lng = $lng;
    }

    public function setContactName(string $contactName): void
    {
        $this->contactName = $contactName;
    }

    public function setContactPhone(string $contactPhone): void
    {
        $this->contactPhone = $contactPhone;
    }

    public function setIsDefault(bool $isDefault): void
    {
        $this->isDefault = $isDefault;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function setUpdatedAt(string $updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }

    // Factory Methods

    /**
     * Create a new WarehouseSettings instance
     */
    public static function create(
        string $name,
        string $address,
        float $lat,
        float $lng,
        string $contactName,
        string $contactPhone,
        bool $isDefault = false
    ): self {
        $warehouse = new self();
        $warehouse->setName($name);
        $warehouse->setAddress($address);
        $warehouse->setLat($lat);
        $warehouse->setLng($lng);
        $warehouse->setContactName($contactName);
        $warehouse->setContactPhone($contactPhone);
        $warehouse->setIsDefault($isDefault);
        $warehouse->setStatus('active');
        return $warehouse;
    }

    /**
     * Create a WarehouseSettings instance from database row
     */
    public static function fromArray(array $data): self
    {
        $warehouse = new self();

        if (isset($data['id'])) {
            $warehouse->setId($data['id']);
        }

        if (isset($data['guid'])) {
            $warehouse->setGuid($data['guid']);
        }

        if (isset($data['name'])) {
            $warehouse->setName($data['name']);
        }

        if (isset($data['address'])) {
            $warehouse->setAddress($data['address']);
        }

        if (isset($data['lat'])) {
            $warehouse->setLat($data['lat']);
        }

        if (isset($data['lng'])) {
            $warehouse->setLng($data['lng']);
        }

        if (isset($data['contact_name'])) {
            $warehouse->setContactName($data['contact_name']);
        }

        if (isset($data['contact_phone'])) {
            $warehouse->setContactPhone($data['contact_phone']);
        }

        if (isset($data['is_default'])) {
            $warehouse->setIsDefault((bool)$data['is_default']);
        }

        if (isset($data['status'])) {
            $warehouse->setStatus($data['status']);
        }

        if (isset($data['created_at'])) {
            $warehouse->setCreatedAt($data['created_at']);
        }

        if (isset($data['updated_at'])) {
            $warehouse->setUpdatedAt($data['updated_at']);
        }

        return $warehouse;
    }

    // Helper methods

    /**
     * Check if this is the default warehouse
     */
    public function isDefault(): bool
    {
        return $this->isDefault === true;
    }

    /**
     * Check if warehouse is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Get location as array [lat, lng]
     */
    public function getLocationArray(): array
    {
        return [
            'lat' => $this->lat,
            'lng' => $this->lng
        ];
    }

    /**
     * Get display name (warehouse name)
     */
    public function getDisplayName(): string
    {
        return $this->name;
    }

    /**
     * Get status badge info for UI
     */
    public function getStatusBadge(): array
    {
        if ($this->isDefault()) {
            return [
                'text' => 'Default',
                'class' => 'bg-primary-500 text-white'
            ];
        }

        if ($this->isActive()) {
            return [
                'text' => 'Active',
                'class' => 'bg-success-500 text-white'
            ];
        }

        return [
            'text' => 'Inactive',
            'class' => 'bg-gray-500 text-white'
        ];
    }
}

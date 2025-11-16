<?php

namespace App\Models;

class CustomerAddress
{
    private $id;
    private $guid;
    private $userId;
    private $label;
    private $address;
    private $lat;
    private $lng;
    private $contactName;
    private $contactPhone;
    private $isDefault;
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

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getLabel(): ?string
    {
        return $this->label;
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

    public function setUserId(int $userId): void
    {
        $this->userId = $userId;
    }

    public function setLabel(string $label): void
    {
        $this->label = $label;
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

    public function setContactName(?string $contactName): void
    {
        $this->contactName = $contactName;
    }

    public function setContactPhone(?string $contactPhone): void
    {
        $this->contactPhone = $contactPhone;
    }

    public function setIsDefault(bool $isDefault): void
    {
        $this->isDefault = $isDefault;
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
     * Create a new CustomerAddress instance
     */
    public static function create(
        int $userId,
        string $label,
        string $address,
        float $lat,
        float $lng,
        ?string $contactName = null,
        ?string $contactPhone = null,
        bool $isDefault = false
    ): self {
        $customerAddress = new self();
        $customerAddress->setUserId($userId);
        $customerAddress->setLabel($label);
        $customerAddress->setAddress($address);
        $customerAddress->setLat($lat);
        $customerAddress->setLng($lng);
        $customerAddress->setContactName($contactName);
        $customerAddress->setContactPhone($contactPhone);
        $customerAddress->setIsDefault($isDefault);
        return $customerAddress;
    }

    /**
     * Create a CustomerAddress instance from database row
     */
    public static function fromArray(array $data): self
    {
        $customerAddress = new self();
        
        if (isset($data['id'])) {
            $customerAddress->setId($data['id']);
        }
        
        if (isset($data['guid'])) {
            $customerAddress->setGuid($data['guid']);
        }
        
        if (isset($data['user_id'])) {
            $customerAddress->setUserId($data['user_id']);
        }
        
        if (isset($data['label'])) {
            $customerAddress->setLabel($data['label']);
        }
        
        if (isset($data['address'])) {
            $customerAddress->setAddress($data['address']);
        }
        
        if (isset($data['lat'])) {
            $customerAddress->setLat($data['lat']);
        }
        
        if (isset($data['lng'])) {
            $customerAddress->setLng($data['lng']);
        }
        
        if (isset($data['contact_name'])) {
            $customerAddress->setContactName($data['contact_name']);
        }
        
        if (isset($data['contact_phone'])) {
            $customerAddress->setContactPhone($data['contact_phone']);
        }
        
        if (isset($data['is_default'])) {
            $customerAddress->setIsDefault((bool)$data['is_default']);
        }
        
        if (isset($data['created_at'])) {
            $customerAddress->setCreatedAt($data['created_at']);
        }
        
        if (isset($data['updated_at'])) {
            $customerAddress->setUpdatedAt($data['updated_at']);
        }
        
        return $customerAddress;
    }

    // Helper methods

    /**
     * Check if this is the default address
     */
    public function isDefault(): bool
    {
        return $this->isDefault === true;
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
     * Get full display name (label + address)
     */
    public function getDisplayName(): string
    {
        return $this->label . ': ' . $this->address;
    }

    /**
     * Check if address has contact information
     */
    public function hasContactInfo(): bool
    {
        return !empty($this->contactName) || !empty($this->contactPhone);
    }
}
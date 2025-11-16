<?php

namespace App\Models;

class Driver
{
    private $id;
    private $guid;
    private $userId;
    private $vehicleType;
    private $vehiclePlate;
    private $licenseNumber;
    private $availabilityStatus;
    private $currentLocationLat;
    private $currentLocationLng;
    private $lastLocationUpdate;
    private $rating;
    private $totalDeliveries;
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

    public function getVehicleType(): ?string
    {
        return $this->vehicleType;
    }

    public function getVehiclePlate(): ?string
    {
        return $this->vehiclePlate;
    }

    public function getLicenseNumber(): ?string
    {
        return $this->licenseNumber;
    }

    public function getAvailabilityStatus(): ?string
    {
        return $this->availabilityStatus;
    }

    public function getCurrentLocationLat(): ?float
    {
        return $this->currentLocationLat;
    }

    public function getCurrentLocationLng(): ?float
    {
        return $this->currentLocationLng;
    }

    public function getLastLocationUpdate(): ?string
    {
        return $this->lastLocationUpdate;
    }

    public function getRating(): ?float
    {
        return $this->rating;
    }

    public function getTotalDeliveries(): ?int
    {
        return $this->totalDeliveries;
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

    public function setVehicleType(string $vehicleType): void
    {
        $this->vehicleType = $vehicleType;
    }

    public function setVehiclePlate(string $vehiclePlate): void
    {
        $this->vehiclePlate = $vehiclePlate;
    }

    public function setLicenseNumber(string $licenseNumber): void
    {
        $this->licenseNumber = $licenseNumber;
    }

    public function setAvailabilityStatus(string $availabilityStatus): void
    {
        $this->availabilityStatus = $availabilityStatus;
    }

    public function setCurrentLocationLat(?float $currentLocationLat): void
    {
        $this->currentLocationLat = $currentLocationLat;
    }

    public function setCurrentLocationLng(?float $currentLocationLng): void
    {
        $this->currentLocationLng = $currentLocationLng;
    }

    public function setLastLocationUpdate(?string $lastLocationUpdate): void
    {
        $this->lastLocationUpdate = $lastLocationUpdate;
    }

    public function setRating(float $rating): void
    {
        $this->rating = $rating;
    }

    public function setTotalDeliveries(int $totalDeliveries): void
    {
        $this->totalDeliveries = $totalDeliveries;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    // Factory Methods

    /**
     * Create a new Driver instance
     */
    public static function create(
        int $userId,
        string $vehicleType,
        string $vehiclePlate,
        string $licenseNumber
    ): self {
        $driver = new self();
        $driver->setUserId($userId);
        $driver->setVehicleType($vehicleType);
        $driver->setVehiclePlate($vehiclePlate);
        $driver->setLicenseNumber($licenseNumber);
        $driver->setAvailabilityStatus('offline');
        $driver->setRating(0.00);
        $driver->setTotalDeliveries(0);
        return $driver;
    }

    /**
     * Create a Driver instance from database row
     */
    public static function fromArray(array $data): self
    {
        $driver = new self();
        
        if (isset($data['id'])) {
            $driver->setId($data['id']);
        }
        
        if (isset($data['guid'])) {
            $driver->setGuid($data['guid']);
        }
        
        if (isset($data['user_id'])) {
            $driver->setUserId($data['user_id']);
        }
        
        if (isset($data['vehicle_type'])) {
            $driver->setVehicleType($data['vehicle_type']);
        }
        
        if (isset($data['vehicle_plate'])) {
            $driver->setVehiclePlate($data['vehicle_plate']);
        }
        
        if (isset($data['license_number'])) {
            $driver->setLicenseNumber($data['license_number']);
        }
        
        if (isset($data['availability_status'])) {
            $driver->setAvailabilityStatus($data['availability_status']);
        }
        
        if (isset($data['current_location_lat'])) {
            $driver->setCurrentLocationLat($data['current_location_lat']);
        }
        
        if (isset($data['current_location_lng'])) {
            $driver->setCurrentLocationLng($data['current_location_lng']);
        }
        
        if (isset($data['last_location_update'])) {
            $driver->setLastLocationUpdate($data['last_location_update']);
        }
        
        if (isset($data['rating'])) {
            $driver->setRating($data['rating']);
        }
        
        if (isset($data['total_deliveries'])) {
            $driver->setTotalDeliveries($data['total_deliveries']);
        }
        
        if (isset($data['created_at'])) {
            $driver->setCreatedAt($data['created_at']);
        }
        
        return $driver;
    }

    // Helper methods

    /**
     * Check if driver is available for assignment
     */
    public function isAvailable(): bool
    {
        return $this->availabilityStatus === 'available';
    }

    /**
     * Check if driver is busy
     */
    public function isBusy(): bool
    {
        return $this->availabilityStatus === 'busy';
    }

    /**
     * Check if driver is offline
     */
    public function isOffline(): bool
    {
        return $this->availabilityStatus === 'offline';
    }

    /**
     * Check if driver has location data
     */
    public function hasLocation(): bool
    {
        return $this->currentLocationLat !== null && $this->currentLocationLng !== null;
    }

    /**
     * Get location as array [lat, lng]
     */
    public function getLocationArray(): ?array
    {
        if ($this->hasLocation()) {
            return [
                'lat' => $this->currentLocationLat,
                'lng' => $this->currentLocationLng
            ];
        }
        return null;
    }
}
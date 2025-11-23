<?php

namespace App\Repositories;

use App\Config\Database;
use App\Models\Driver;

class DriverRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Create a new driver in the database
     */
    public function create(Driver $driver): ?Driver
    {
        $sql = "INSERT INTO drivers (guid, user_id, vehicle_type, vehicle_plate, license_number,
                availability_status, total_deliveries)
                VALUES (:guid, :user_id, :vehicle_type, :vehicle_plate, :license_number,
                :availability_status, :total_deliveries)";

        try {
            $stmt = $this->db->prepare($sql);
            
            $guid = generateGuid();
            
            $stmt->execute([
                ':guid' => $guid,
                ':user_id' => $driver->getUserId(),
                ':vehicle_type' => $driver->getVehicleType(),
                ':vehicle_plate' => $driver->getVehiclePlate(),
                ':license_number' => $driver->getLicenseNumber(),
                ':availability_status' => $driver->getAvailabilityStatus(),
                ':total_deliveries' => $driver->getTotalDeliveries()
            ]);

            $driverId = $this->db->lastInsertId();
            return $this->findById($driverId);

        } catch (\PDOException $e) {
            error_log("Error creating driver: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find driver by ID
     */
    public function findById(int $id): ?Driver
    {
        $sql = "SELECT * FROM drivers WHERE id = :id LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            $data = $stmt->fetch();
            
            if ($data) {
                return Driver::fromArray($data);
            }
            
            return null;

        } catch (\PDOException $e) {
            error_log("Error finding driver by ID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find driver by GUID
     */
    public function findByGuid(string $guid): ?Driver
    {
        $sql = "SELECT * FROM drivers WHERE guid = :guid LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':guid' => $guid]);
            
            $data = $stmt->fetch();
            
            if ($data) {
                return Driver::fromArray($data);
            }
            
            return null;

        } catch (\PDOException $e) {
            error_log("Error finding driver by GUID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find driver by user ID
     */
    public function findByUserId(int $userId): ?Driver
    {
        $sql = "SELECT * FROM drivers WHERE user_id = :user_id LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':user_id' => $userId]);
            
            $data = $stmt->fetch();
            
            if ($data) {
                return Driver::fromArray($data);
            }
            
            return null;

        } catch (\PDOException $e) {
            error_log("Error finding driver by user ID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Get all drivers
     */
    public function findAll(): array
    {
        $sql = "SELECT d.*, u.guid as user_guid, u.full_name, u.email, u.phone
                FROM drivers d
                JOIN users u ON d.user_id = u.id
                ORDER BY d.created_at DESC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            $drivers = [];
            while ($data = $stmt->fetch()) {
                $drivers[] = Driver::fromArray($data);
            }

            return $drivers;

        } catch (\PDOException $e) {
            error_log("Error finding all drivers: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get available drivers (for assignment)
     */
    public function findAvailable(): array
    {
        $sql = "SELECT d.*, u.guid as user_guid, u.full_name, u.email, u.phone
                FROM drivers d
                JOIN users u ON d.user_id = u.id
                WHERE d.availability_status = 'available'
                ORDER BY d.total_deliveries DESC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            $drivers = [];
            while ($data = $stmt->fetch()) {
                $drivers[] = Driver::fromArray($data);
            }

            return $drivers;

        } catch (\PDOException $e) {
            error_log("Error finding available drivers: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Update driver information
     */
    public function update(Driver $driver): bool
    {
        $sql = "UPDATE drivers
                SET vehicle_type = :vehicle_type,
                    vehicle_plate = :vehicle_plate,
                    license_number = :license_number,
                    availability_status = :availability_status,
                    current_location_lat = :current_location_lat,
                    current_location_lng = :current_location_lng,
                    last_location_update = :last_location_update,
                    total_deliveries = :total_deliveries
                WHERE id = :id";

        try {
            $stmt = $this->db->prepare($sql);
            
            return $stmt->execute([
                ':vehicle_type' => $driver->getVehicleType(),
                ':vehicle_plate' => $driver->getVehiclePlate(),
                ':license_number' => $driver->getLicenseNumber(),
                ':availability_status' => $driver->getAvailabilityStatus(),
                ':current_location_lat' => $driver->getCurrentLocationLat(),
                ':current_location_lng' => $driver->getCurrentLocationLng(),
                ':last_location_update' => $driver->getLastLocationUpdate(),
                ':total_deliveries' => $driver->getTotalDeliveries(),
                ':id' => $driver->getId()
            ]);

        } catch (\PDOException $e) {
            error_log("Error updating driver: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update driver availability status
     */
    public function updateAvailability(int $userId, string $status): bool
    {
        $sql = "UPDATE drivers
                SET availability_status = :status
                WHERE user_id = :user_id";

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':status' => $status,
                ':user_id' => $userId
            ]);

        } catch (\PDOException $e) {
            error_log("Error updating driver availability: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update driver location
     */
    public function updateLocation(int $userId, float $lat, float $lng): bool
    {
        $sql = "UPDATE drivers
                SET current_location_lat = :lat,
                    current_location_lng = :lng,
                    last_location_update = NOW()
                WHERE user_id = :user_id";

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':lat' => $lat,
                ':lng' => $lng,
                ':user_id' => $userId
            ]);

        } catch (\PDOException $e) {
            error_log("Error updating driver location: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update driver vehicle information
     */
    public function updateVehicleInfo(int $userId, string $vehicleType, string $vehiclePlate, string $licenseNumber): bool
    {
        $sql = "UPDATE drivers
                SET vehicle_type = :vehicle_type,
                    vehicle_plate = :vehicle_plate,
                    license_number = :license_number
                WHERE user_id = :user_id";

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':vehicle_type' => $vehicleType,
                ':vehicle_plate' => $vehiclePlate,
                ':license_number' => $licenseNumber,
                ':user_id' => $userId
            ]);

        } catch (\PDOException $e) {
            error_log("Error updating driver vehicle info: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Increment total deliveries count
     */
    public function incrementDeliveries(int $driverId): bool
    {
        $sql = "UPDATE drivers 
                SET total_deliveries = total_deliveries + 1 
                WHERE id = :id";

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $driverId]);

        } catch (\PDOException $e) {
            error_log("Error incrementing deliveries: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete driver (soft delete by setting user status to inactive)
     */
    public function delete(int $driverId): bool
    {
        $sql = "UPDATE users u
                JOIN drivers d ON u.id = d.user_id
                SET u.status = 'inactive'
                WHERE d.id = :driver_id";
        
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':driver_id' => $driverId]);

        } catch (\PDOException $e) {
            error_log("Error deleting driver: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get driver count by status
     */
    public function countByStatus(string $status): int
    {
        $sql = "SELECT COUNT(*) as count FROM drivers WHERE availability_status = :status";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':status' => $status]);

            $result = $stmt->fetch();
            return $result['count'];

        } catch (\PDOException $e) {
            error_log("Error counting drivers by status: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Find drivers by availability status
     */
    public function findByAvailability(string $status): array
    {
        $sql = "SELECT d.*, u.guid as user_guid, u.full_name, u.email, u.phone
                FROM drivers d
                JOIN users u ON d.user_id = u.id
                WHERE d.availability_status = :status
                ORDER BY d.total_deliveries DESC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':status' => $status]);

            $drivers = [];
            while ($data = $stmt->fetch()) {
                $drivers[] = Driver::fromArray($data);
            }

            return $drivers;

        } catch (\PDOException $e) {
            error_log("Error finding drivers by availability: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Find driver by user GUID
     */
    public function findByUserGuid(string $userGuid): ?Driver
    {
        $sql = "SELECT d.*, u.guid as user_guid
                FROM drivers d
                JOIN users u ON d.user_id = u.id
                WHERE u.guid = :user_guid LIMIT 1";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':user_guid' => $userGuid]);

            $data = $stmt->fetch();

            if ($data) {
                return Driver::fromArray($data);
            }

            return null;

        } catch (\PDOException $e) {
            error_log("Error finding driver by user GUID: " . $e->getMessage());
            return null;
        }
    }
}
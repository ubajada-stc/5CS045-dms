<?php

namespace App\Repositories;

use App\Config\Database;
use App\Models\CustomerAddress;

class CustomerAddressRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Create a new customer address
     */
    public function create(
        int $userId,
        string $label,
        string $address,
        ?string $lat,
        ?string $lng,
        string $contactName,
        string $contactPhone,
        int $isDefault = 0
    ): ?int
    {
        $sql = "INSERT INTO customer_addresses (guid, user_id, label, address, lat, lng,
                contact_name, contact_phone, is_default)
                VALUES (:guid, :user_id, :label, :address, :lat, :lng,
                :contact_name, :contact_phone, :is_default)";

        try {
            // If this is set as default, unset other defaults first
            if ($isDefault) {
                $this->unsetAllDefaults($userId);
            }

            $stmt = $this->db->prepare($sql);

            $guid = generateGuid();

            $stmt->execute([
                ':guid' => $guid,
                ':user_id' => $userId,
                ':label' => $label,
                ':address' => $address,
                ':lat' => $lat,
                ':lng' => $lng,
                ':contact_name' => $contactName,
                ':contact_phone' => $contactPhone,
                ':is_default' => $isDefault
            ]);

            return (int)$this->db->lastInsertId();

        } catch (\PDOException $e) {
            error_log("Error creating customer address: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find address by ID
     */
    public function findById(int $id): ?CustomerAddress
    {
        $sql = "SELECT * FROM customer_addresses WHERE id = :id LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            $data = $stmt->fetch();
            
            if ($data) {
                return CustomerAddress::fromArray($data);
            }
            
            return null;

        } catch (\PDOException $e) {
            error_log("Error finding address by ID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find address by GUID
     */
    public function findByGuid(string $guid): ?CustomerAddress
    {
        $sql = "SELECT * FROM customer_addresses WHERE guid = :guid LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':guid' => $guid]);
            
            $data = $stmt->fetch();
            
            if ($data) {
                return CustomerAddress::fromArray($data);
            }
            
            return null;

        } catch (\PDOException $e) {
            error_log("Error finding address by GUID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find all addresses for a user
     */
    public function findByUserId(int $userId): array
    {
        $sql = "SELECT * FROM customer_addresses 
                WHERE user_id = :user_id 
                ORDER BY is_default DESC, created_at DESC";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':user_id' => $userId]);
            
            $addresses = [];
            while ($data = $stmt->fetch()) {
                $addresses[] = CustomerAddress::fromArray($data);
            }
            
            return $addresses;

        } catch (\PDOException $e) {
            error_log("Error finding addresses by user ID: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Find default address for a user
     */
    public function findDefaultByUserId(int $userId): ?CustomerAddress
    {
        $sql = "SELECT * FROM customer_addresses 
                WHERE user_id = :user_id AND is_default = 1 
                LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':user_id' => $userId]);
            
            $data = $stmt->fetch();
            
            if ($data) {
                return CustomerAddress::fromArray($data);
            }
            
            return null;

        } catch (\PDOException $e) {
            error_log("Error finding default address: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Update address
     */
    public function update(
        int $id,
        string $label,
        string $address,
        ?string $lat,
        ?string $lng,
        string $contactName,
        string $contactPhone,
        int $isDefault = 0
    ): bool
    {
        $sql = "UPDATE customer_addresses
                SET label = :label,
                    address = :address,
                    lat = :lat,
                    lng = :lng,
                    contact_name = :contact_name,
                    contact_phone = :contact_phone,
                    is_default = :is_default
                WHERE id = :id";

        try {
            // Get the address to find userId for unsetting defaults
            $existingAddress = $this->findById($id);
            if (!$existingAddress) {
                return false;
            }

            // If this is set as default, unset other defaults first
            if ($isDefault) {
                $this->unsetAllDefaults($existingAddress->getUserId());
            }

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':label' => $label,
                ':address' => $address,
                ':lat' => $lat,
                ':lng' => $lng,
                ':contact_name' => $contactName,
                ':contact_phone' => $contactPhone,
                ':is_default' => $isDefault,
                ':id' => $id
            ]);

        } catch (\PDOException $e) {
            error_log("Error updating address: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Set address as default
     */
    public function setAsDefault(int $addressId, int $userId): bool
    {
        try {
            // First, get the address to verify it exists and belongs to the user
            $address = $this->findById($addressId);
            if (!$address || $address->getUserId() !== $userId) {
                return false;
            }

            // Unset all defaults for this user
            $this->unsetAllDefaults($userId);

            // Set this address as default
            $sql = "UPDATE customer_addresses SET is_default = 1 WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $addressId]);

        } catch (\PDOException $e) {
            error_log("Error setting default address: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Unset all default addresses for a user
     */
    public function unsetAllDefaults(int $userId): bool
    {
        $sql = "UPDATE customer_addresses SET is_default = 0 WHERE user_id = :user_id";

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':user_id' => $userId]);

        } catch (\PDOException $e) {
            error_log("Error unsetting defaults: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete address
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM customer_addresses WHERE id = :id";
        
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $id]);

        } catch (\PDOException $e) {
            error_log("Error deleting address: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Count addresses for a user
     */
    public function countByUserId(int $userId): int
    {
        $sql = "SELECT COUNT(*) as count FROM customer_addresses WHERE user_id = :user_id";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':user_id' => $userId]);
            
            $result = $stmt->fetch();
            return $result['count'];

        } catch (\PDOException $e) {
            error_log("Error counting addresses: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Check if user has any addresses
     */
    public function userHasAddresses(int $userId): bool
    {
        return $this->countByUserId($userId) > 0;
    }
}
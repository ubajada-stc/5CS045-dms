<?php

namespace App\Repositories;

use App\Config\Database;
use App\Models\WarehouseSettings;

class WarehouseSettingsRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Create a new warehouse
     */
    public function create(
        string $name,
        string $address,
        float $lat,
        float $lng,
        string $contactName,
        string $contactPhone,
        int $isDefault = 0
    ): ?int
    {
        $sql = "INSERT INTO warehouse_settings (guid, name, address, lat, lng,
                contact_name, contact_phone, is_default, status)
                VALUES (:guid, :name, :address, :lat, :lng,
                :contact_name, :contact_phone, :is_default, 'active')";

        try {
            // If this is set as default, unset other defaults first
            if ($isDefault) {
                $this->unsetAllDefaults();
            }

            $stmt = $this->db->prepare($sql);

            $guid = generateGuid();

            $stmt->execute([
                ':guid' => $guid,
                ':name' => $name,
                ':address' => $address,
                ':lat' => $lat,
                ':lng' => $lng,
                ':contact_name' => $contactName,
                ':contact_phone' => $contactPhone,
                ':is_default' => $isDefault
            ]);

            return (int)$this->db->lastInsertId();

        } catch (\PDOException $e) {
            error_log("Error creating warehouse: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find warehouse by ID
     */
    public function findById(int $id): ?WarehouseSettings
    {
        $sql = "SELECT * FROM warehouse_settings WHERE id = :id AND status = 'active' LIMIT 1";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);

            $data = $stmt->fetch();

            if ($data) {
                return WarehouseSettings::fromArray($data);
            }

            return null;

        } catch (\PDOException $e) {
            error_log("Error finding warehouse by ID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find warehouse by GUID
     */
    public function findByGuid(string $guid): ?WarehouseSettings
    {
        $sql = "SELECT * FROM warehouse_settings WHERE guid = :guid AND status = 'active' LIMIT 1";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':guid' => $guid]);

            $data = $stmt->fetch();

            if ($data) {
                return WarehouseSettings::fromArray($data);
            }

            return null;

        } catch (\PDOException $e) {
            error_log("Error finding warehouse by GUID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find all active warehouses
     */
    public function findAll(): array
    {
        $sql = "SELECT * FROM warehouse_settings
                WHERE status = 'active'
                ORDER BY is_default DESC, name ASC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            $warehouses = [];
            while ($data = $stmt->fetch()) {
                $warehouses[] = WarehouseSettings::fromArray($data);
            }

            return $warehouses;

        } catch (\PDOException $e) {
            error_log("Error finding all warehouses: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Find the default warehouse
     */
    public function findDefault(): ?WarehouseSettings
    {
        $sql = "SELECT * FROM warehouse_settings
                WHERE is_default = 1 AND status = 'active'
                LIMIT 1";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            $data = $stmt->fetch();

            if ($data) {
                return WarehouseSettings::fromArray($data);
            }

            return null;

        } catch (\PDOException $e) {
            error_log("Error finding default warehouse: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Update warehouse
     */
    public function update(
        int $id,
        string $name,
        string $address,
        float $lat,
        float $lng,
        string $contactName,
        string $contactPhone,
        int $isDefault = 0
    ): bool
    {
        $sql = "UPDATE warehouse_settings
                SET name = :name,
                    address = :address,
                    lat = :lat,
                    lng = :lng,
                    contact_name = :contact_name,
                    contact_phone = :contact_phone,
                    is_default = :is_default
                WHERE id = :id";

        try {
            // If this is set as default, unset other defaults first
            if ($isDefault) {
                $this->unsetAllDefaults();
            }

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':name' => $name,
                ':address' => $address,
                ':lat' => $lat,
                ':lng' => $lng,
                ':contact_name' => $contactName,
                ':contact_phone' => $contactPhone,
                ':is_default' => $isDefault,
                ':id' => $id
            ]);

        } catch (\PDOException $e) {
            error_log("Error updating warehouse: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Set warehouse as default
     */
    public function setAsDefault(int $id): bool
    {
        try {
            // Verify warehouse exists and is active
            $warehouse = $this->findById($id);
            if (!$warehouse) {
                return false;
            }

            // Unset all defaults
            $this->unsetAllDefaults();

            // Set this warehouse as default
            $sql = "UPDATE warehouse_settings SET is_default = 1 WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $id]);

        } catch (\PDOException $e) {
            error_log("Error setting default warehouse: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Unset all default warehouses
     */
    private function unsetAllDefaults(): bool
    {
        $sql = "UPDATE warehouse_settings SET is_default = 0";

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute();

        } catch (\PDOException $e) {
            error_log("Error unsetting defaults: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Soft delete warehouse (set status to inactive)
     * Cannot delete if warehouse is default
     */
    public function delete(int $id): bool
    {
        try {
            // Check if warehouse is default
            $warehouse = $this->findById($id);
            if (!$warehouse) {
                return false;
            }

            if ($warehouse->isDefault()) {
                error_log("Cannot delete default warehouse. Set another as default first.");
                return false;
            }

            $sql = "UPDATE warehouse_settings SET status = 'inactive' WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $id]);

        } catch (\PDOException $e) {
            error_log("Error deleting warehouse: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Count active warehouses
     */
    public function count(): int
    {
        $sql = "SELECT COUNT(*) as count FROM warehouse_settings WHERE status = 'active'";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            $result = $stmt->fetch();
            return $result['count'];

        } catch (\PDOException $e) {
            error_log("Error counting warehouses: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Check if any warehouses exist
     */
    public function hasWarehouses(): bool
    {
        return $this->count() > 0;
    }

    /**
     * Check if a default warehouse is set
     */
    public function hasDefault(): bool
    {
        return $this->findDefault() !== null;
    }
}

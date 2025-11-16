<?php

namespace App\Repositories;

use App\Config\Database;
use App\Models\OrderStatusHistory;
use PDO;

class OrderStatusHistoryRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Create a new status history entry
     */
    public function create(OrderStatusHistory $history): ?OrderStatusHistory
    {
        $sql = "INSERT INTO order_status_history (guid, order_id, status, changed_by, 
                notes, location_lat, location_lng) 
                VALUES (:guid, :order_id, :status, :changed_by, 
                :notes, :location_lat, :location_lng)";

        try {
            $stmt = $this->db->prepare($sql);
            
            $guid = generateGuid();
            
            $stmt->execute([
                ':guid' => $guid,
                ':order_id' => $history->getOrderId(),
                ':status' => $history->getStatus(),
                ':changed_by' => $history->getChangedBy(),
                ':notes' => $history->getNotes(),
                ':location_lat' => $history->getLocationLat(),
                ':location_lng' => $history->getLocationLng()
            ]);

            $historyId = $this->db->lastInsertId();
            return $this->findById($historyId);

        } catch (\PDOException $e) {
            error_log("Error creating order status history: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find history entry by ID
     */
    public function findById(int $id): ?OrderStatusHistory
    {
        $sql = "SELECT * FROM order_status_history WHERE id = :id LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            $data = $stmt->fetch();
            
            if ($data) {
                return OrderStatusHistory::fromArray($data);
            }
            
            return null;

        } catch (\PDOException $e) {
            error_log("Error finding history by ID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find history entry by GUID
     */
    public function findByGuid(string $guid): ?OrderStatusHistory
    {
        $sql = "SELECT * FROM order_status_history WHERE guid = :guid LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':guid' => $guid]);
            
            $data = $stmt->fetch();
            
            if ($data) {
                return OrderStatusHistory::fromArray($data);
            }
            
            return null;

        } catch (\PDOException $e) {
            error_log("Error finding history by GUID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Get complete history for an order (chronological)
     */
    public function findByOrderId(int $orderId): array
    {
        $sql = "SELECT * FROM order_status_history 
                WHERE order_id = :order_id 
                ORDER BY created_at ASC";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':order_id' => $orderId]);
            
            $history = [];
            while ($data = $stmt->fetch()) {
                $history[] = OrderStatusHistory::fromArray($data);
            }
            
            return $history;

        } catch (\PDOException $e) {
            error_log("Error finding history by order: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get history for an order with user details (JOIN)
     */
    public function findByOrderIdWithDetails(int $orderId): array
    {
        $sql = "SELECT osh.*, u.full_name as changed_by_name, u.role as changed_by_role
                FROM order_status_history osh
                LEFT JOIN users u ON osh.changed_by = u.id
                WHERE osh.order_id = :order_id 
                ORDER BY osh.created_at ASC";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':order_id' => $orderId]);
            
            $history = [];
            while ($data = $stmt->fetch()) {
                $history[] = OrderStatusHistory::fromArray($data);
            }
            
            return $history;

        } catch (\PDOException $e) {
            error_log("Error finding history with details: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get latest status for an order
     */
    public function findLatestByOrderId(int $orderId): ?OrderStatusHistory
    {
        $sql = "SELECT * FROM order_status_history 
                WHERE order_id = :order_id 
                ORDER BY created_at DESC 
                LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':order_id' => $orderId]);
            
            $data = $stmt->fetch();
            
            if ($data) {
                return OrderStatusHistory::fromArray($data);
            }
            
            return null;

        } catch (\PDOException $e) {
            error_log("Error finding latest history: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Get history entries by status
     */
    public function findByStatus(string $status): array
    {
        $sql = "SELECT * FROM order_status_history 
                WHERE status = :status 
                ORDER BY created_at DESC";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':status' => $status]);
            
            $history = [];
            while ($data = $stmt->fetch()) {
                $history[] = OrderStatusHistory::fromArray($data);
            }
            
            return $history;

        } catch (\PDOException $e) {
            error_log("Error finding history by status: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get history entries by user who made the change
     */
    public function findByChangedBy(int $userId): array
    {
        $sql = "SELECT * FROM order_status_history 
                WHERE changed_by = :user_id 
                ORDER BY created_at DESC";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':user_id' => $userId]);
            
            $history = [];
            while ($data = $stmt->fetch()) {
                $history[] = OrderStatusHistory::fromArray($data);
            }
            
            return $history;

        } catch (\PDOException $e) {
            error_log("Error finding history by user: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get history entries with location data
     */
    public function findWithLocation(): array
    {
        $sql = "SELECT * FROM order_status_history 
                WHERE location_lat IS NOT NULL AND location_lng IS NOT NULL 
                ORDER BY created_at DESC";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            $history = [];
            while ($data = $stmt->fetch()) {
                $history[] = OrderStatusHistory::fromArray($data);
            }
            
            return $history;

        } catch (\PDOException $e) {
            error_log("Error finding history with location: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Count status changes for an order
     */
    public function countByOrderId(int $orderId): int
    {
        $sql = "SELECT COUNT(*) as count FROM order_status_history WHERE order_id = :order_id";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':order_id' => $orderId]);
            
            $result = $stmt->fetch();
            return $result['count'];

        } catch (\PDOException $e) {
            error_log("Error counting history: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Delete history entries for an order (cascades when order is deleted)
     */
    public function deleteByOrderId(int $orderId): bool
    {
        $sql = "DELETE FROM order_status_history WHERE order_id = :order_id";
        
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':order_id' => $orderId]);

        } catch (\PDOException $e) {
            error_log("Error deleting history: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Log a status change (convenience method)
     */
    public function logStatusChange(
        int $orderId, 
        string $status, 
        ?int $changedBy = null, 
        ?string $notes = null,
        ?float $locationLat = null,
        ?float $locationLng = null
    ): ?OrderStatusHistory {
        $history = OrderStatusHistory::create(
            $orderId,
            $status,
            $changedBy,
            $notes,
            $locationLat,
            $locationLng
        );
        
        return $this->create($history);
    }
}
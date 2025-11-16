<?php

namespace App\Repositories;

use App\Config\Database;
use App\Models\Order;
use PDO;

class OrderRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Create a new order
     */
    public function create(Order $order): ?Order
    {
        $sql = "INSERT INTO orders (guid, order_number, customer_id, driver_id, dispatcher_id,
                pickup_address, pickup_lat, pickup_lng, pickup_contact_name, pickup_contact_phone,
                delivery_address, delivery_lat, delivery_lng, delivery_contact_name, delivery_contact_phone,
                package_description, package_weight, package_size, special_instructions,
                scheduled_pickup_time, estimated_delivery_time, status, price) 
                VALUES (:guid, :order_number, :customer_id, :driver_id, :dispatcher_id,
                :pickup_address, :pickup_lat, :pickup_lng, :pickup_contact_name, :pickup_contact_phone,
                :delivery_address, :delivery_lat, :delivery_lng, :delivery_contact_name, :delivery_contact_phone,
                :package_description, :package_weight, :package_size, :special_instructions,
                :scheduled_pickup_time, :estimated_delivery_time, :status, :price)";

        try {
            $stmt = $this->db->prepare($sql);
            
            $guid = generateGuid();
            $orderNumber = generateOrderNumber();
            
            $stmt->execute([
                ':guid' => $guid,
                ':order_number' => $orderNumber,
                ':customer_id' => $order->getCustomerId(),
                ':driver_id' => $order->getDriverId(),
                ':dispatcher_id' => $order->getDispatcherId(),
                ':pickup_address' => $order->getPickupAddress(),
                ':pickup_lat' => $order->getPickupLat(),
                ':pickup_lng' => $order->getPickupLng(),
                ':pickup_contact_name' => $order->getPickupContactName(),
                ':pickup_contact_phone' => $order->getPickupContactPhone(),
                ':delivery_address' => $order->getDeliveryAddress(),
                ':delivery_lat' => $order->getDeliveryLat(),
                ':delivery_lng' => $order->getDeliveryLng(),
                ':delivery_contact_name' => $order->getDeliveryContactName(),
                ':delivery_contact_phone' => $order->getDeliveryContactPhone(),
                ':package_description' => $order->getPackageDescription(),
                ':package_weight' => $order->getPackageWeight(),
                ':package_size' => $order->getPackageSize(),
                ':special_instructions' => $order->getSpecialInstructions(),
                ':scheduled_pickup_time' => $order->getScheduledPickupTime(),
                ':estimated_delivery_time' => $order->getEstimatedDeliveryTime(),
                ':status' => $order->getStatus(),
                ':price' => $order->getPrice()
            ]);

            $orderId = $this->db->lastInsertId();
            return $this->findById($orderId);

        } catch (\PDOException $e) {
            error_log("Error creating order: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find order by ID
     */
    public function findById(int $id): ?Order
    {
        $sql = "SELECT * FROM orders WHERE id = :id LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            $data = $stmt->fetch();
            
            if ($data) {
                return Order::fromArray($data);
            }
            
            return null;

        } catch (\PDOException $e) {
            error_log("Error finding order by ID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find order by GUID
     */
    public function findByGuid(string $guid): ?Order
    {
        $sql = "SELECT * FROM orders WHERE guid = :guid LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':guid' => $guid]);
            
            $data = $stmt->fetch();
            
            if ($data) {
                return Order::fromArray($data);
            }
            
            return null;

        } catch (\PDOException $e) {
            error_log("Error finding order by GUID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find order by order number
     */
    public function findByOrderNumber(string $orderNumber): ?Order
    {
        $sql = "SELECT * FROM orders WHERE order_number = :order_number LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':order_number' => $orderNumber]);
            
            $data = $stmt->fetch();
            
            if ($data) {
                return Order::fromArray($data);
            }
            
            return null;

        } catch (\PDOException $e) {
            error_log("Error finding order by order number: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find all orders for a customer
     */
    public function findByCustomerId(int $customerId): array
    {
        $sql = "SELECT * FROM orders 
                WHERE customer_id = :customer_id 
                ORDER BY created_at DESC";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':customer_id' => $customerId]);
            
            $orders = [];
            while ($data = $stmt->fetch()) {
                $orders[] = Order::fromArray($data);
            }
            
            return $orders;

        } catch (\PDOException $e) {
            error_log("Error finding orders by customer: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Find all orders for a driver
     */
    public function findByDriverId(int $driverId): array
    {
        $sql = "SELECT * FROM orders 
                WHERE driver_id = :driver_id 
                ORDER BY created_at DESC";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':driver_id' => $driverId]);
            
            $orders = [];
            while ($data = $stmt->fetch()) {
                $orders[] = Order::fromArray($data);
            }
            
            return $orders;

        } catch (\PDOException $e) {
            error_log("Error finding orders by driver: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Find orders by status
     */
    public function findByStatus(string $status): array
    {
        $sql = "SELECT * FROM orders 
                WHERE status = :status 
                ORDER BY created_at DESC";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':status' => $status]);
            
            $orders = [];
            while ($data = $stmt->fetch()) {
                $orders[] = Order::fromArray($data);
            }
            
            return $orders;

        } catch (\PDOException $e) {
            error_log("Error finding orders by status: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Find pending orders (not yet assigned)
     */
    public function findPending(): array
    {
        return $this->findByStatus('pending');
    }

    /**
     * Find active orders (not delivered or cancelled)
     */
    public function findActive(): array
    {
        $sql = "SELECT * FROM orders 
                WHERE status NOT IN ('delivered', 'cancelled') 
                ORDER BY created_at DESC";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            $orders = [];
            while ($data = $stmt->fetch()) {
                $orders[] = Order::fromArray($data);
            }
            
            return $orders;

        } catch (\PDOException $e) {
            error_log("Error finding active orders: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Find all orders
     */
    public function findAll(): array
    {
        $sql = "SELECT * FROM orders ORDER BY created_at DESC";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            $orders = [];
            while ($data = $stmt->fetch()) {
                $orders[] = Order::fromArray($data);
            }
            
            return $orders;

        } catch (\PDOException $e) {
            error_log("Error finding all orders: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Update order
     */
    public function update(Order $order): bool
    {
        $sql = "UPDATE orders 
                SET driver_id = :driver_id,
                    dispatcher_id = :dispatcher_id,
                    pickup_address = :pickup_address,
                    pickup_lat = :pickup_lat,
                    pickup_lng = :pickup_lng,
                    pickup_contact_name = :pickup_contact_name,
                    pickup_contact_phone = :pickup_contact_phone,
                    delivery_address = :delivery_address,
                    delivery_lat = :delivery_lat,
                    delivery_lng = :delivery_lng,
                    delivery_contact_name = :delivery_contact_name,
                    delivery_contact_phone = :delivery_contact_phone,
                    package_description = :package_description,
                    package_weight = :package_weight,
                    package_size = :package_size,
                    special_instructions = :special_instructions,
                    scheduled_pickup_time = :scheduled_pickup_time,
                    estimated_delivery_time = :estimated_delivery_time,
                    status = :status,
                    price = :price
                WHERE id = :id";

        try {
            $stmt = $this->db->prepare($sql);
            
            return $stmt->execute([
                ':driver_id' => $order->getDriverId(),
                ':dispatcher_id' => $order->getDispatcherId(),
                ':pickup_address' => $order->getPickupAddress(),
                ':pickup_lat' => $order->getPickupLat(),
                ':pickup_lng' => $order->getPickupLng(),
                ':pickup_contact_name' => $order->getPickupContactName(),
                ':pickup_contact_phone' => $order->getPickupContactPhone(),
                ':delivery_address' => $order->getDeliveryAddress(),
                ':delivery_lat' => $order->getDeliveryLat(),
                ':delivery_lng' => $order->getDeliveryLng(),
                ':delivery_contact_name' => $order->getDeliveryContactName(),
                ':delivery_contact_phone' => $order->getDeliveryContactPhone(),
                ':package_description' => $order->getPackageDescription(),
                ':package_weight' => $order->getPackageWeight(),
                ':package_size' => $order->getPackageSize(),
                ':special_instructions' => $order->getSpecialInstructions(),
                ':scheduled_pickup_time' => $order->getScheduledPickupTime(),
                ':estimated_delivery_time' => $order->getEstimatedDeliveryTime(),
                ':status' => $order->getStatus(),
                ':price' => $order->getPrice(),
                ':id' => $order->getId()
            ]);

        } catch (\PDOException $e) {
            error_log("Error updating order: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Assign driver to order
     */
    public function assignDriver(int $orderId, int $driverId, int $dispatcherId): bool
    {
        $sql = "UPDATE orders 
                SET driver_id = :driver_id,
                    dispatcher_id = :dispatcher_id,
                    status = 'assigned'
                WHERE id = :id";

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':driver_id' => $driverId,
                ':dispatcher_id' => $dispatcherId,
                ':id' => $orderId
            ]);

        } catch (\PDOException $e) {
            error_log("Error assigning driver: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update order status
     */
    public function updateStatus(int $orderId, string $status): bool
    {
        $sql = "UPDATE orders SET status = :status WHERE id = :id";

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':status' => $status,
                ':id' => $orderId
            ]);

        } catch (\PDOException $e) {
            error_log("Error updating order status: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Cancel order
     */
    public function cancel(int $orderId): bool
    {
        return $this->updateStatus($orderId, 'cancelled');
    }

    /**
     * Delete order (soft delete by setting status to cancelled)
     */
    public function delete(int $orderId): bool
    {
        return $this->cancel($orderId);
    }

    /**
     * Count orders by status
     */
    public function countByStatus(string $status): int
    {
        $sql = "SELECT COUNT(*) as count FROM orders WHERE status = :status";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':status' => $status]);
            
            $result = $stmt->fetch();
            return $result['count'];

        } catch (\PDOException $e) {
            error_log("Error counting orders by status: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Count orders by customer
     */
    public function countByCustomerId(int $customerId): int
    {
        $sql = "SELECT COUNT(*) as count FROM orders WHERE customer_id = :customer_id";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':customer_id' => $customerId]);
            
            $result = $stmt->fetch();
            return $result['count'];

        } catch (\PDOException $e) {
            error_log("Error counting orders by customer: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Count active orders by driver
     */
    public function countActiveByDriverId(int $driverId): int
    {
        $sql = "SELECT COUNT(*) as count FROM orders 
                WHERE driver_id = :driver_id 
                AND status NOT IN ('delivered', 'cancelled')";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':driver_id' => $driverId]);
            
            $result = $stmt->fetch();
            return $result['count'];

        } catch (\PDOException $e) {
            error_log("Error counting active orders by driver: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get orders with full details (JOIN with users for names)
     */
    public function findAllWithDetails(): array
    {
        $sql = "SELECT o.*, 
                       c.full_name as customer_name, c.email as customer_email,
                       d.full_name as driver_name, d.email as driver_email,
                       disp.full_name as dispatcher_name
                FROM orders o
                LEFT JOIN users c ON o.customer_id = c.id
                LEFT JOIN users d ON o.driver_id = d.id
                LEFT JOIN users disp ON o.dispatcher_id = disp.id
                ORDER BY o.created_at DESC";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            $orders = [];
            while ($data = $stmt->fetch()) {
                $orders[] = Order::fromArray($data);
            }
            
            return $orders;

        } catch (\PDOException $e) {
            error_log("Error finding orders with details: " . $e->getMessage());
            return [];
        }
    }
}
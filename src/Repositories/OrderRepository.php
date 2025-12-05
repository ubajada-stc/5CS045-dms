<?php

namespace App\Repositories;

use App\Models\Order;
use App\Repositories\OrderStatusHistoryRepository;

class OrderRepository
{
    private $db;
    private $statusHistoryRepo;

    public function __construct($db)
    {
        $this->db = $db;
        $this->statusHistoryRepo = new OrderStatusHistoryRepository();
    }

    /**
     * Create a new order
     */
    public function create(
        string $guid,
        int $customerId,
        ?int $driverId,
        ?int $dispatcherId,
        string $pickupAddress,
        ?float $pickupLat,
        ?float $pickupLng,
        ?string $pickupContactName,
        ?string $pickupContactPhone,
        string $deliveryAddress,
        ?float $deliveryLat,
        ?float $deliveryLng,
        string $deliveryContactName,
        string $deliveryContactPhone,
        ?string $packageDescription,
        ?float $packageWeight,
        ?string $packageSize,
        ?string $specialInstructions,
        string $status,
        ?float $price,
        ?string $scheduledPickupTime,
        ?string $scheduledDeliveryTime = null
    ): ?int
    {
        $sql = "INSERT INTO orders (guid, order_number, customer_id, driver_id, dispatcher_id,
                pickup_address, pickup_lat, pickup_lng, pickup_contact_name, pickup_contact_phone,
                delivery_address, delivery_lat, delivery_lng, delivery_contact_name, delivery_contact_phone,
                package_description, package_weight, package_size, special_instructions,
                scheduled_pickup_time, scheduled_delivery_time, status, price)
                VALUES (:guid, :order_number, :customer_id, :driver_id, :dispatcher_id,
                :pickup_address, :pickup_lat, :pickup_lng, :pickup_contact_name, :pickup_contact_phone,
                :delivery_address, :delivery_lat, :delivery_lng, :delivery_contact_name, :delivery_contact_phone,
                :package_description, :package_weight, :package_size, :special_instructions,
                :scheduled_pickup_time, :scheduled_delivery_time, :status, :price)";

        try {
            $stmt = $this->db->prepare($sql);

            $orderNumber = generateOrderNumber();

            $stmt->execute([
                ':guid' => $guid,
                ':order_number' => $orderNumber,
                ':customer_id' => $customerId,
                ':driver_id' => $driverId,
                ':dispatcher_id' => $dispatcherId,
                ':pickup_address' => $pickupAddress,
                ':pickup_lat' => $pickupLat,
                ':pickup_lng' => $pickupLng,
                ':pickup_contact_name' => $pickupContactName,
                ':pickup_contact_phone' => $pickupContactPhone,
                ':delivery_address' => $deliveryAddress,
                ':delivery_lat' => $deliveryLat,
                ':delivery_lng' => $deliveryLng,
                ':delivery_contact_name' => $deliveryContactName,
                ':delivery_contact_phone' => $deliveryContactPhone,
                ':package_description' => $packageDescription,
                ':package_weight' => $packageWeight,
                ':package_size' => $packageSize,
                ':special_instructions' => $specialInstructions,
                ':scheduled_pickup_time' => $scheduledPickupTime,
                ':scheduled_delivery_time' => $scheduledDeliveryTime,
                ':status' => $status,
                ':price' => $price
            ]);

            $orderId = (int)$this->db->lastInsertId();

            // Log initial status 'pending'
            if ($orderId) {
                $this->statusHistoryRepo->logStatusChange(
                    $orderId,
                    $status,
                    $customerId,
                    "Order created"
                );
            }

            return $orderId;

        } catch (\PDOException $e) {
            error_log("Error creating order: " . $e->getMessage());
            error_log("SQL Error Code: " . $e->getCode());
            error_log("SQL Error Info: " . print_r($e->errorInfo ?? [], true));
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
     * Find order by GUID with full details (customer and driver names)
     */
    public function findByGuidWithDetails(string $guid): ?Order
    {
        $sql = "SELECT o.*,
                       c.full_name as customer_name, c.email as customer_email,
                       d.full_name as driver_name, d.email as driver_email,
                       disp.full_name as dispatcher_name
                FROM orders o
                LEFT JOIN users c ON o.customer_id = c.id
                LEFT JOIN users d ON o.driver_id = d.id
                LEFT JOIN users disp ON o.dispatcher_id = disp.id
                WHERE o.guid = :guid
                LIMIT 1";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':guid' => $guid]);

            $data = $stmt->fetch();

            if ($data) {
                $order = Order::fromArray($data);
                // Add customer, driver, and dispatcher names as properties for easy access in views
                $order->customerName = $data['customer_name'] ?? null;
                $order->driverName = $data['driver_name'] ?? null;
                $order->dispatcherName = $data['dispatcher_name'] ?? null;
                return $order;
            }

            return null;

        } catch (\PDOException $e) {
            error_log("Error finding order by GUID with details: " . $e->getMessage());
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
                    scheduled_delivery_time = :scheduled_delivery_time,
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
                ':scheduled_delivery_time' => $order->getScheduledDeliveryTime(),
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
            $result = $stmt->execute([
                ':driver_id' => $driverId,
                ':dispatcher_id' => $dispatcherId,
                ':id' => $orderId
            ]);

            // Log the status change to 'assigned'
            if ($result) {
                $this->statusHistoryRepo->logStatusChange(
                    $orderId,
                    'assigned',
                    $dispatcherId,
                    "Driver assigned to order"
                );
            }

            return $result;

        } catch (\PDOException $e) {
            error_log("Error assigning driver: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update order status
     */
    public function updateStatus(
        int $orderId,
        string $status,
        ?int $changedBy = null,
        ?string $notes = null,
        ?float $locationLat = null,
        ?float $locationLng = null
    ): bool {
        $sql = "UPDATE orders SET status = :status WHERE id = :id";

        try {
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                ':status' => $status,
                ':id' => $orderId
            ]);

            // Log the status change in history
            if ($result) {
                $this->statusHistoryRepo->logStatusChange(
                    $orderId,
                    $status,
                    $changedBy,
                    $notes,
                    $locationLat,
                    $locationLng
                );
            }

            return $result;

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
                $order = Order::fromArray($data);
                // Add customer, driver, and dispatcher names as properties for easy access in views
                $order->customerName = $data['customer_name'] ?? null;
                $order->driverName = $data['driver_name'] ?? null;
                $order->dispatcherName = $data['dispatcher_name'] ?? null;
                $orders[] = $order;
            }

            return $orders;

        } catch (\PDOException $e) {
            error_log("Error finding orders with details: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Find orders by status with full details (JOIN with users for names)
     */
    public function findByStatusWithDetails(string $status): array
    {
        $sql = "SELECT o.*,
                       c.full_name as customer_name, c.email as customer_email,
                       d.full_name as driver_name, d.email as driver_email,
                       disp.full_name as dispatcher_name
                FROM orders o
                LEFT JOIN users c ON o.customer_id = c.id
                LEFT JOIN users d ON o.driver_id = d.id
                LEFT JOIN users disp ON o.dispatcher_id = disp.id
                WHERE o.status = :status
                ORDER BY o.created_at DESC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':status' => $status]);

            $orders = [];
            while ($data = $stmt->fetch()) {
                $order = Order::fromArray($data);
                // Add customer name as a property for easy access in views
                $order->customerName = $data['customer_name'] ?? null;
                $order->driverName = $data['driver_name'] ?? null;
                $order->dispatcherName = $data['dispatcher_name'] ?? null;
                $orders[] = $order;
            }

            return $orders;

        } catch (\PDOException $e) {
            error_log("Error finding orders by status with details: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Find orders by multiple statuses with full details
     */
    public function findByStatusesWithDetails(array $statuses): array
    {
        if (empty($statuses)) {
            return [];
        }

        $placeholders = str_repeat('?,', count($statuses) - 1) . '?';
        $sql = "SELECT o.*,
                       c.full_name as customer_name, c.email as customer_email,
                       d.full_name as driver_name, d.email as driver_email,
                       disp.full_name as dispatcher_name
                FROM orders o
                LEFT JOIN users c ON o.customer_id = c.id
                LEFT JOIN users d ON o.driver_id = d.id
                LEFT JOIN users disp ON o.dispatcher_id = disp.id
                WHERE o.status IN ($placeholders)
                ORDER BY o.created_at DESC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($statuses);

            $orders = [];
            while ($data = $stmt->fetch()) {
                $order = Order::fromArray($data);
                // Add customer name as a property for easy access in views
                $order->customerName = $data['customer_name'] ?? null;
                $order->driverName = $data['driver_name'] ?? null;
                $order->dispatcherName = $data['dispatcher_name'] ?? null;
                $orders[] = $order;
            }

            return $orders;

        } catch (\PDOException $e) {
            error_log("Error finding orders by statuses with details: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Find orders by multiple statuses
     */
    public function findByStatuses(array $statuses): array
    {
        if (empty($statuses)) {
            return [];
        }

        $placeholders = str_repeat('?,', count($statuses) - 1) . '?';
        $sql = "SELECT * FROM orders
                WHERE status IN ($placeholders)
                ORDER BY created_at DESC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($statuses);

            $orders = [];
            while ($data = $stmt->fetch()) {
                $orders[] = Order::fromArray($data);
            }

            return $orders;

        } catch (\PDOException $e) {
            error_log("Error finding orders by statuses: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Find completed orders for today
     */
    public function findCompletedToday(): array
    {
        $sql = "SELECT * FROM orders
                WHERE status = 'delivered'
                AND DATE(updated_at) = CURDATE()
                ORDER BY updated_at DESC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            $orders = [];
            while ($data = $stmt->fetch()) {
                $orders[] = Order::fromArray($data);
            }

            return $orders;

        } catch (\PDOException $e) {
            error_log("Error finding completed orders for today: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Search pending orders with multiple filter criteria
     *
     * @param array $filters Associative array of filter criteria:
     *   - 'order_number' => string (exact match)
     *   - 'customer_name' => string (partial match)
     *   - 'delivery_address' => string (partial match)
     *   - 'pickup_address' => string (partial match)
     *   - 'scheduled_pickup_date' => string (YYYY-MM-DD format)
     *   - 'scheduled_delivery_date' => string (YYYY-MM-DD format)
     * @return array Array of Order objects with customer names
     */
    public function searchPendingOrders(array $filters): array
    {
        // Base query with JOINs (same pattern as findByStatusWithDetails)
        $sql = "SELECT o.*,
                       c.full_name as customer_name, c.email as customer_email,
                       d.full_name as driver_name, d.email as driver_email,
                       disp.full_name as dispatcher_name
                FROM orders o
                LEFT JOIN users c ON o.customer_id = c.id
                LEFT JOIN users d ON o.driver_id = d.id
                LEFT JOIN users disp ON o.dispatcher_id = disp.id
                WHERE o.status = 'pending'";

        $params = [];
        $conditions = [];

        // Build dynamic WHERE clauses
        // ORDER NUMBER: Partial match (case-insensitive)
        if (!empty($filters['order_number'])) {
            $conditions[] = "o.order_number LIKE :order_number";
            $params[':order_number'] = '%' . trim($filters['order_number']) . '%';
        }

        // CUSTOMER NAME: Partial match (case-insensitive)
        if (!empty($filters['customer_name'])) {
            $conditions[] = "c.full_name LIKE :customer_name";
            $params[':customer_name'] = '%' . trim($filters['customer_name']) . '%';
        }

        // DELIVERY ADDRESS: Partial match (case-insensitive)
        if (!empty($filters['delivery_address'])) {
            $conditions[] = "o.delivery_address LIKE :delivery_address";
            $params[':delivery_address'] = '%' . trim($filters['delivery_address']) . '%';
        }

        // PICKUP ADDRESS: Partial match (case-insensitive)
        if (!empty($filters['pickup_address'])) {
            $conditions[] = "o.pickup_address LIKE :pickup_address";
            $params[':pickup_address'] = '%' . trim($filters['pickup_address']) . '%';
        }

        // SCHEDULED PICKUP DATE: Date match (ignores time component)
        if (!empty($filters['scheduled_pickup_date'])) {
            $conditions[] = "DATE(o.scheduled_pickup_time) = :scheduled_pickup_date";
            $params[':scheduled_pickup_date'] = $filters['scheduled_pickup_date'];
        }

        // SCHEDULED DELIVERY DATE: Date match (ignores time component)
        if (!empty($filters['scheduled_delivery_date'])) {
            $conditions[] = "DATE(o.scheduled_delivery_time) = :scheduled_delivery_date";
            $params[':scheduled_delivery_date'] = $filters['scheduled_delivery_date'];
        }

        // Append conditions with AND logic
        if (!empty($conditions)) {
            $sql .= " AND " . implode(" AND ", $conditions);
        }

        $sql .= " ORDER BY o.created_at DESC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);

            $orders = [];
            while ($data = $stmt->fetch()) {
                $order = Order::fromArray($data);
                $order->customerName = $data['customer_name'] ?? null;
                $order->driverName = $data['driver_name'] ?? null;
                $order->dispatcherName = $data['dispatcher_name'] ?? null;
                $orders[] = $order;
            }

            return $orders;

        } catch (\PDOException $e) {
            error_log("Error searching pending orders: " . $e->getMessage());
            return [];
        }
    }

}
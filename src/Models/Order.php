<?php

namespace App\Models;

class Order
{
    private $id;
    private $guid;
    private $orderNumber;
    private $customerId;
    private $driverId;
    private $dispatcherId;

    // Pickup details
    private $pickupAddress;
    private $pickupLat;
    private $pickupLng;
    private $pickupContactName;
    private $pickupContactPhone;

    // Delivery details
    private $deliveryAddress;
    private $deliveryLat;
    private $deliveryLng;
    private $deliveryContactName;
    private $deliveryContactPhone;

    // Package details
    private $packageDescription;
    private $packageWeight;
    private $packageSize;
    private $specialInstructions;

    // Scheduling
    private $scheduledPickupTime;
    private $scheduledDeliveryTime;
    private $estimatedDeliveryTime;

    // Status
    private $status;

    // Pricing
    private $price;

    // Timestamps
    private $createdAt;
    private $updatedAt;

    // Related entity names (populated when using JOIN queries)
    public $customerName;
    public $driverName;
    public $dispatcherName;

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

    public function getOrderNumber(): ?string
    {
        return $this->orderNumber;
    }

    public function getCustomerId(): ?int
    {
        return $this->customerId;
    }

    public function getDriverId(): ?int
    {
        return $this->driverId;
    }

    public function getDispatcherId(): ?int
    {
        return $this->dispatcherId;
    }

    public function getPickupAddress(): ?string
    {
        return $this->pickupAddress;
    }

    public function getPickupLat(): ?float
    {
        return $this->pickupLat;
    }

    public function getPickupLng(): ?float
    {
        return $this->pickupLng;
    }

    public function getPickupContactName(): ?string
    {
        return $this->pickupContactName;
    }

    public function getPickupContactPhone(): ?string
    {
        return $this->pickupContactPhone;
    }

    public function getDeliveryAddress(): ?string
    {
        return $this->deliveryAddress;
    }

    public function getDeliveryLat(): ?float
    {
        return $this->deliveryLat;
    }

    public function getDeliveryLng(): ?float
    {
        return $this->deliveryLng;
    }

    public function getDeliveryContactName(): ?string
    {
        return $this->deliveryContactName;
    }

    public function getDeliveryContactPhone(): ?string
    {
        return $this->deliveryContactPhone;
    }

    public function getPackageDescription(): ?string
    {
        return $this->packageDescription;
    }

    public function getPackageWeight(): ?float
    {
        return $this->packageWeight;
    }

    public function getPackageSize(): ?string
    {
        return $this->packageSize;
    }

    public function getSpecialInstructions(): ?string
    {
        return $this->specialInstructions;
    }

    public function getScheduledPickupTime(): ?string
    {
        return $this->scheduledPickupTime;
    }

    public function getScheduledDeliveryTime(): ?string
    {
        return $this->scheduledDeliveryTime;
    }

    public function getEstimatedDeliveryTime(): ?string
    {
        return $this->estimatedDeliveryTime;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getPrice(): ?float
    {
        return $this->price;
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

    public function setOrderNumber(string $orderNumber): void
    {
        $this->orderNumber = $orderNumber;
    }

    public function setCustomerId(int $customerId): void
    {
        $this->customerId = $customerId;
    }

    public function setDriverId(?int $driverId): void
    {
        $this->driverId = $driverId;
    }

    public function setDispatcherId(?int $dispatcherId): void
    {
        $this->dispatcherId = $dispatcherId;
    }

    public function setPickupAddress(string $pickupAddress): void
    {
        $this->pickupAddress = $pickupAddress;
    }

    public function setPickupLat(float $pickupLat): void
    {
        $this->pickupLat = $pickupLat;
    }

    public function setPickupLng(float $pickupLng): void
    {
        $this->pickupLng = $pickupLng;
    }

    public function setPickupContactName(?string $pickupContactName): void
    {
        $this->pickupContactName = $pickupContactName;
    }

    public function setPickupContactPhone(?string $pickupContactPhone): void
    {
        $this->pickupContactPhone = $pickupContactPhone;
    }

    public function setDeliveryAddress(string $deliveryAddress): void
    {
        $this->deliveryAddress = $deliveryAddress;
    }

    public function setDeliveryLat(float $deliveryLat): void
    {
        $this->deliveryLat = $deliveryLat;
    }

    public function setDeliveryLng(float $deliveryLng): void
    {
        $this->deliveryLng = $deliveryLng;
    }

    public function setDeliveryContactName(string $deliveryContactName): void
    {
        $this->deliveryContactName = $deliveryContactName;
    }

    public function setDeliveryContactPhone(string $deliveryContactPhone): void
    {
        $this->deliveryContactPhone = $deliveryContactPhone;
    }

    public function setPackageDescription(?string $packageDescription): void
    {
        $this->packageDescription = $packageDescription;
    }

    public function setPackageWeight(?float $packageWeight): void
    {
        $this->packageWeight = $packageWeight;
    }

    public function setPackageSize(?string $packageSize): void
    {
        $this->packageSize = $packageSize;
    }

    public function setSpecialInstructions(?string $specialInstructions): void
    {
        $this->specialInstructions = $specialInstructions;
    }

    public function setScheduledPickupTime(?string $scheduledPickupTime): void
    {
        $this->scheduledPickupTime = $scheduledPickupTime;
    }

    public function setScheduledDeliveryTime(?string $scheduledDeliveryTime): void
    {
        $this->scheduledDeliveryTime = $scheduledDeliveryTime;
    }

    public function setEstimatedDeliveryTime(?string $estimatedDeliveryTime): void
    {
        $this->estimatedDeliveryTime = $estimatedDeliveryTime;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function setPrice(float $price): void
    {
        $this->price = $price;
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
     * Create a new Order instance
     */
    public static function create(
        int $customerId,
        string $pickupAddress,
        float $pickupLat,
        float $pickupLng,
        string $deliveryAddress,
        float $deliveryLat,
        float $deliveryLng,
        string $deliveryContactName,
        string $deliveryContactPhone
    ): self {
        $order = new self();
        $order->setCustomerId($customerId);
        $order->setPickupAddress($pickupAddress);
        $order->setPickupLat($pickupLat);
        $order->setPickupLng($pickupLng);
        $order->setDeliveryAddress($deliveryAddress);
        $order->setDeliveryLat($deliveryLat);
        $order->setDeliveryLng($deliveryLng);
        $order->setDeliveryContactName($deliveryContactName);
        $order->setDeliveryContactPhone($deliveryContactPhone);
        $order->setStatus('pending');
        $order->setPrice(0.00);
        return $order;
    }

    /**
     * Create an Order instance from database row
     */
    public static function fromArray(array $data): self
    {
        $order = new self();
        
        if (isset($data['id'])) {
            $order->setId($data['id']);
        }
        
        if (isset($data['guid'])) {
            $order->setGuid($data['guid']);
        }
        
        if (isset($data['order_number'])) {
            $order->setOrderNumber($data['order_number']);
        }
        
        if (isset($data['customer_id'])) {
            $order->setCustomerId($data['customer_id']);
        }
        
        if (isset($data['driver_id'])) {
            $order->setDriverId($data['driver_id']);
        }
        
        if (isset($data['dispatcher_id'])) {
            $order->setDispatcherId($data['dispatcher_id']);
        }
        
        if (isset($data['pickup_address'])) {
            $order->setPickupAddress($data['pickup_address']);
        }
        
        if (isset($data['pickup_lat'])) {
            $order->setPickupLat($data['pickup_lat']);
        }
        
        if (isset($data['pickup_lng'])) {
            $order->setPickupLng($data['pickup_lng']);
        }
        
        if (isset($data['pickup_contact_name'])) {
            $order->setPickupContactName($data['pickup_contact_name']);
        }
        
        if (isset($data['pickup_contact_phone'])) {
            $order->setPickupContactPhone($data['pickup_contact_phone']);
        }
        
        if (isset($data['delivery_address'])) {
            $order->setDeliveryAddress($data['delivery_address']);
        }
        
        if (isset($data['delivery_lat'])) {
            $order->setDeliveryLat($data['delivery_lat']);
        }
        
        if (isset($data['delivery_lng'])) {
            $order->setDeliveryLng($data['delivery_lng']);
        }
        
        if (isset($data['delivery_contact_name'])) {
            $order->setDeliveryContactName($data['delivery_contact_name']);
        }
        
        if (isset($data['delivery_contact_phone'])) {
            $order->setDeliveryContactPhone($data['delivery_contact_phone']);
        }
        
        if (isset($data['package_description'])) {
            $order->setPackageDescription($data['package_description']);
        }
        
        if (isset($data['package_weight'])) {
            $order->setPackageWeight($data['package_weight']);
        }
        
        if (isset($data['package_size'])) {
            $order->setPackageSize($data['package_size']);
        }
        
        if (isset($data['special_instructions'])) {
            $order->setSpecialInstructions($data['special_instructions']);
        }
        
        if (isset($data['scheduled_pickup_time'])) {
            $order->setScheduledPickupTime($data['scheduled_pickup_time']);
        }

        if (isset($data['scheduled_delivery_time'])) {
            $order->setScheduledDeliveryTime($data['scheduled_delivery_time']);
        }

        if (isset($data['estimated_delivery_time'])) {
            $order->setEstimatedDeliveryTime($data['estimated_delivery_time']);
        }
        
        if (isset($data['status'])) {
            $order->setStatus($data['status']);
        }
        
        if (isset($data['price'])) {
            $order->setPrice($data['price']);
        }
        
        if (isset($data['created_at'])) {
            $order->setCreatedAt($data['created_at']);
        }
        
        if (isset($data['updated_at'])) {
            $order->setUpdatedAt($data['updated_at']);
        }
        
        return $order;
    }

    // Helper methods

    /**
     * Check if order is pending (not yet assigned)
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if order is assigned to a driver
     */
    public function isAssigned(): bool
    {
        return $this->status === 'assigned';
    }

    /**
     * Check if order is picked up
     */
    public function isPickedUp(): bool
    {
        return $this->status === 'picked_up';
    }

    /**
     * Check if order is in transit
     */
    public function isInTransit(): bool
    {
        return $this->status === 'in_transit';
    }

    /**
     * Check if order is delivered
     */
    public function isDelivered(): bool
    {
        return $this->status === 'delivered';
    }

    /**
     * Check if order is cancelled
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Check if order has a driver assigned
     */
    public function hasDriver(): bool
    {
        return $this->driverId !== null;
    }

    /**
     * Check if order is active (not delivered or cancelled)
     */
    public function isActive(): bool
    {
        return !in_array($this->status, ['delivered', 'cancelled']);
    }

    /**
     * Get pickup location as array
     */
    public function getPickupLocation(): array
    {
        return [
            'lat' => $this->pickupLat,
            'lng' => $this->pickupLng
        ];
    }

    /**
     * Get delivery location as array
     */
    public function getDeliveryLocation(): array
    {
        return [
            'lat' => $this->deliveryLat,
            'lng' => $this->deliveryLng
        ];
    }

    /**
     * Get status display name with color
     */
    public function getStatusBadge(): array
    {
        $badges = [
            'pending' => ['label' => 'Pending', 'color' => 'warning'],
            'assigned' => ['label' => 'Assigned', 'color' => 'info'],
            'picked_up' => ['label' => 'Picked Up', 'color' => 'primary'],
            'in_transit' => ['label' => 'In Transit', 'color' => 'primary'],
            'delivered' => ['label' => 'Delivered', 'color' => 'success'],
            'cancelled' => ['label' => 'Cancelled', 'color' => 'danger']
        ];
        
        return $badges[$this->status] ?? ['label' => 'Unknown', 'color' => 'secondary'];
    }
}
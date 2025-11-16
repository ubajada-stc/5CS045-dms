<?php

namespace App\Controllers;

use App\Models\Order;
use App\Repositories\OrderRepository;
use App\Repositories\CustomerAddressRepository;
use App\Repositories\OrderStatusHistoryRepository;
use App\Repositories\NotificationRepository;
use App\Repositories\UserRepository;

class CustomerController
{
    private $orderRepository;
    private $addressRepository;
    private $historyRepository;
    private $notificationRepository;
    private $userRepository;

    public function __construct()
    {
        $this->orderRepository = new OrderRepository();
        $this->addressRepository = new CustomerAddressRepository();
        $this->historyRepository = new OrderStatusHistoryRepository();
        $this->notificationRepository = new NotificationRepository();
        $this->userRepository = new UserRepository();
    }

    /**
     * Show customer's orders
     */
    public function orders(): void
    {
        // Check if user is logged in
        if (!isLoggedIn()) {
            redirect('/login');
        }

        // Check if user is customer
        if (!hasRole('customer')) {
            setFlashMessage('error', 'Access denied. Customers only.');
            redirect('/dashboard');
        }

        $customerId = getCurrentUserId();
        
        // Get all orders for this customer
        $orders = $this->orderRepository->findByCustomerId($customerId);
        
        // Get order counts by status
        $activeCount = 0;
        $pendingCount = 0;
        $completedCount = 0;
        
        foreach ($orders as $order) {
            if ($order->isDelivered()) {
                $completedCount++;
            } elseif ($order->isPending()) {
                $pendingCount++;
            } elseif ($order->isActive()) {
                $activeCount++;
            }
        }

        $this->renderOrdersPage($orders, $activeCount, $pendingCount, $completedCount);
    }

    /**
     * Show create order form
     */
    public function createOrder(): void
    {
        // Check if user is logged in
        if (!isLoggedIn()) {
            redirect('/login');
        }

        // Check if user is customer
        if (!hasRole('customer')) {
            setFlashMessage('error', 'Access denied. Customers only.');
            redirect('/dashboard');
        }

        $customerId = getCurrentUserId();
        
        // Get saved addresses
        $addresses = $this->addressRepository->findByUserId($customerId);
        
        $this->renderCreateOrderPage($addresses);
    }

    /**
     * Handle order creation form submission
     */
    public function storeOrder(): void
    {
        // Check if user is logged in
        if (!isLoggedIn()) {
            redirect('/login');
        }

        // Check if user is customer
        if (!hasRole('customer')) {
            setFlashMessage('error', 'Access denied. Customers only.');
            redirect('/dashboard');
        }

        $customerId = getCurrentUserId();

        // Get form data
        $pickupAddress = sanitize($_POST['pickup_address'] ?? '');
        $pickupLat = (float)($_POST['pickup_lat'] ?? 0);
        $pickupLng = (float)($_POST['pickup_lng'] ?? 0);
        $pickupContactName = sanitize($_POST['pickup_contact_name'] ?? '');
        $pickupContactPhone = sanitize($_POST['pickup_contact_phone'] ?? '');

        $deliveryAddress = sanitize($_POST['delivery_address'] ?? '');
        $deliveryLat = (float)($_POST['delivery_lat'] ?? 0);
        $deliveryLng = (float)($_POST['delivery_lng'] ?? 0);
        $deliveryContactName = sanitize($_POST['delivery_contact_name'] ?? '');
        $deliveryContactPhone = sanitize($_POST['delivery_contact_phone'] ?? '');

        $packageDescription = sanitize($_POST['package_description'] ?? '');
        $packageWeight = !empty($_POST['package_weight']) ? (float)$_POST['package_weight'] : null;
        $packageSize = sanitize($_POST['package_size'] ?? '');
        $specialInstructions = sanitize($_POST['special_instructions'] ?? '');
        $scheduledPickupTime = !empty($_POST['scheduled_pickup_time']) ? $_POST['scheduled_pickup_time'] : null;

        // Validate inputs
        $errors = [];

        if (empty($pickupAddress)) {
            $errors[] = 'Pickup address is required';
        }

        if ($pickupLat == 0 || $pickupLng == 0) {
            $errors[] = 'Invalid pickup location';
        }

        if (empty($deliveryAddress)) {
            $errors[] = 'Delivery address is required';
        }

        if ($deliveryLat == 0 || $deliveryLng == 0) {
            $errors[] = 'Invalid delivery location';
        }

        if (empty($deliveryContactName)) {
            $errors[] = 'Delivery contact name is required';
        }

        if (empty($deliveryContactPhone)) {
            $errors[] = 'Delivery contact phone is required';
        }

        if (!empty($packageSize) && !in_array($packageSize, ['small', 'medium', 'large', 'extra_large'])) {
            $errors[] = 'Invalid package size';
        }

        // If validation fails, redirect back with errors
        if (!empty($errors)) {
            setFlashMessage('error', implode('<br>', $errors));
            redirect('/customer/orders/create');
        }

        // Create order object
        $order = Order::create(
            $customerId,
            $pickupAddress,
            $pickupLat,
            $pickupLng,
            $deliveryAddress,
            $deliveryLat,
            $deliveryLng,
            $deliveryContactName,
            $deliveryContactPhone
        );

        // Set optional fields
        if (!empty($pickupContactName)) {
            $order->setPickupContactName($pickupContactName);
        }
        if (!empty($pickupContactPhone)) {
            $order->setPickupContactPhone($pickupContactPhone);
        }
        if (!empty($packageDescription)) {
            $order->setPackageDescription($packageDescription);
        }
        if ($packageWeight !== null) {
            $order->setPackageWeight($packageWeight);
        }
        if (!empty($packageSize)) {
            $order->setPackageSize($packageSize);
        }
        if (!empty($specialInstructions)) {
            $order->setSpecialInstructions($specialInstructions);
        }
        if (!empty($scheduledPickupTime)) {
            $order->setScheduledPickupTime($scheduledPickupTime);
        }

        // Save order to database
        $createdOrder = $this->orderRepository->create($order);

        if ($createdOrder) {
            // Log initial status in history
            $this->historyRepository->logStatusChange(
                $createdOrder->getId(),
                'pending',
                $customerId,
                'Order created by customer'
            );

            // Notify all dispatchers
            $dispatchers = $this->userRepository->findAll('dispatcher');
            $dispatcherIds = array_map(fn($d) => $d->getId(), $dispatchers);
            
            if (!empty($dispatcherIds)) {
                $this->notificationRepository->notifyMultiple(
                    $dispatcherIds,
                    'order_created',
                    'New Order Created',
                    'New order ' . $createdOrder->getOrderNumber() . ' needs assignment',
                    $createdOrder->getId()
                );
            }

            setFlashMessage('success', 'Order created successfully! Order number: ' . $createdOrder->getOrderNumber());
            redirect('/customer/orders');
        } else {
            setFlashMessage('error', 'Failed to create order. Please try again.');
            redirect('/customer/orders/create');
        }
    }

    /**
     * Render orders list page
     */
    private function renderOrdersPage(array $orders, int $activeCount, int $pendingCount, int $completedCount): void
    {
        $userName = $_SESSION['user_name'];
        $flash = getFlashMessage();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>My Orders - DMS</title>
            <style>
                body { font-family: Arial, sans-serif; max-width: 1200px; margin: 0 auto; padding: 20px; }
                .header { background: #007bff; color: white; padding: 20px; margin: -20px -20px 20px -20px; }
                .header h1 { margin: 0; }
                .header p { margin: 5px 0 0 0; }
                .nav { background: #f8f9fa; padding: 15px; margin-bottom: 20px; border-radius: 4px; }
                .nav a { margin-right: 15px; color: #007bff; text-decoration: none; }
                .nav a:hover { text-decoration: underline; }
                .flash { padding: 10px; margin-bottom: 20px; border-radius: 4px; }
                .flash.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
                .flash.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
                .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 20px; }
                .stat-card { background: #f8f9fa; padding: 15px; border-radius: 4px; text-align: center; }
                .stat-card h3 { margin: 0; font-size: 32px; color: #007bff; }
                .stat-card p { margin: 5px 0 0 0; color: #666; }
                .btn { display: inline-block; padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 4px; }
                .btn:hover { background: #218838; }
                .orders-table { width: 100%; border-collapse: collapse; background: white; }
                .orders-table th { background: #f8f9fa; padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; }
                .orders-table td { padding: 12px; border-bottom: 1px solid #dee2e6; }
                .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
                .badge-warning { background: #ffc107; color: #000; }
                .badge-info { background: #17a2b8; color: white; }
                .badge-primary { background: #007bff; color: white; }
                .badge-success { background: #28a745; color: white; }
                .badge-danger { background: #dc3545; color: white; }
                .empty { text-align: center; padding: 40px; color: #666; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>My Orders</h1>
                <p>Welcome, <?= htmlspecialchars($userName) ?>!</p>
            </div>

            <?php if ($flash): ?>
                <div class="flash <?= $flash['type'] ?>">
                    <?= $flash['message'] ?>
                </div>
            <?php endif; ?>

            <div class="nav">
                <a href="/dashboard">Dashboard</a>
                <a href="/customer/orders">My Orders</a>
                <a href="/customer/orders/create">Create Order</a>
                <a href="/customer/addresses">My Addresses</a>
                <a href="/logout">Logout</a>
            </div>

            <div class="stats">
                <div class="stat-card">
                    <h3><?= $activeCount ?></h3>
                    <p>Active Orders</p>
                </div>
                <div class="stat-card">
                    <h3><?= $pendingCount ?></h3>
                    <p>Pending Orders</p>
                </div>
                <div class="stat-card">
                    <h3><?= $completedCount ?></h3>
                    <p>Completed Orders</p>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <a href="/customer/orders/create" class="btn">Create New Order</a>
            </div>

            <?php if (empty($orders)): ?>
                <div class="empty">
                    <h2>No orders yet</h2>
                    <p>Create your first delivery order to get started!</p>
                    <a href="/customer/orders/create" class="btn">Create Order</a>
                </div>
            <?php else: ?>
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order Number</th>
                            <th>Pickup</th>
                            <th>Delivery</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <?php $badge = $order->getStatusBadge(); ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($order->getOrderNumber()) ?></strong></td>
                                <td><?= htmlspecialchars(substr($order->getPickupAddress(), 0, 40)) ?>...</td>
                                <td><?= htmlspecialchars(substr($order->getDeliveryAddress(), 0, 40)) ?>...</td>
                                <td><span class="badge badge-<?= $badge['color'] ?>"><?= $badge['label'] ?></span></td>
                                <td><?= formatDate($order->getCreatedAt(), 'M d, Y g:i A') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </body>
        </html>
        <?php
    }

    /**
     * Render create order form page
     */
    private function renderCreateOrderPage(array $addresses): void
    {
        $userName = $_SESSION['user_name'];
        $flash = getFlashMessage();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Create Order - DMS</title>
            <style>
                body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
                .header { background: #007bff; color: white; padding: 20px; margin: -20px -20px 20px -20px; }
                .header h1 { margin: 0; }
                .header p { margin: 5px 0 0 0; }
                .nav { background: #f8f9fa; padding: 15px; margin-bottom: 20px; border-radius: 4px; }
                .nav a { margin-right: 15px; color: #007bff; text-decoration: none; }
                .nav a:hover { text-decoration: underline; }
                .flash { padding: 10px; margin-bottom: 20px; border-radius: 4px; }
                .flash.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
                .flash.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
                .card { background: white; border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; border-radius: 4px; }
                .card h2 { margin-top: 0; color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
                .form-group { margin-bottom: 15px; }
                label { display: block; margin-bottom: 5px; font-weight: bold; color: #333; }
                input, select, textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; font-family: Arial, sans-serif; }
                textarea { min-height: 80px; }
                button { width: 100%; padding: 12px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; }
                button:hover { background: #218838; }
                .helper-text { font-size: 12px; color: #666; margin-top: 4px; }
                .address-select { margin-bottom: 10px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>Create New Order</h1>
                <p>Welcome, <?= htmlspecialchars($userName) ?>!</p>
            </div>

            <?php if ($flash): ?>
                <div class="flash <?= $flash['type'] ?>">
                    <?= $flash['message'] ?>
                </div>
            <?php endif; ?>

            <div class="nav">
                <a href="/dashboard">Dashboard</a>
                <a href="/customer/orders">My Orders</a>
                <a href="/customer/orders/create">Create Order</a>
                <a href="/customer/addresses">My Addresses</a>
                <a href="/logout">Logout</a>
            </div>

            <form method="POST" action="/customer/orders/create">
                
                <div class="card">
                    <h2>📍 Pickup Information</h2>
                    
                    <?php if (!empty($addresses)): ?>
                    <div class="form-group">
                        <label>Use Saved Address (Optional):</label>
                        <select class="address-select" onchange="fillPickupAddress(this)">
                            <option value="">-- Select Address --</option>
                            <?php foreach ($addresses as $addr): ?>
                                <option 
                                    value='<?= json_encode([
                                        'address' => $addr->getAddress(),
                                        'lat' => $addr->getLat(),
                                        'lng' => $addr->getLng(),
                                        'name' => $addr->getContactName(),
                                        'phone' => $addr->getContactPhone()
                                    ]) ?>'>
                                    <?= htmlspecialchars($addr->getDisplayName()) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>Pickup Address: *</label>
                        <input type="text" name="pickup_address" id="pickup_address" required>
                        <div class="helper-text">Full street address for pickup</div>
                    </div>

                    <div class="form-group">
                        <label>Pickup Latitude: *</label>
                        <input type="number" step="0.000001" name="pickup_lat" id="pickup_lat" value="40.7128" required>
                        <div class="helper-text">GPS latitude coordinate</div>
                    </div>

                    <div class="form-group">
                        <label>Pickup Longitude: *</label>
                        <input type="number" step="0.000001" name="pickup_lng" id="pickup_lng" value="-74.0060" required>
                        <div class="helper-text">GPS longitude coordinate</div>
                    </div>

                    <div class="form-group">
                        <label>Pickup Contact Name:</label>
                        <input type="text" name="pickup_contact_name" id="pickup_contact_name">
                    </div>

                    <div class="form-group">
                        <label>Pickup Contact Phone:</label>
                        <input type="tel" name="pickup_contact_phone" id="pickup_contact_phone">
                    </div>
                </div>

                <div class="card">
                    <h2>🎯 Delivery Information</h2>
                    
                    <div class="form-group">
                        <label>Delivery Address: *</label>
                        <input type="text" name="delivery_address" required>
                        <div class="helper-text">Full street address for delivery</div>
                    </div>

                    <div class="form-group">
                        <label>Delivery Latitude: *</label>
                        <input type="number" step="0.000001" name="delivery_lat" value="40.7580" required>
                        <div class="helper-text">GPS latitude coordinate</div>
                    </div>

                    <div class="form-group">
                        <label>Delivery Longitude: *</label>
                        <input type="number" step="0.000001" name="delivery_lng" value="-73.9855" required>
                        <div class="helper-text">GPS longitude coordinate</div>
                    </div>

                    <div class="form-group">
                        <label>Delivery Contact Name: *</label>
                        <input type="text" name="delivery_contact_name" required>
                    </div>

                    <div class="form-group">
                        <label>Delivery Contact Phone: *</label>
                        <input type="tel" name="delivery_contact_phone" required>
                    </div>
                </div>

                <div class="card">
                    <h2>📦 Package Details</h2>
                    
                    <div class="form-group">
                        <label>Package Description:</label>
                        <textarea name="package_description"></textarea>
                        <div class="helper-text">What's being delivered?</div>
                    </div>

                    <div class="form-group">
                        <label>Package Weight (kg):</label>
                        <input type="number" step="0.1" name="package_weight">
                    </div>

                    <div class="form-group">
                        <label>Package Size:</label>
                        <select name="package_size">
                            <option value="">-- Select Size --</option>
                            <option value="small">Small (fits in hand)</option>
                            <option value="medium">Medium (shoebox size)</option>
                            <option value="large">Large (requires two hands)</option>
                            <option value="extra_large">Extra Large (bulky item)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Special Instructions:</label>
                        <textarea name="special_instructions"></textarea>
                        <div class="helper-text">Any special handling or delivery instructions</div>
                    </div>

                    <div class="form-group">
                        <label>Scheduled Pickup Time:</label>
                        <input type="datetime-local" name="scheduled_pickup_time">
                        <div class="helper-text">When should the package be picked up?</div>
                    </div>
                </div>

                <button type="submit">Create Order</button>
            </form>

            <script>
                function fillPickupAddress(select) {
                    if (select.value) {
                        const data = JSON.parse(select.value);
                        document.getElementById('pickup_address').value = data.address;
                        document.getElementById('pickup_lat').value = data.lat;
                        document.getElementById('pickup_lng').value = data.lng;
                        document.getElementById('pickup_contact_name').value = data.name || '';
                        document.getElementById('pickup_contact_phone').value = data.phone || '';
                    }
                }
            </script>
        </body>
        </html>
        <?php
    }
}
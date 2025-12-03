<?php

namespace App\Controllers;

use App\Config\Database;
use App\Repositories\OrderRepository;
use App\Repositories\CustomerAddressRepository;
use App\Repositories\OrderStatusHistoryRepository;
use App\Repositories\NotificationRepository;
use App\Repositories\UserRepository;
use App\Repositories\WarehouseSettingsRepository;

class CustomerController
{
    private OrderRepository $orderRepository;
    private CustomerAddressRepository $addressRepository;
    private OrderStatusHistoryRepository $historyRepository;
    private NotificationRepository $notificationRepository;
    private UserRepository $userRepository;
    private WarehouseSettingsRepository $warehouseRepository;

    public function __construct()
    {
        $db = Database::getInstance()->getConnection();
        $this->orderRepository = new OrderRepository($db);
        $this->addressRepository = new CustomerAddressRepository();
        $this->historyRepository = new OrderStatusHistoryRepository($db);
        $this->notificationRepository = new NotificationRepository($db);
        $this->userRepository = new UserRepository($db);
        $this->warehouseRepository = new WarehouseSettingsRepository();
    }

    /**
     * Customer dashboard
     */
    public function dashboard(): void
    {
        requireAuth();
        requireRole('customer');

        $customerId = getCurrentUserId();

        // Get all orders for this customer
        $orders = $this->orderRepository->findByCustomerId($customerId);

        // Calculate statistics
        $activeCount = 0;
        $pendingCount = 0;
        $completedCount = 0;

        foreach ($orders as $order) {
            switch ($order->getStatus()) {
                case 'pending':
                    $pendingCount++;
                    break;
                case 'assigned':
                case 'picked_up':
                case 'in_transit':
                    $activeCount++;
                    break;
                case 'delivered':
                    $completedCount++;
                    break;
            }
        }

        // Get recent orders (limit 5)
        $recentOrders = array_slice($orders, 0, 5);

        view('customer/dashboard', [
            'title' => 'Customer Dashboard',
            'activeCount' => $activeCount,
            'pendingCount' => $pendingCount,
            'completedCount' => $completedCount,
            'recentOrders' => $recentOrders
        ]);
    }

    // ==================== ORDER METHODS ====================

    /**
     * Show customer's orders
     */
    public function orders(): void
    {
        requireAuth();
        requireRole('customer');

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

        view('customer/orders/list', [
            'title' => 'My Orders',
            'orders' => $orders,
            'activeCount' => $activeCount,
            'pendingCount' => $pendingCount,
            'completedCount' => $completedCount
        ]);
    }

    /**
     * Show create order form
     */
    public function createOrderForm(): void
    {
        requireAuth();
        requireRole('customer');

        $customerId = getCurrentUserId();
        
        // Get saved addresses
        $addresses = $this->addressRepository->findByUserId($customerId);
        
        view('customer/orders/create', [
            'title' => 'Create New Order',
            'addresses' => $addresses
        ]);
    }

    /**
     * Handle order creation form submission
     */
    public function createOrder(): void
    {
        requireAuth();
        requireRole('customer');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/orders/create');
            return;
        }

        $customerId = getCurrentUserId();

        // Get form data
        $pickupAddress = sanitize($_POST['pickup_address'] ?? '');
        $pickupLat = !empty($_POST['pickup_lat']) ? (float)$_POST['pickup_lat'] : null;
        $pickupLng = !empty($_POST['pickup_lng']) ? (float)$_POST['pickup_lng'] : null;
        $pickupContactName = sanitize($_POST['pickup_contact_name'] ?? '');
        $pickupContactPhone = sanitize($_POST['pickup_contact_phone'] ?? '');

        $deliveryAddress = sanitize($_POST['delivery_address'] ?? '');
        $deliveryLat = !empty($_POST['delivery_lat']) ? (float)$_POST['delivery_lat'] : null;
        $deliveryLng = !empty($_POST['delivery_lng']) ? (float)$_POST['delivery_lng'] : null;
        $deliveryContactName = sanitize($_POST['delivery_contact_name'] ?? '');
        $deliveryContactPhone = sanitize($_POST['delivery_contact_phone'] ?? '');

        $packageDescription = sanitize($_POST['package_description'] ?? '');
        $packageWeight = !empty($_POST['package_weight']) ? (float)$_POST['package_weight'] : null;
        $packageSize = sanitize($_POST['package_size'] ?? '');
        $specialInstructions = sanitize($_POST['special_instructions'] ?? '');
        $scheduledPickupTime = !empty($_POST['scheduled_pickup_time']) ? $_POST['scheduled_pickup_time'] : null;
        $scheduledDeliveryTime = !empty($_POST['scheduled_delivery_time']) ? $_POST['scheduled_delivery_time'] : null;

        // Validate inputs
        $errors = [];

        if (empty($deliveryAddress)) {
            $errors[] = 'Delivery address is required';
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

        // Validation 1: Pickup address and delivery address cannot be the same (unless pickup is null)
        if (!empty($pickupAddress) && !empty($deliveryAddress)) {
            // Check if text addresses are the same (case-insensitive)
            if (strtolower(trim($pickupAddress)) === strtolower(trim($deliveryAddress))) {
                $errors[] = 'Pickup address and delivery address cannot be the same';
            }

            // Check if coordinates are the same (if both have coordinates)
            if ($pickupLat !== null && $pickupLng !== null && $deliveryLat !== null && $deliveryLng !== null) {
                // Compare with tolerance of 0.0001 degrees (about 11 meters)
                if (abs($pickupLat - $deliveryLat) < 0.0001 && abs($pickupLng - $deliveryLng) < 0.0001) {
                    $errors[] = 'Pickup location and delivery location cannot be the same';
                }
            }
        }

        // Validation 2: Delivery date/time cannot be earlier than pickup date/time (unless pickup is null)
        if ($scheduledPickupTime !== null && $scheduledDeliveryTime !== null) {
            $pickupDateTime = new \DateTime($scheduledPickupTime);
            $deliveryDateTime = new \DateTime($scheduledDeliveryTime);

            if ($deliveryDateTime <= $pickupDateTime) {
                $errors[] = 'Delivery time must be after pickup time';
            }
        }

        // If validation fails, redirect back with errors
        if (!empty($errors)) {
            setFlash('error', implode('<br>', $errors));
            redirect('/orders/create');
            return;
        }

        try {
        // Resolve pickup address from warehouse if empty
        if (empty($pickupAddress)) {
            $warehouse = $this->warehouseRepository->findDefault();
            if ($warehouse) {
                $pickupAddress = $warehouse->getAddress();
                $pickupLat = $warehouse->getLat();
                $pickupLng = $warehouse->getLng();
                $pickupContactName = $warehouse->getContactName();
                $pickupContactPhone = $warehouse->getContactPhone();
            } else {
                $pickupAddress = 'Default Warehouse'; // Fallback
            }
        }

            // Create order
            $orderId = $this->orderRepository->create(
                generateGuid(),
                $customerId,
                null, // driver_id (not assigned yet)
                null, // dispatcher_id (not assigned yet)
                $pickupAddress,
                $pickupLat,
                $pickupLng,
                $pickupContactName,
                $pickupContactPhone,
                $deliveryAddress,
                $deliveryLat,
                $deliveryLng,
                $deliveryContactName,
                $deliveryContactPhone,
                $packageDescription,
                $packageWeight,
                $packageSize,
                $specialInstructions,
                'pending', // Initial status
                null, // price (set by dispatcher later)
                $scheduledPickupTime,
                $scheduledDeliveryTime
            );

            error_log("Order creation result - ID: " . ($orderId ?? 'NULL'));

            if ($orderId) {
                // Get the created order
                $order = $this->orderRepository->findById($orderId);

                // Note: Initial status logging is handled in OrderRepository->create()
                // to avoid duplicate entries in the timeline

                // Notify all dispatchers
                $dispatchers = $this->userRepository->findAll();
                $dispatcherIds = [];

                foreach ($dispatchers as $dispatcher) {
                    if ($dispatcher->getRole() === 'dispatcher') {
                        $dispatcherIds[] = $dispatcher->getId();
                    }
                }

                if (!empty($dispatcherIds)) {
                    $this->notificationRepository->notifyMultiple(
                        $dispatcherIds,
                        'order_created',
                        'New Order Created',
                        'New order ' . $order->getOrderNumber() . ' needs assignment',
                        $orderId
                    );
                }

                setFlash('success', 'Order created successfully! Order number: ' . $order->getOrderNumber());
                redirect('/orders');
            } else {
                setFlash('error', 'Failed to create order. Please try again.');
                redirect('/orders/create');
            }
        } catch (\Exception $e) {
            error_log("Error creating order: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
            redirect('/orders/create');
        }
    }

    /**
     * View order details
     */
    public function viewOrder(string $guid): void
    {
        requireAuth();
        requireRole('customer');

        $customerId = getCurrentUserId();
        $order = $this->orderRepository->findByGuid($guid);

        // Check if order exists and belongs to customer
        if (!$order || $order->getCustomerId() !== $customerId) {
            setFlash('error', 'Order not found.');
            redirect('/orders');
            return;
        }

        // Get status history
        $statusHistory = $this->historyRepository->findByOrderIdWithDetails($order->getId());

        view('customer/orders/view', [
            'title' => 'Order Details',
            'order' => $order,
            'statusHistory' => $statusHistory
        ]);
    }

    /**
     * Cancel an order
     */
    public function cancelOrder(string $guid): void
    {
        requireAuth();
        requireRole('customer');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/orders');
            return;
        }

        $customerId = getCurrentUserId();
        $order = $this->orderRepository->findByGuid($guid);

        // Check if order exists and belongs to customer
        if (!$order || $order->getCustomerId() !== $customerId) {
            setFlash('error', 'Order not found.');
            redirect('/orders');
            return;
        }

        // Check if order can be cancelled (only pending orders)
        if (!$order->isPending()) {
            setFlash('error', 'Only pending orders can be cancelled.');
            redirect('/orders/view/' . $guid);
            return;
        }

        try {
            $cancelled = $this->orderRepository->updateStatus($order->getId(), 'cancelled');

            if ($cancelled) {
                // Log the status change
                $this->historyRepository->logStatusChange(
                    $order->getId(),
                    'cancelled',
                    $customerId,
                    'Order cancelled by customer'
                );

                setFlash('success', 'Order cancelled successfully.');
            } else {
                setFlash('error', 'Failed to cancel order.');
            }
        } catch (\Exception $e) {
            error_log("Error cancelling order: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
        }

        redirect('/orders');
    }

    // ==================== ADDRESS METHODS ====================

    /**
     * List all customer addresses
     */
    public function listAddresses(): void
    {
        requireAuth();
        requireRole('customer');

        $userId = getCurrentUserId();
        $addresses = $this->addressRepository->findByUserId($userId);

        view('customer/addresses/list', [
            'title' => 'My Addresses',
            'addresses' => $addresses
        ]);
    }

    /**
     * Display address creation form
     */
    public function createAddressForm(): void
    {
        requireAuth();
        requireRole('customer');

        view('customer/addresses/create', [
            'title' => 'Add New Address'
        ]);
    }

    /**
     * Handle address creation submission
     */
    public function createAddress(): void
    {
        requireAuth();
        requireRole('customer');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/addresses');
            return;
        }

        // Validate input
        $label = sanitize($_POST['label'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        $contactName = sanitize($_POST['contact_name'] ?? '');
        $contactPhone = sanitize($_POST['contact_phone'] ?? '');
        $lat = sanitize($_POST['lat'] ?? '');
        $lng = sanitize($_POST['lng'] ?? '');
        $isDefault = isset($_POST['is_default']) ? 1 : 0;

        // Validation
        if (empty($label) || empty($address) || empty($contactName) || empty($contactPhone)) {
            setFlash('error', 'All fields are required.');
            redirect('/addresses/create');
            return;
        }

        try {
            $userId = getCurrentUserId();

            // Create the address
            $addressId = $this->addressRepository->create(
                $userId,
                $label,
                $address,
                $lat ?: null,
                $lng ?: null,
                $contactName,
                $contactPhone,
                $isDefault
            );

            if ($addressId) {
                setFlash('success', 'Address added successfully.');
                redirect('/addresses');
            } else {
                setFlash('error', 'Failed to add address. Please try again.');
                redirect('/addresses/create');
            }
        } catch (\Exception $e) {
            error_log("Error creating address: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
            redirect('/addresses/create');
        }
    }

    /**
     * Display address edit form
     */
    public function editAddressForm(string $guid): void
    {
        requireAuth();
        requireRole('customer');

        $userId = getCurrentUserId();
        $address = $this->addressRepository->findByGuid($guid);

        // Check if address exists and belongs to user
        if (!$address || $address->getUserId() !== $userId) {
            setFlash('error', 'Address not found.');
            redirect('/addresses');
            return;
        }

        view('customer/addresses/edit', [
            'title' => 'Edit Address',
            'address' => $address
        ]);
    }

    /**
     * Handle address update submission
     */
    public function updateAddress(string $guid): void
    {
        requireAuth();
        requireRole('customer');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/addresses');
            return;
        }

        $userId = getCurrentUserId();
        $address = $this->addressRepository->findByGuid($guid);

        // Check if address exists and belongs to user
        if (!$address || $address->getUserId() !== $userId) {
            setFlash('error', 'Address not found.');
            redirect('/addresses');
            return;
        }

        // Validate input
        $label = sanitize($_POST['label'] ?? '');
        $addressText = sanitize($_POST['address'] ?? '');
        $contactName = sanitize($_POST['contact_name'] ?? '');
        $contactPhone = sanitize($_POST['contact_phone'] ?? '');
        $lat = sanitize($_POST['lat'] ?? '');
        $lng = sanitize($_POST['lng'] ?? '');
        $isDefault = isset($_POST['is_default']) ? 1 : 0;

        // Validation
        if (empty($label) || empty($addressText) || empty($contactName) || empty($contactPhone)) {
            setFlash('error', 'All fields are required.');
            redirect('/addresses/edit/' . $guid);
            return;
        }

        try {
            // Update the address
            $updated = $this->addressRepository->update(
                $address->getId(),
                $label,
                $addressText,
                $lat ?: null,
                $lng ?: null,
                $contactName,
                $contactPhone,
                $isDefault
            );

            if ($updated) {
                setFlash('success', 'Address updated successfully.');
                redirect('/addresses');
            } else {
                setFlash('error', 'Failed to update address. Please try again.');
                redirect('/addresses/edit/' . $guid);
            }
        } catch (\Exception $e) {
            error_log("Error updating address: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
            redirect('/addresses/edit/' . $guid);
        }
    }

    /**
     * Delete an address
     */
    public function deleteAddress(string $guid): void
    {
        requireAuth();
        requireRole('customer');

        $userId = getCurrentUserId();
        $address = $this->addressRepository->findByGuid($guid);

        // Check if address exists and belongs to user
        if (!$address || $address->getUserId() !== $userId) {
            setFlash('error', 'Address not found.');
            redirect('/addresses');
            return;
        }

        try {
            $deleted = $this->addressRepository->delete($address->getId());

            if ($deleted) {
                setFlash('success', 'Address deleted successfully.');
            } else {
                setFlash('error', 'Failed to delete address.');
            }
        } catch (\Exception $e) {
            error_log("Error deleting address: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
        }

        redirect('/addresses');
    }

    /**
     * Set address as default
     */
    public function setDefaultAddress(string $guid): void
    {
        requireAuth();
        requireRole('customer');

        $userId = getCurrentUserId();
        $address = $this->addressRepository->findByGuid($guid);

        // Check if address exists and belongs to user
        if (!$address || $address->getUserId() !== $userId) {
            setFlash('error', 'Address not found.');
            redirect('/addresses');
            return;
        }

        try {
            $success = $this->addressRepository->setAsDefault($address->getId(), $userId);

            if ($success) {
                setFlash('success', 'Default address updated.');
            } else {
                setFlash('error', 'Failed to set default address.');
            }
        } catch (\Exception $e) {
            error_log("Error setting default address: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
        }

        redirect('/addresses');
    }

    /**
     * View customer profile
     */
    public function profile(): void
    {
        requireAuth();
        requireRole('customer');

        $userId = getCurrentUserId();
        $user = $this->userRepository->findById($userId);

        if (!$user) {
            setFlash('error', 'User not found.');
            redirect('/dashboard');
            return;
        }

        view('customer/profile/view', [
            'title' => 'My Profile',
            'user' => $user
        ]);
    }

    /**
     * Edit customer profile
     */
    public function editProfile(): void
    {
        requireAuth();
        requireRole('customer');

        $userId = getCurrentUserId();
        $user = $this->userRepository->findById($userId);

        if (!$user) {
            setFlash('error', 'User not found.');
            redirect('/dashboard');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullName = trim($_POST['full_name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $email = trim($_POST['email'] ?? '');

            // Validate
            $errors = [];

            if (empty($fullName)) {
                $errors[] = 'Full name is required.';
            }

            if (empty($email)) {
                $errors[] = 'Email is required.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid email format.';
            } else {
                // Check if email is already taken by another user
                $existingUser = $this->userRepository->findByEmail($email);
                if ($existingUser && $existingUser->getId() !== $userId) {
                    $errors[] = 'Email is already taken.';
                }
            }

            if (!empty($errors)) {
                foreach ($errors as $error) {
                    setFlash('error', $error);
                }
            } else {
                try {
                    $updated = $this->userRepository->updateProfile(
                        $userId,
                        $fullName,
                        $email,
                        $phone
                    );

                    if ($updated) {
                        setFlash('success', 'Profile updated successfully!');
                        redirect('/profile');
                        return;
                    } else {
                        setFlash('error', 'Failed to update profile.');
                    }
                } catch (\Exception $e) {
                    error_log("Error updating profile: " . $e->getMessage());
                    setFlash('error', 'An error occurred. Please try again.');
                }
            }
        }

        view('customer/profile/edit', [
            'title' => 'Edit Profile',
            'user' => $user
        ]);
    }

    /**
     * Change password
     */
    public function changePassword(): void
    {
        requireAuth();
        requireRole('customer');

        $userId = getCurrentUserId();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            // Validate
            $errors = [];

            if (empty($currentPassword)) {
                $errors[] = 'Current password is required.';
            }

            if (empty($newPassword)) {
                $errors[] = 'New password is required.';
            } elseif (strlen($newPassword) < 6) {
                $errors[] = 'New password must be at least 6 characters.';
            }

            if ($newPassword !== $confirmPassword) {
                $errors[] = 'Passwords do not match.';
            }

            if (empty($errors)) {
                // Verify current password
                $user = $this->userRepository->findById($userId);
                if (!$user || !password_verify($currentPassword, $user->getPasswordHash())) {
                    $errors[] = 'Current password is incorrect.';
                }
            }

            if (!empty($errors)) {
                foreach ($errors as $error) {
                    setFlash('error', $error);
                }
            } else {
                try {
                    $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
                    $updated = $this->userRepository->updatePassword($userId, $passwordHash);

                    if ($updated) {
                        setFlash('success', 'Password changed successfully!');
                        redirect('/profile');
                        return;
                    } else {
                        setFlash('error', 'Failed to change password.');
                    }
                } catch (\Exception $e) {
                    error_log("Error changing password: " . $e->getMessage());
                    setFlash('error', 'An error occurred. Please try again.');
                }
            }
        }

        view('customer/profile/change-password', [
            'title' => 'Change Password'
        ]);
    }
}
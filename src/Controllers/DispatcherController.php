<?php

namespace App\Controllers;

use App\Config\Database;
use App\Models\Notification;
use App\Repositories\OrderRepository;
use App\Repositories\DriverRepository;
use App\Repositories\UserRepository;
use App\Repositories\NotificationRepository;
use App\Repositories\OrderStatusHistoryRepository;
use App\Repositories\WarehouseSettingsRepository;

class DispatcherController
{
    private $orderRepository;
    private $driverRepository;
    private $userRepository;
    private $notificationRepository;
    private $warehouseRepository;
    private $statusHistoryRepository;

    public function __construct()
    {
        $db = Database::getInstance()->getConnection();
        $this->orderRepository = new OrderRepository($db);
        $this->driverRepository = new DriverRepository();
        $this->userRepository = new UserRepository($db);
        $this->notificationRepository = new NotificationRepository($db);
        $this->warehouseRepository = new WarehouseSettingsRepository();
        $this->statusHistoryRepository = new OrderStatusHistoryRepository();
    }

    /**
     * Dispatcher dashboard
     */
    public function dashboard(): void
    {
        requireAuth();
        requireRole('dispatcher');

        // Get statistics with full details (including customer names)
        $pendingOrders = $this->orderRepository->findByStatusWithDetails('pending');
        $activeDeliveries = $this->orderRepository->findByStatusesWithDetails(['assigned', 'picked_up', 'in_transit']);
        $completedToday = $this->orderRepository->findCompletedToday();
        $availableDrivers = $this->driverRepository->findByAvailability('available');

        // Get recent pending orders (limit 5)
        $recentPending = array_slice($pendingOrders, 0, 5);

        // Get active deliveries with driver info (limit 5)
        $recentActive = array_slice($activeDeliveries, 0, 5);

        view('dispatcher/dashboard', [
            'title' => 'Dispatcher Dashboard',
            'pendingCount' => count($pendingOrders),
            'activeCount' => count($activeDeliveries),
            'completedTodayCount' => count($completedToday),
            'availableDriversCount' => count($availableDrivers),
            'recentPending' => $recentPending,
            'recentActive' => $recentActive,
            'availableDrivers' => $availableDrivers
        ]);
    }

    /**
     * View all orders
     */
    public function orders(): void
    {
        requireAuth();
        requireRole('dispatcher');

        $orders = $this->orderRepository->findAllWithDetails();

        view('dispatcher/orders/list', [
            'title' => 'All Orders',
            'orders' => $orders
        ]);
    }

    /**
     * View pending orders
     */
    public function pendingOrders(): void
    {
        requireAuth();
        requireRole('dispatcher');

        // Extract and sanitize filter parameters from GET request
        $filters = $this->extractFilters($_GET);

        // Fetch filtered or all pending orders
        if (!empty($filters)) {
            $orders = $this->orderRepository->searchPendingOrders($filters);
        } else {
            $orders = $this->orderRepository->findByStatusWithDetails('pending');
        }

        view('dispatcher/orders/pending', [
            'title' => 'Pending Orders',
            'orders' => $orders,
            'filters' => $filters,  // Pass filters back to view for repopulation
            'activeFilterCount' => count(array_filter($filters))  // Count non-empty filters
        ]);
    }

    /**
     * View order details
     */
    public function viewOrder(string $guid): void
    {
        requireAuth();
        requireRole('dispatcher');

        $order = $this->orderRepository->findByGuidWithDetails($guid);

        if (!$order) {
            setFlash('error', 'Order not found.');
            redirect('/dispatcher/orders');
            return;
        }

        // Get available drivers for assignment
        $availableDrivers = $this->driverRepository->findByAvailability('available');

        // Get status history
        $statusHistory = $this->statusHistoryRepository->findByOrderIdWithDetails($order->getId());

        view('dispatcher/orders/view', [
            'title' => 'Order Details',
            'order' => $order,
            'availableDrivers' => $availableDrivers,
            'statusHistory' => $statusHistory
        ]);
    }

    /**
     * Assign driver to order
     */
    public function assignDriver(string $guid): void
    {
        requireAuth();
        requireRole('dispatcher');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/dispatcher/orders');
            return;
        }

        $order = $this->orderRepository->findByGuid($guid);

        if (!$order) {
            setFlash('error', 'Order not found.');
            redirect('/dispatcher/orders');
            return;
        }

        if ($order->getStatus() !== 'pending') {
            setFlash('error', 'Order is not in pending status.');
            redirect('/dispatcher/orders/view/' . $guid);
            return;
        }

        $driverId = (int)($_POST['driver_id'] ?? 0);

        if (!$driverId) {
            setFlash('error', 'Please select a driver.');
            redirect('/dispatcher/orders/view/' . $guid);
            return;
        }

        $driver = $this->driverRepository->findByUserId($driverId);

        if (!$driver || !$driver->isAvailable()) {
            setFlash('error', 'Selected driver is not available.');
            redirect('/dispatcher/orders/view/' . $guid);
            return;
        }

        try {
            // Assign driver to order
            $dispatcherId = getCurrentUserId();
            $assigned = $this->orderRepository->assignDriver($order->getId(), $driverId, $dispatcherId);

            if ($assigned) {
                // Update driver availability to busy
                $this->driverRepository->updateAvailability($driverId, 'busy');

                // Notify driver
                $driverNotification = Notification::create(
                    $driverId,
                    'order_assigned',
                    'New Delivery Assigned',
                    'You have been assigned a new delivery: ' . $order->getOrderNumber(),
                    $order->getId()
                );
                $this->notificationRepository->create($driverNotification);

                // Notify customer
                $customerNotification = Notification::create(
                    $order->getCustomerId(),
                    'order_assigned',
                    'Driver Assigned',
                    'A driver has been assigned to your order: ' . $order->getOrderNumber(),
                    $order->getId()
                );
                $this->notificationRepository->create($customerNotification);

                setFlash('success', 'Driver assigned successfully!');
            } else {
                setFlash('error', 'Failed to assign driver.');
            }
        } catch (\Exception $e) {
            error_log("Error assigning driver: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
        }

        redirect('/dispatcher/orders/view/' . $guid);
    }

    /**
     * View all drivers
     */
    public function drivers(): void
    {
        requireAuth();
        requireRole('dispatcher');

        $drivers = $this->driverRepository->findAll();

        view('dispatcher/drivers/list', [
            'title' => 'Drivers',
            'drivers' => $drivers
        ]);
    }

    /**
     * View driver details
     */
    public function viewDriver(string $userGuid): void
    {
        requireAuth();
        requireRole('dispatcher');

        $user = $this->userRepository->findByGuid($userGuid);
        $driver = $this->driverRepository->findByUserGuid($userGuid);

        if (!$user || !$driver) {
            setFlash('error', 'Driver not found.');
            redirect('/dispatcher/drivers');
            return;
        }

        // Get driver's assigned orders
        $assignedOrders = $this->orderRepository->findByDriverId($user->getId());

        view('dispatcher/drivers/view', [
            'title' => 'Driver Details',
            'user' => $user,
            'driver' => $driver,
            'assignedOrders' => $assignedOrders
        ]);
    }

    /**
     * Cancel order
     */
    public function cancelOrder(string $guid): void
    {
        requireAuth();
        requireRole('dispatcher');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/dispatcher/orders');
            return;
        }

        $order = $this->orderRepository->findByGuid($guid);

        if (!$order) {
            setFlash('error', 'Order not found.');
            redirect('/dispatcher/orders');
            return;
        }

        if (in_array($order->getStatus(), ['delivered', 'cancelled'])) {
            setFlash('error', 'Order cannot be cancelled.');
            redirect('/dispatcher/orders/view/' . $guid);
            return;
        }

        $reason = trim($_POST['reason'] ?? '');

        try {
            $cancelled = $this->orderRepository->updateStatus(
                $order->getId(),
                'cancelled',
                getCurrentUserId(),
                'Cancelled by dispatcher: ' . $reason
            );

            if ($cancelled) {
                // If driver was assigned, free them up
                if ($order->getDriverId()) {
                    $this->driverRepository->updateAvailability($order->getDriverId(), 'available');

                    // Notify driver
                    $this->notificationRepository->create(
                        $order->getDriverId(),
                        'order_cancelled',
                        'Order Cancelled',
                        'Order ' . $order->getOrderNumber() . ' has been cancelled.',
                        $order->getId()
                    );
                }

                // Notify customer
                $this->notificationRepository->create(
                    $order->getCustomerId(),
                    'order_cancelled',
                    'Order Cancelled',
                    'Your order ' . $order->getOrderNumber() . ' has been cancelled.',
                    $order->getId()
                );

                setFlash('success', 'Order cancelled successfully.');
            } else {
                setFlash('error', 'Failed to cancel order.');
            }
        } catch (\Exception $e) {
            error_log("Error cancelling order: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
        }

        redirect('/dispatcher/orders');
    }

    // =============================================
    // DRIVER MANAGEMENT
    // =============================================

    /**
     * Show form to create new driver
     */
    public function createDriverForm(): void
    {
        requireAuth();
        requireRole('dispatcher');

        view('dispatcher/drivers/create', [
            'title' => 'Create New Driver'
        ]);
    }

    /**
     * Create new driver
     */
    public function createDriver(): void
    {
        requireAuth();
        requireRole('dispatcher');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/dispatcher/drivers');
            return;
        }

        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $vehicleType = trim($_POST['vehicle_type'] ?? '');
        $vehiclePlate = trim($_POST['vehicle_plate'] ?? '');
        $licenseNumber = trim($_POST['license_number'] ?? '');

        $errors = [];

        if (empty($fullName)) {
            $errors[] = 'Full name is required.';
        }

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email is required.';
        } elseif ($this->userRepository->emailExists($email)) {
            $errors[] = 'Email already exists.';
        }

        if (empty($phone)) {
            $errors[] = 'Phone number is required.';
        }

        if (empty($password) || strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }

        if ($password !== $confirmPassword) {
            $errors[] = 'Passwords do not match.';
        }

        if (empty($vehicleType)) {
            $errors[] = 'Vehicle type is required.';
        }

        if (empty($vehiclePlate)) {
            $errors[] = 'Vehicle plate is required.';
        }

        if (empty($licenseNumber)) {
            $errors[] = 'License number is required.';
        }

        if (!empty($errors)) {
            foreach ($errors as $error) {
                setFlash('error', $error);
            }
            redirect('/dispatcher/drivers/create');
            return;
        }

        try {
            // Create user
            $user = \App\Models\User::create($email, $fullName, $phone, 'driver', password_hash($password, PASSWORD_DEFAULT));
            $createdUser = $this->userRepository->create($user);

            if ($createdUser) {
                // Create driver profile
                $driver = \App\Models\Driver::create($createdUser->getId(), $vehicleType, $vehiclePlate, $licenseNumber);
                $createdDriver = $this->driverRepository->create($driver);

                if ($createdDriver) {
                    setFlash('success', 'Driver created successfully!');
                    redirect('/dispatcher/drivers');
                } else {
                    setFlash('error', 'Failed to create driver profile.');
                    redirect('/dispatcher/drivers/create');
                }
            } else {
                setFlash('error', 'Failed to create user.');
                redirect('/dispatcher/drivers/create');
            }
        } catch (\Exception $e) {
            error_log("Error creating driver: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
            redirect('/dispatcher/drivers/create');
        }
    }

    /**
     * Show form to edit driver
     */
    public function editDriverForm(string $userGuid): void
    {
        requireAuth();
        requireRole('dispatcher');

        $user = $this->userRepository->findByGuid($userGuid);
        $driver = $this->driverRepository->findByUserGuid($userGuid);

        if (!$user || !$driver || $user->getRole() !== 'driver') {
            setFlash('error', 'Driver not found.');
            redirect('/dispatcher/drivers');
            return;
        }

        view('dispatcher/drivers/edit', [
            'title' => 'Edit Driver',
            'user' => $user,
            'driver' => $driver
        ]);
    }

    /**
     * Update driver
     */
    public function updateDriver(string $userGuid): void
    {
        requireAuth();
        requireRole('dispatcher');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/dispatcher/drivers');
            return;
        }

        $user = $this->userRepository->findByGuid($userGuid);
        $driver = $this->driverRepository->findByUserGuid($userGuid);

        if (!$user || !$driver || $user->getRole() !== 'driver') {
            setFlash('error', 'Driver not found.');
            redirect('/dispatcher/drivers');
            return;
        }

        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $vehicleType = trim($_POST['vehicle_type'] ?? '');
        $vehiclePlate = trim($_POST['vehicle_plate'] ?? '');
        $licenseNumber = trim($_POST['license_number'] ?? '');
        $status = $_POST['status'] ?? 'active';

        $errors = [];

        if (empty($fullName)) {
            $errors[] = 'Full name is required.';
        }

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email is required.';
        } else {
            $existingUser = $this->userRepository->findByEmail($email);
            if ($existingUser && $existingUser->getId() !== $user->getId()) {
                $errors[] = 'Email already exists.';
            }
        }

        if (empty($vehicleType)) {
            $errors[] = 'Vehicle type is required.';
        }

        if (empty($vehiclePlate)) {
            $errors[] = 'Vehicle plate is required.';
        }

        if (empty($licenseNumber)) {
            $errors[] = 'License number is required.';
        }

        if (!empty($errors)) {
            foreach ($errors as $error) {
                setFlash('error', $error);
            }
            redirect('/dispatcher/drivers/edit/' . $userGuid);
            return;
        }

        try {
            // Update user object with new values before updating
            $user->setFullName($fullName);
            $user->setEmail($email);
            $user->setPhone($phone);
            $user->setStatus($status);

            $userUpdated = $this->userRepository->update($user);
            $driverUpdated = $this->driverRepository->updateVehicleInfo($user->getId(), $vehicleType, $vehiclePlate, $licenseNumber);

            if ($userUpdated && $driverUpdated) {
                setFlash('success', 'Driver updated successfully!');
                redirect('/dispatcher/drivers/view/' . $userGuid);
            } else {
                setFlash('error', 'Failed to update driver.');
                redirect('/dispatcher/drivers/edit/' . $userGuid);
            }
        } catch (\Exception $e) {
            error_log("Error updating driver: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
            redirect('/dispatcher/drivers/edit/' . $userGuid);
        }
    }

    /**
     * Delete driver
     */
    public function deleteDriver(string $userGuid): void
    {
        requireAuth();
        requireRole('dispatcher');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/dispatcher/drivers');
            return;
        }

        $user = $this->userRepository->findByGuid($userGuid);

        if (!$user || $user->getRole() !== 'driver') {
            setFlash('error', 'Driver not found.');
            redirect('/dispatcher/drivers');
            return;
        }

        try {
            $deleted = $this->userRepository->delete($user->getId());

            if ($deleted) {
                setFlash('success', 'Driver deleted successfully!');
            } else {
                setFlash('error', 'Failed to delete driver.');
            }
        } catch (\Exception $e) {
            error_log("Error deleting driver: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
        }

        redirect('/dispatcher/drivers');
    }

    /**
     * Show change password form for driver
     */
    public function changeDriverPasswordForm(string $userGuid): void
    {
        requireAuth();
        requireRole('dispatcher');

        $user = $this->userRepository->findByGuid($userGuid);

        if (!$user || $user->getRole() !== 'driver') {
            setFlash('error', 'Driver not found.');
            redirect('/dispatcher/drivers');
            return;
        }

        view('dispatcher/drivers/change-password', [
            'title' => 'Change Driver Password',
            'user' => $user
        ]);
    }

    /**
     * Change driver password
     */
    public function changeDriverPassword(string $userGuid): void
    {
        requireAuth();
        requireRole('dispatcher');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/dispatcher/drivers');
            return;
        }

        $user = $this->userRepository->findByGuid($userGuid);

        if (!$user || $user->getRole() !== 'driver') {
            setFlash('error', 'Driver not found.');
            redirect('/dispatcher/drivers');
            return;
        }

        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $errors = [];

        if (empty($newPassword) || strlen($newPassword) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }

        if ($newPassword !== $confirmPassword) {
            $errors[] = 'Passwords do not match.';
        }

        if (!empty($errors)) {
            foreach ($errors as $error) {
                setFlash('error', $error);
            }
            redirect('/dispatcher/drivers/change-password/' . $userGuid);
            return;
        }

        try {
            $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $updated = $this->userRepository->updatePassword($user->getId(), $passwordHash);

            if ($updated) {
                setFlash('success', 'Driver password changed successfully!');
                redirect('/dispatcher/drivers/view/' . $userGuid);
            } else {
                setFlash('error', 'Failed to change password.');
                redirect('/dispatcher/drivers/change-password/' . $userGuid);
            }
        } catch (\Exception $e) {
            error_log("Error changing password: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
            redirect('/dispatcher/drivers/change-password/' . $userGuid);
        }
    }

    // =============================================
    // CUSTOMER MANAGEMENT
    // =============================================

    /**
     * List all customers
     */
    public function customers(): void
    {
        requireAuth();
        requireRole('dispatcher');

        $customers = $this->userRepository->findAll('customer');

        view('dispatcher/customers/list', [
            'title' => 'Customers',
            'customers' => $customers
        ]);
    }

    /**
     * View customer details
     */
    public function viewCustomer(string $userGuid): void
    {
        requireAuth();
        requireRole('dispatcher');

        $user = $this->userRepository->findByGuid($userGuid);

        if (!$user || $user->getRole() !== 'customer') {
            setFlash('error', 'Customer not found.');
            redirect('/dispatcher/customers');
            return;
        }

        // Get customer's orders
        $orders = $this->orderRepository->findByCustomerId($user->getId());

        view('dispatcher/customers/view', [
            'title' => 'Customer Details',
            'user' => $user,
            'orders' => $orders
        ]);
    }

    /**
     * Show form to create new customer
     */
    public function createCustomerForm(): void
    {
        requireAuth();
        requireRole('dispatcher');

        view('dispatcher/customers/create', [
            'title' => 'Create New Customer'
        ]);
    }

    /**
     * Create new customer
     */
    public function createCustomer(): void
    {
        requireAuth();
        requireRole('dispatcher');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/dispatcher/customers');
            return;
        }

        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $errors = [];

        if (empty($fullName)) {
            $errors[] = 'Full name is required.';
        }

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email is required.';
        } elseif ($this->userRepository->emailExists($email)) {
            $errors[] = 'Email already exists.';
        }

        if (empty($phone)) {
            $errors[] = 'Phone number is required.';
        }

        if (empty($password) || strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }

        if ($password !== $confirmPassword) {
            $errors[] = 'Passwords do not match.';
        }

        if (!empty($errors)) {
            foreach ($errors as $error) {
                setFlash('error', $error);
            }
            redirect('/dispatcher/customers/create');
            return;
        }

        try {
            $user = \App\Models\User::create($email, $fullName, $phone, 'customer', password_hash($password, PASSWORD_DEFAULT));
            $createdUser = $this->userRepository->create($user);

            if ($createdUser) {
                setFlash('success', 'Customer created successfully!');
                redirect('/dispatcher/customers');
            } else {
                setFlash('error', 'Failed to create customer.');
                redirect('/dispatcher/customers/create');
            }
        } catch (\Exception $e) {
            error_log("Error creating customer: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
            redirect('/dispatcher/customers/create');
        }
    }

    /**
     * Show form to edit customer
     */
    public function editCustomerForm(string $userGuid): void
    {
        requireAuth();
        requireRole('dispatcher');

        $user = $this->userRepository->findByGuid($userGuid);

        if (!$user || $user->getRole() !== 'customer') {
            setFlash('error', 'Customer not found.');
            redirect('/dispatcher/customers');
            return;
        }

        view('dispatcher/customers/edit', [
            'title' => 'Edit Customer',
            'user' => $user
        ]);
    }

    /**
     * Update customer
     */
    public function updateCustomer(string $userGuid): void
    {
        requireAuth();
        requireRole('dispatcher');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/dispatcher/customers');
            return;
        }

        $user = $this->userRepository->findByGuid($userGuid);

        if (!$user || $user->getRole() !== 'customer') {
            setFlash('error', 'Customer not found.');
            redirect('/dispatcher/customers');
            return;
        }

        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $status = $_POST['status'] ?? 'active';

        $errors = [];

        if (empty($fullName)) {
            $errors[] = 'Full name is required.';
        }

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email is required.';
        } else {
            $existingUser = $this->userRepository->findByEmail($email);
            if ($existingUser && $existingUser->getId() !== $user->getId()) {
                $errors[] = 'Email already exists.';
            }
        }

        if (!empty($errors)) {
            foreach ($errors as $error) {
                setFlash('error', $error);
            }
            redirect('/dispatcher/customers/edit/' . $userGuid);
            return;
        }

        try {
            // Update user object with new values before updating
            $user->setFullName($fullName);
            $user->setEmail($email);
            $user->setPhone($phone);
            $user->setStatus($status);

            $userUpdated = $this->userRepository->update($user);

            if ($userUpdated) {
                setFlash('success', 'Customer updated successfully!');
                redirect('/dispatcher/customers/view/' . $userGuid);
            } else {
                setFlash('error', 'Failed to update customer.');
                redirect('/dispatcher/customers/edit/' . $userGuid);
            }
        } catch (\Exception $e) {
            error_log("Error updating customer: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
            redirect('/dispatcher/customers/edit/' . $userGuid);
        }
    }

    /**
     * Delete customer
     */
    public function deleteCustomer(string $userGuid): void
    {
        requireAuth();
        requireRole('dispatcher');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/dispatcher/customers');
            return;
        }

        $user = $this->userRepository->findByGuid($userGuid);

        if (!$user || $user->getRole() !== 'customer') {
            setFlash('error', 'Customer not found.');
            redirect('/dispatcher/customers');
            return;
        }

        try {
            $deleted = $this->userRepository->delete($user->getId());

            if ($deleted) {
                setFlash('success', 'Customer deleted successfully!');
            } else {
                setFlash('error', 'Failed to delete customer.');
            }
        } catch (\Exception $e) {
            error_log("Error deleting customer: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
        }

        redirect('/dispatcher/customers');
    }

    /**
     * Show change password form for customer
     */
    public function changeCustomerPasswordForm(string $userGuid): void
    {
        requireAuth();
        requireRole('dispatcher');

        $user = $this->userRepository->findByGuid($userGuid);

        if (!$user || $user->getRole() !== 'customer') {
            setFlash('error', 'Customer not found.');
            redirect('/dispatcher/customers');
            return;
        }

        view('dispatcher/customers/change-password', [
            'title' => 'Change Customer Password',
            'user' => $user
        ]);
    }

    /**
     * Change customer password
     */
    public function changeCustomerPassword(string $userGuid): void
    {
        requireAuth();
        requireRole('dispatcher');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/dispatcher/customers');
            return;
        }

        $user = $this->userRepository->findByGuid($userGuid);

        if (!$user || $user->getRole() !== 'customer') {
            setFlash('error', 'Customer not found.');
            redirect('/dispatcher/customers');
            return;
        }

        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $errors = [];

        if (empty($newPassword) || strlen($newPassword) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }

        if ($newPassword !== $confirmPassword) {
            $errors[] = 'Passwords do not match.';
        }

        if (!empty($errors)) {
            foreach ($errors as $error) {
                setFlash('error', $error);
            }
            redirect('/dispatcher/customers/change-password/' . $userGuid);
            return;
        }

        try {
            $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $updated = $this->userRepository->updatePassword($user->getId(), $passwordHash);

            if ($updated) {
                setFlash('success', 'Customer password changed successfully!');
                redirect('/dispatcher/customers/view/' . $userGuid);
            } else {
                setFlash('error', 'Failed to change password.');
                redirect('/dispatcher/customers/change-password/' . $userGuid);
            }
        } catch (\Exception $e) {
            error_log("Error changing password: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
            redirect('/dispatcher/customers/change-password/' . $userGuid);
        }
    }

    /**
     * List all warehouses
     */
    public function warehouses(): void
    {
        requireAuth();
        requireRole('dispatcher');

        $warehouses = $this->warehouseRepository->findAll();

        view('dispatcher/warehouses/list', [
            'warehouses' => $warehouses
        ]);
    }

    /**
     * Show create warehouse form
     */
    public function createWarehouseForm(): void
    {
        requireAuth();
        requireRole('dispatcher');

        view('dispatcher/warehouses/create', []);
    }

    /**
     * Create new warehouse
     */
    public function createWarehouse(): void
    {
        requireAuth();
        requireRole('dispatcher');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/dispatcher/warehouses');
            return;
        }

        // Capture form data
        $name = trim($_POST['name'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $lat = isset($_POST['lat']) ? (float)$_POST['lat'] : null;
        $lng = isset($_POST['lng']) ? (float)$_POST['lng'] : null;
        $contactName = trim($_POST['contact_name'] ?? '');
        $contactPhone = trim($_POST['contact_phone'] ?? '');
        $isDefault = isset($_POST['is_default']) ? 1 : 0;

        // Validation
        $errors = [];
        if (empty($name)) {
            $errors[] = 'Warehouse name is required.';
        }
        if (empty($address)) {
            $errors[] = 'Address is required.';
        }
        if ($lat === null || $lng === null) {
            $errors[] = 'Location coordinates are required. Please use the map picker.';
        }
        if ($lat < -90 || $lat > 90) {
            $errors[] = 'Invalid latitude. Must be between -90 and 90.';
        }
        if ($lng < -180 || $lng > 180) {
            $errors[] = 'Invalid longitude. Must be between -180 and 180.';
        }
        if (empty($contactName)) {
            $errors[] = 'Contact name is required.';
        }
        if (empty($contactPhone)) {
            $errors[] = 'Contact phone is required.';
        } elseif (!preg_match('/^[+]?[0-9\s\-()]+$/', $contactPhone)) {
            $errors[] = 'Invalid phone number format.';
        }

        if (!empty($errors)) {
            foreach ($errors as $error) {
                setFlash('error', $error);
            }
            redirect('/dispatcher/warehouses/create');
            return;
        }

        try {
            $id = $this->warehouseRepository->create(
                $name,
                $address,
                $lat,
                $lng,
                $contactName,
                $contactPhone,
                $isDefault
            );

            if ($id) {
                setFlash('success', 'Warehouse created successfully!');
                redirect('/dispatcher/warehouses');
            } else {
                setFlash('error', 'Failed to create warehouse.');
                redirect('/dispatcher/warehouses/create');
            }
        } catch (\Exception $e) {
            error_log("Error creating warehouse: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
            redirect('/dispatcher/warehouses/create');
        }
    }

    /**
     * Show edit warehouse form
     */
    public function editWarehouseForm(string $guid): void
    {
        requireAuth();
        requireRole('dispatcher');

        $warehouse = $this->warehouseRepository->findByGuid($guid);

        if (!$warehouse) {
            setFlash('error', 'Warehouse not found.');
            redirect('/dispatcher/warehouses');
            return;
        }

        view('dispatcher/warehouses/edit', [
            'warehouse' => $warehouse
        ]);
    }

    /**
     * Update warehouse
     */
    public function updateWarehouse(string $guid): void
    {
        requireAuth();
        requireRole('dispatcher');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/dispatcher/warehouses');
            return;
        }

        $warehouse = $this->warehouseRepository->findByGuid($guid);
        if (!$warehouse) {
            setFlash('error', 'Warehouse not found.');
            redirect('/dispatcher/warehouses');
            return;
        }

        // Capture form data
        $name = trim($_POST['name'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $lat = isset($_POST['lat']) ? (float)$_POST['lat'] : null;
        $lng = isset($_POST['lng']) ? (float)$_POST['lng'] : null;
        $contactName = trim($_POST['contact_name'] ?? '');
        $contactPhone = trim($_POST['contact_phone'] ?? '');
        $isDefault = isset($_POST['is_default']) ? 1 : 0;

        // Validation
        $errors = [];
        if (empty($name)) {
            $errors[] = 'Warehouse name is required.';
        }
        if (empty($address)) {
            $errors[] = 'Address is required.';
        }
        if ($lat === null || $lng === null) {
            $errors[] = 'Location coordinates are required.';
        }
        if ($lat < -90 || $lat > 90) {
            $errors[] = 'Invalid latitude.';
        }
        if ($lng < -180 || $lng > 180) {
            $errors[] = 'Invalid longitude.';
        }
        if (empty($contactName)) {
            $errors[] = 'Contact name is required.';
        }
        if (empty($contactPhone)) {
            $errors[] = 'Contact phone is required.';
        } elseif (!preg_match('/^[+]?[0-9\s\-()]+$/', $contactPhone)) {
            $errors[] = 'Invalid phone number format.';
        }

        if (!empty($errors)) {
            foreach ($errors as $error) {
                setFlash('error', $error);
            }
            redirect('/dispatcher/warehouses/edit/' . $guid);
            return;
        }

        try {
            $success = $this->warehouseRepository->update(
                $warehouse->getId(),
                $name,
                $address,
                $lat,
                $lng,
                $contactName,
                $contactPhone,
                $isDefault
            );

            if ($success) {
                setFlash('success', 'Warehouse updated successfully!');
                redirect('/dispatcher/warehouses');
            } else {
                setFlash('error', 'Failed to update warehouse.');
                redirect('/dispatcher/warehouses/edit/' . $guid);
            }
        } catch (\Exception $e) {
            error_log("Error updating warehouse: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
            redirect('/dispatcher/warehouses/edit/' . $guid);
        }
    }

    /**
     * Delete warehouse (soft delete)
     */
    public function deleteWarehouse(string $guid): void
    {
        requireAuth();
        requireRole('dispatcher');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/dispatcher/warehouses');
            return;
        }

        $warehouse = $this->warehouseRepository->findByGuid($guid);
        if (!$warehouse) {
            setFlash('error', 'Warehouse not found.');
            redirect('/dispatcher/warehouses');
            return;
        }

        if ($warehouse->isDefault()) {
            setFlash('error', 'Cannot delete the default warehouse. Please set another warehouse as default first.');
            redirect('/dispatcher/warehouses');
            return;
        }

        try {
            $success = $this->warehouseRepository->delete($warehouse->getId());

            if ($success) {
                setFlash('success', 'Warehouse deleted successfully!');
            } else {
                setFlash('error', 'Failed to delete warehouse.');
            }
        } catch (\Exception $e) {
            error_log("Error deleting warehouse: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
        }

        redirect('/dispatcher/warehouses');
    }

    /**
     * Set warehouse as default
     */
    public function setDefaultWarehouse(string $guid): void
    {
        requireAuth();
        requireRole('dispatcher');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/dispatcher/warehouses');
            return;
        }

        $warehouse = $this->warehouseRepository->findByGuid($guid);
        if (!$warehouse) {
            setFlash('error', 'Warehouse not found.');
            redirect('/dispatcher/warehouses');
            return;
        }

        try {
            $success = $this->warehouseRepository->setAsDefault($warehouse->getId());

            if ($success) {
                setFlash('success', 'Default warehouse updated successfully!');
            } else {
                setFlash('error', 'Failed to set default warehouse.');
            }
        } catch (\Exception $e) {
            error_log("Error setting default warehouse: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
        }

        redirect('/dispatcher/warehouses');
    }

    /**
     * Extract and sanitize filter parameters from request
     *
     * @param array $request GET or POST array
     * @return array Sanitized filters
     */
    private function extractFilters(array $request): array
    {
        $filters = [];

        // Order Number: Trim whitespace, max 50 chars
        if (isset($request['order_number']) && trim($request['order_number']) !== '') {
            $filters['order_number'] = substr(trim($request['order_number']), 0, 50);
        }

        // Customer Name: Trim whitespace, max 191 chars (DB limit)
        if (isset($request['customer_name']) && trim($request['customer_name']) !== '') {
            $filters['customer_name'] = substr(trim($request['customer_name']), 0, 191);
        }

        // Delivery Address: Trim whitespace, max 500 chars
        if (isset($request['delivery_address']) && trim($request['delivery_address']) !== '') {
            $filters['delivery_address'] = substr(trim($request['delivery_address']), 0, 500);
        }

        // Pickup Address: Trim whitespace, max 500 chars
        if (isset($request['pickup_address']) && trim($request['pickup_address']) !== '') {
            $filters['pickup_address'] = substr(trim($request['pickup_address']), 0, 500);
        }

        // Scheduled Pickup Date: Validate YYYY-MM-DD format
        if (isset($request['scheduled_pickup_date']) && trim($request['scheduled_pickup_date']) !== '') {
            $date = trim($request['scheduled_pickup_date']);
            // Validate date format and that it's a real date
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                $timestamp = strtotime($date);
                if ($timestamp !== false) {
                    $filters['scheduled_pickup_date'] = $date;
                }
            }
        }

        // Scheduled Delivery Date: Validate YYYY-MM-DD format
        if (isset($request['scheduled_delivery_date']) && trim($request['scheduled_delivery_date']) !== '') {
            $date = trim($request['scheduled_delivery_date']);
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                $timestamp = strtotime($date);
                if ($timestamp !== false) {
                    $filters['scheduled_delivery_date'] = $date;
                }
            }
        }

        return $filters;
    }
}

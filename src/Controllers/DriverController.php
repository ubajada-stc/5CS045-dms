<?php

namespace App\Controllers;

use App\Config\Database;
use App\Repositories\DriverRepository;
use App\Repositories\OrderRepository;
use App\Repositories\UserRepository;
use App\Repositories\OrderStatusHistoryRepository;
use App\Repositories\NotificationRepository;

class DriverController
{
    private $driverRepository;
    private $orderRepository;
    private $userRepository;
    private $statusHistoryRepository;
    private $notificationRepository;

    public function __construct()
    {
        $db = Database::getInstance()->getConnection();
        $this->driverRepository = new DriverRepository();
        $this->orderRepository = new OrderRepository($db);
        $this->userRepository = new UserRepository($db);
        $this->statusHistoryRepository = new OrderStatusHistoryRepository();
        $this->notificationRepository = new NotificationRepository($db);
    }

    /**
     * Driver dashboard
     */
    public function dashboard(): void
    {
        requireAuth();
        requireRole('driver');

        $userId = getCurrentUserId();
        $driver = $this->driverRepository->findByUserId($userId);

        if (!$driver) {
            setFlash('error', 'Driver profile not found.');
            redirect('/logout');
            return;
        }

        // Get all assigned deliveries
        $allDeliveries = $this->orderRepository->findByDriverId($userId);

        // Organize deliveries by status
        $readyToPickup = [];
        $inProgress = [];
        $readyToDeliver = [];
        $completedToday = [];

        $today = new \DateTime();

        foreach ($allDeliveries as $delivery) {
            switch ($delivery->getStatus()) {
                case 'assigned':
                    $readyToPickup[] = $delivery;
                    break;
                case 'picked_up':
                    $inProgress[] = $delivery;
                    break;
                case 'in_transit':
                    $readyToDeliver[] = $delivery;
                    break;
                case 'delivered':
                    $deliveredDate = new \DateTime($delivery->getUpdatedAt());
                    if ($deliveredDate->format('Y-m-d') === $today->format('Y-m-d')) {
                        $completedToday[] = $delivery;
                    }
                    break;
            }
        }

        view('driver/dashboard', [
            'title' => 'Driver Dashboard',
            'driver' => $driver,
            'readyToPickup' => $readyToPickup,
            'inProgress' => $inProgress,
            'readyToDeliver' => $readyToDeliver,
            'completedToday' => $completedToday,
            'totalDeliveries' => $driver->getTotalDeliveries()
        ]);
    }

    /**
     * View all deliveries
     */
    public function deliveries(): void
    {
        requireAuth();
        requireRole('driver');

        $userId = getCurrentUserId();
        $deliveries = $this->orderRepository->findByDriverId($userId);

        view('driver/deliveries/list', [
            'title' => 'My Deliveries',
            'deliveries' => $deliveries
        ]);
    }

    /**
     * View delivery details
     */
    public function viewDelivery(string $guid): void
    {
        requireAuth();
        requireRole('driver');

        $userId = getCurrentUserId();
        $delivery = $this->orderRepository->findByGuid($guid);

        if (!$delivery || $delivery->getDriverId() !== $userId) {
            setFlash('error', 'Delivery not found.');
            redirect('/deliveries');
            return;
        }

        // Get status history
        $statusHistory = $this->statusHistoryRepository->findByOrderIdWithDetails($delivery->getId());

        view('driver/deliveries/view', [
            'title' => 'Delivery Details',
            'delivery' => $delivery,
            'statusHistory' => $statusHistory
        ]);
    }

    /**
     * Update delivery status
     */
    public function updateDeliveryStatus(string $guid): void
    {
        requireAuth();
        requireRole('driver');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/deliveries');
            return;
        }

        $userId = getCurrentUserId();
        $delivery = $this->orderRepository->findByGuid($guid);

        if (!$delivery || $delivery->getDriverId() !== $userId) {
            setFlash('error', 'Delivery not found.');
            redirect('/deliveries');
            return;
        }

        $newStatus = $_POST['status'] ?? '';
        $notes = trim($_POST['notes'] ?? '');

        // Validate status transition
        $validTransitions = [
            'assigned' => 'picked_up',
            'picked_up' => 'in_transit',
            'in_transit' => 'delivered'
        ];

        $currentStatus = $delivery->getStatus();

        if (!isset($validTransitions[$currentStatus]) || $validTransitions[$currentStatus] !== $newStatus) {
            setFlash('error', 'Invalid status transition.');
            redirect('/deliveries/view/' . $guid);
            return;
        }

        try {
            $updated = $this->orderRepository->updateStatus($delivery->getId(), $newStatus, $userId, $notes);

            if ($updated) {
                // Update driver availability and increment deliveries if delivery completed
                if ($newStatus === 'delivered') {
                    $this->driverRepository->updateAvailability($userId, 'available');

                    // Increment total deliveries for the driver
                    $driver = $this->driverRepository->findByUserId($userId);
                    if ($driver) {
                        $this->driverRepository->incrementDeliveries($driver->getId());
                    }
                }

                // Notify customer about status change
                $statusMessages = [
                    'picked_up' => 'Your order has been picked up by the driver.',
                    'in_transit' => 'Your order is on the way!',
                    'delivered' => 'Your order has been delivered successfully.'
                ];

                $notificationTypes = [
                    'picked_up' => 'order_picked_up',
                    'in_transit' => 'order_in_transit',
                    'delivered' => 'order_delivered'
                ];

                if (isset($statusMessages[$newStatus])) {
                    $this->notificationRepository->notify(
                        $delivery->getCustomerId(),
                        $notificationTypes[$newStatus],
                        'Order Status Updated',
                        $statusMessages[$newStatus],
                        $delivery->getId()
                    );
                }

                setFlash('success', 'Delivery status updated successfully!');
            } else {
                setFlash('error', 'Failed to update delivery status.');
            }
        } catch (\Exception $e) {
            error_log("Error updating delivery status: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
        }

        redirect('/deliveries/view/' . $guid);
    }

    /**
     * Availability management page
     */
    public function availability(): void
    {
        requireAuth();
        requireRole('driver');

        $userId = getCurrentUserId();
        $driver = $this->driverRepository->findByUserId($userId);

        if (!$driver) {
            setFlash('error', 'Driver profile not found.');
            redirect('/dashboard');
            return;
        }

        view('driver/availability', [
            'title' => 'Manage Availability',
            'driver' => $driver
        ]);
    }

    /**
     * Update availability status
     */
    public function updateAvailability(): void
    {
        requireAuth();
        requireRole('driver');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/availability');
            return;
        }

        $userId = getCurrentUserId();
        $status = $_POST['status'] ?? '';

        if (!in_array($status, ['available', 'busy', 'offline'])) {
            setFlash('error', 'Invalid availability status.');
            redirect('/availability');
            return;
        }

        try {
            $updated = $this->driverRepository->updateAvailability($userId, $status);

            if ($updated) {
                setFlash('success', 'Availability updated successfully!');
            } else {
                setFlash('error', 'Failed to update availability.');
            }
        } catch (\Exception $e) {
            error_log("Error updating availability: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
        }

        redirect('/availability');
    }

    /**
     * Update driver location
     */
    public function updateLocation(): void
    {
        requireAuth();
        requireRole('driver');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            return;
        }

        $userId = getCurrentUserId();
        $lat = floatval($_POST['lat'] ?? 0);
        $lng = floatval($_POST['lng'] ?? 0);

        if ($lat === 0.0 || $lng === 0.0) {
            echo json_encode(['success' => false, 'message' => 'Invalid coordinates']);
            return;
        }

        try {
            $updated = $this->driverRepository->updateLocation($userId, $lat, $lng);
            echo json_encode(['success' => $updated]);
        } catch (\Exception $e) {
            error_log("Error updating location: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Server error']);
        }
    }

    /**
     * View driver profile
     */
    public function profile(): void
    {
        requireAuth();
        requireRole('driver');

        $userId = getCurrentUserId();
        $user = $this->userRepository->findById($userId);
        $driver = $this->driverRepository->findByUserId($userId);

        if (!$user || !$driver) {
            setFlash('error', 'Profile not found.');
            redirect('/dashboard');
            return;
        }

        view('driver/profile/view', [
            'title' => 'My Profile',
            'user' => $user,
            'driver' => $driver
        ]);
    }

    /**
     * Edit driver profile
     */
    public function editProfile(): void
    {
        requireAuth();
        requireRole('driver');

        $userId = getCurrentUserId();
        $user = $this->userRepository->findById($userId);
        $driver = $this->driverRepository->findByUserId($userId);

        if (!$user || !$driver) {
            setFlash('error', 'Profile not found.');
            redirect('/dashboard');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullName = trim($_POST['full_name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $vehicleType = trim($_POST['vehicle_type'] ?? '');
            $vehiclePlate = trim($_POST['vehicle_plate'] ?? '');
            $licenseNumber = trim($_POST['license_number'] ?? '');

            $errors = [];

            if (empty($fullName)) {
                $errors[] = 'Full name is required.';
            }

            if (empty($email)) {
                $errors[] = 'Email is required.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid email format.';
            } else {
                $existingUser = $this->userRepository->findByEmail($email);
                if ($existingUser && $existingUser->getId() !== $userId) {
                    $errors[] = 'Email is already taken.';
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
            } else {
                try {
                    $userUpdated = $this->userRepository->updateProfile($userId, $fullName, $email, $phone);
                    $driverUpdated = $this->driverRepository->updateVehicleInfo(
                        $userId,
                        $vehicleType,
                        $vehiclePlate,
                        $licenseNumber
                    );

                    if ($userUpdated && $driverUpdated) {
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

        view('driver/profile/edit', [
            'title' => 'Edit Profile',
            'user' => $user,
            'driver' => $driver
        ]);
    }

    /**
     * Change password
     */
    public function changePassword(): void
    {
        requireAuth();
        requireRole('driver');

        $userId = getCurrentUserId();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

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

        view('driver/profile/change-password', [
            'title' => 'Change Password'
        ]);
    }
}
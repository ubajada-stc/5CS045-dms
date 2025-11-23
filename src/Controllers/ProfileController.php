<?php

namespace App\Controllers;

use App\Config\Database;
use App\Repositories\UserRepository;
use App\Repositories\DriverRepository;

class ProfileController
{
    private $userRepository;
    private $driverRepository;

    public function __construct()
    {
        $db = Database::getInstance()->getConnection();
        $this->userRepository = new UserRepository($db);
        $this->driverRepository = new DriverRepository();
    }

    /**
     * View profile (all roles)
     */
    public function index(): void
    {
        requireAuth();

        $userId = getCurrentUserId();
        $userRole = getCurrentUserRole();
        $user = $this->userRepository->findById($userId);

        if (!$user) {
            setFlash('error', 'User not found.');
            redirect('/dashboard');
            return;
        }

        $driver = null;
        if ($userRole === 'driver') {
            $driver = $this->driverRepository->findByUserId($userId);
        }

        view('profile/view', [
            'title' => 'My Profile',
            'user' => $user,
            'driver' => $driver,
            'role' => $userRole
        ]);
    }

    /**
     * Edit profile form (all roles)
     */
    public function edit(): void
    {
        requireAuth();

        $userId = getCurrentUserId();
        $userRole = getCurrentUserRole();
        $user = $this->userRepository->findById($userId);

        if (!$user) {
            setFlash('error', 'User not found.');
            redirect('/dashboard');
            return;
        }

        $driver = null;
        if ($userRole === 'driver') {
            $driver = $this->driverRepository->findByUserId($userId);
        }

        view('profile/edit', [
            'title' => 'Edit Profile',
            'user' => $user,
            'driver' => $driver,
            'role' => $userRole
        ]);
    }

    /**
     * Update profile (all roles)
     */
    public function update(): void
    {
        requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/profile');
            return;
        }

        $userId = getCurrentUserId();
        $userRole = getCurrentUserRole();

        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        $errors = [];

        // Validate basic info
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

        // For drivers, validate vehicle info
        if ($userRole === 'driver') {
            $vehicleType = trim($_POST['vehicle_type'] ?? '');
            $vehiclePlate = trim($_POST['vehicle_plate'] ?? '');
            $licenseNumber = trim($_POST['license_number'] ?? '');

            if (empty($vehicleType)) {
                $errors[] = 'Vehicle type is required.';
            }

            if (empty($vehiclePlate)) {
                $errors[] = 'Vehicle plate is required.';
            }

            if (empty($licenseNumber)) {
                $errors[] = 'License number is required.';
            }
        }

        if (!empty($errors)) {
            foreach ($errors as $error) {
                setFlash('error', $error);
            }
            redirect('/profile/edit');
            return;
        }

        try {
            $userUpdated = $this->userRepository->updateProfile($userId, $fullName, $email, $phone);

            $driverUpdated = true;
            if ($userRole === 'driver') {
                $driverUpdated = $this->driverRepository->updateVehicleInfo(
                    $userId,
                    $vehicleType,
                    $vehiclePlate,
                    $licenseNumber
                );
            }

            if ($userUpdated && $driverUpdated) {
                // Update session
                $_SESSION['user_name'] = $fullName;
                $_SESSION['user_email'] = $email;

                setFlash('success', 'Profile updated successfully!');
                redirect('/profile');
            } else {
                setFlash('error', 'Failed to update profile.');
                redirect('/profile/edit');
            }
        } catch (\Exception $e) {
            error_log("Error updating profile: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
            redirect('/profile/edit');
        }
    }

    /**
     * Change password form (all roles)
     */
    public function changePasswordForm(): void
    {
        requireAuth();

        view('profile/change-password', [
            'title' => 'Change Password'
        ]);
    }

    /**
     * Change password (all roles)
     */
    public function changePassword(): void
    {
        requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/profile/change-password');
            return;
        }

        $userId = getCurrentUserId();
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $errors = [];

        if (empty($currentPassword)) {
            $errors[] = 'Current password is required.';
        }

        if (empty($newPassword)) {
            $errors[] = 'New password is required.';
        } elseif (strlen($newPassword) < 8) {
            $errors[] = 'New password must be at least 8 characters.';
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
            redirect('/profile/change-password');
            return;
        }

        try {
            $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $updated = $this->userRepository->updatePassword($userId, $passwordHash);

            if ($updated) {
                setFlash('success', 'Password changed successfully!');
                redirect('/profile');
            } else {
                setFlash('error', 'Failed to change password.');
                redirect('/profile/change-password');
            }
        } catch (\Exception $e) {
            error_log("Error changing password: " . $e->getMessage());
            setFlash('error', 'An error occurred. Please try again.');
            redirect('/profile/change-password');
        }
    }
}

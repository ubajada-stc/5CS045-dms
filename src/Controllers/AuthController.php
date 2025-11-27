<?php

namespace App\Controllers;

use App\Config\Database;
use App\Models\User;
use App\Models\Driver;
use App\Repositories\UserRepository;
use App\Repositories\DriverRepository;

class AuthController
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
     * Show login page
     */
    public function showLogin(): void
    {
        // If already logged in, redirect to dashboard
        if (isLoggedIn()) {
            redirect('/dashboard');
        }

        // Render Twig template
        view('auth/login');
    }

    /**
     * Handle login form submission
     */
    public function login(): void
    {
        // Get form data
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';

        // Validate reCAPTCHA
        if (!verifyRecaptcha($recaptchaResponse)) {
            setFlash('error', 'Please complete the reCAPTCHA verification');
            redirect('/login');
        }

        // Validate inputs
        if (empty($email) || empty($password)) {
            setFlash('error', 'Email and password are required');
            redirect('/login');
        }

        // Find user by email
        $user = $this->userRepository->findByEmail($email);

        // Check if user exists and password is correct
        if (!$user || !password_verify($password, $user->getPasswordHash())) {
            setFlash('error', 'Invalid email or password');
            redirect('/login');
        }

        // Check if user is active
        if (!$user->isActive()) {
            setFlash('error', 'Your account is inactive. Please contact support.');
            redirect('/login');
        }

        // Login successful - store user info in session
        $_SESSION['user_id'] = $user->getId();
        $_SESSION['user_guid'] = $user->getGuid();
        $_SESSION['user_email'] = $user->getEmail();
        $_SESSION['user_name'] = $user->getFullName();
        $_SESSION['user_role'] = $user->getRole();

        setFlash('success', 'Welcome back, ' . $user->getFullName() . '!');
        redirect('/dashboard');
    }

    /**
     * Show registration page
     */
    public function showRegister(): void
    {
        // If already logged in, redirect to dashboard
        if (isLoggedIn()) {
            redirect('/dashboard');
        }

        // Render Twig template
        view('auth/register');
    }

    /**
     * Handle registration form submission
     */
    public function register(): void
    {
        // Get form data
        $email = sanitize($_POST['email'] ?? '');
        $fullName = sanitize($_POST['full_name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $role = sanitize($_POST['role'] ?? 'customer');
        $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';

        // Validate reCAPTCHA first
        if (!verifyRecaptcha($recaptchaResponse)) {
            setFlash('error', 'Please complete the reCAPTCHA verification');
            redirect('/register');
        }

        // Validate inputs
        $errors = [];

        if (empty($email)) {
            $errors[] = 'Email is required';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format';
        }

        if (empty($fullName)) {
            $errors[] = 'Full name is required';
        }

        if (empty($phone)) {
            $errors[] = 'Phone number is required';
        }

        if (empty($password)) {
            $errors[] = 'Password is required';
        } elseif (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters';
        }

        if ($password !== $confirmPassword) {
            $errors[] = 'Passwords do not match';
        }

        // Check if email already exists
        if ($this->userRepository->emailExists($email)) {
            $errors[] = 'Email already registered';
        }

        // Validate role
        if (!in_array($role, ['customer', 'driver', 'dispatcher'])) {
            $errors[] = 'Invalid role selected';
        }

        // If validation fails, redirect back with errors
        if (!empty($errors)) {
            setFlash('error', implode('<br>', $errors));
            redirect('/register');
        }

        // Create user object
        $user = User::create(
            $email,
            $fullName,
            $phone,
            $role,
            password_hash($password, PASSWORD_DEFAULT)
        );

        // Save to database
        $createdUser = $this->userRepository->create($user);

        if ($createdUser) {
            // If role is driver, create driver profile with default/placeholder values
            if ($role === 'driver') {
                $driver = Driver::create(
                    $createdUser->getId(),
                    'Not specified',  // Default vehicle type
                    'Not specified',  // Default vehicle plate
                    'Not specified'   // Default license number
                );

                $createdDriver = $this->driverRepository->create($driver);

                if (!$createdDriver) {
                    error_log("Failed to create driver profile for user ID: " . $createdUser->getId());
                    setFlash('error', 'Registration failed. Please contact support.');
                    redirect('/register');
                    return;
                }
            }

            // Auto-login after registration
            $_SESSION['user_id'] = $createdUser->getId();
            $_SESSION['user_guid'] = $createdUser->getGuid();
            $_SESSION['user_email'] = $createdUser->getEmail();
            $_SESSION['user_name'] = $createdUser->getFullName();
            $_SESSION['user_role'] = $createdUser->getRole();

            setFlash('success', 'Registration successful! Welcome, ' . $createdUser->getFullName());
            redirect('/dashboard');
        } else {
            setFlash('error', 'Registration failed. Please try again.');
            redirect('/register');
        }
    }

    /**
     * Handle logout
     */
    public function logout(): void
    {
        // Set flash message before destroying session
        setFlash('success', 'You have been logged out successfully');

        // Clear all session data except flash messages
        $flash = $_SESSION['flash'] ?? null;
        session_destroy();

        // Restart session and restore flash message
        session_start();
        if ($flash) {
            $_SESSION['flash'] = $flash;
        }

        redirect('/login');
    }

}
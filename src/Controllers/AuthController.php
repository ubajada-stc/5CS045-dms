<?php

namespace App\Controllers;

use App\Models\User;
use App\Repositories\UserRepository;

class AuthController
{
    private $userRepository;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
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

        // For now, show a simple HTML form
        $this->renderLoginPage();
    }

    /**
     * Handle login form submission
     */
    public function login(): void
    {
        // Get form data
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validate inputs
        if (empty($email) || empty($password)) {
            setFlashMessage('error', 'Email and password are required');
            redirect('/login');
        }

        // Find user by email
        $user = $this->userRepository->findByEmail($email);

        // Check if user exists and password is correct
        if (!$user || !password_verify($password, $user->getPasswordHash())) {
            setFlashMessage('error', 'Invalid email or password');
            redirect('/login');
        }

        // Check if user is active
        if (!$user->isActive()) {
            setFlashMessage('error', 'Your account is inactive. Please contact support.');
            redirect('/login');
        }

        // Login successful - store user info in session
        $_SESSION['user_id'] = $user->getId();
        $_SESSION['user_guid'] = $user->getGuid();
        $_SESSION['user_email'] = $user->getEmail();
        $_SESSION['user_name'] = $user->getFullName();
        $_SESSION['user_role'] = $user->getRole();

        setFlashMessage('success', 'Welcome back, ' . $user->getFullName() . '!');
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

        $this->renderRegisterPage();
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
            setFlashMessage('error', implode('<br>', $errors));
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
            // Auto-login after registration
            $_SESSION['user_id'] = $createdUser->getId();
            $_SESSION['user_guid'] = $createdUser->getGuid();
            $_SESSION['user_email'] = $createdUser->getEmail();
            $_SESSION['user_name'] = $createdUser->getFullName();
            $_SESSION['user_role'] = $createdUser->getRole();

            setFlashMessage('success', 'Registration successful! Welcome, ' . $createdUser->getFullName());
            redirect('/dashboard');
        } else {
            setFlashMessage('error', 'Registration failed. Please try again.');
            redirect('/register');
        }
    }

    /**
     * Handle logout
     */
    public function logout(): void
    {
        // Clear all session data
        session_destroy();
        
        setFlashMessage('success', 'You have been logged out successfully');
        redirect('/login');
    }

    /**
     * Render simple login page (temporary - will use Twig later)
     */
    private function renderLoginPage(): void
    {
        $flash = getFlashMessage();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Login - DMS</title>
            <style>
                body { font-family: Arial, sans-serif; max-width: 400px; margin: 50px auto; padding: 20px; }
                .form-group { margin-bottom: 15px; }
                label { display: block; margin-bottom: 5px; font-weight: bold; }
                input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
                button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
                button:hover { background: #0056b3; }
                .flash { padding: 10px; margin-bottom: 20px; border-radius: 4px; }
                .flash.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
                .flash.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
                .links { text-align: center; margin-top: 15px; }
                .links a { color: #007bff; text-decoration: none; }
            </style>
        </head>
        <body>
            <h1>Login</h1>
            
            <?php if ($flash): ?>
                <div class="flash <?= $flash['type'] ?>">
                    <?= $flash['message'] ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/login">
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" required>
                </div>
                
                <button type="submit">Login</button>
            </form>

            <div class="links">
                <p>Don't have an account? <a href="/register">Register here</a></p>
                <p><a href="/">Back to Home</a></p>
            </div>
        </body>
        </html>
        <?php
    }

    /**
     * Render simple register page (temporary - will use Twig later)
     */
    private function renderRegisterPage(): void
    {
        $flash = getFlashMessage();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Register - DMS</title>
            <style>
                body { font-family: Arial, sans-serif; max-width: 400px; margin: 50px auto; padding: 20px; }
                .form-group { margin-bottom: 15px; }
                label { display: block; margin-bottom: 5px; font-weight: bold; }
                input, select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
                button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
                button:hover { background: #218838; }
                .flash { padding: 10px; margin-bottom: 20px; border-radius: 4px; }
                .flash.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
                .flash.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
                .links { text-align: center; margin-top: 15px; }
                .links a { color: #007bff; text-decoration: none; }
            </style>
        </head>
        <body>
            <h1>Register</h1>
            
            <?php if ($flash): ?>
                <div class="flash <?= $flash['type'] ?>">
                    <?= $flash['message'] ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/register">
                <div class="form-group">
                    <label>Full Name:</label>
                    <input type="text" name="full_name" required>
                </div>

                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>Phone:</label>
                    <input type="tel" name="phone" required>
                </div>

                <div class="form-group">
                    <label>Role:</label>
                    <select name="role" required>
                        <option value="customer">Customer</option>
                        <option value="driver">Driver</option>
                        <option value="dispatcher">Dispatcher</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" required minlength="8">
                </div>

                <div class="form-group">
                    <label>Confirm Password:</label>
                    <input type="password" name="confirm_password" required minlength="8">
                </div>
                
                <button type="submit">Register</button>
            </form>

            <div class="links">
                <p>Already have an account? <a href="/login">Login here</a></p>
                <p><a href="/">Back to Home</a></p>
            </div>
        </body>
        </html>
        <?php
    }
}
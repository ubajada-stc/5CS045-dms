<?php

namespace App\Controllers;

class DashboardController
{
    public function index(): void
    {
        // Check if user is logged in
        if (!isLoggedIn()) {
            redirect('/login');
        }

        $userRole = getCurrentUserRole();

        // Route to appropriate dashboard based on role
        switch ($userRole) {
            case 'customer':
                $this->customerDashboard();
                break;
            
            case 'driver':
                $this->driverDashboard();
                break;
            
            case 'dispatcher':
                $this->dispatcherDashboard();
                break;
            
            default:
                echo "<h1>Error</h1>";
                echo "<p>Invalid user role</p>";
                echo "<a href='/logout'>Logout</a>";
        }
    }

    /**
     * Customer Dashboard
     */
    private function customerDashboard(): void
    {
        $userName = $_SESSION['user_name'];
        $flash = getFlashMessage();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Customer Dashboard - DMS</title>
            <style>
                body { font-family: Arial, sans-serif; max-width: 1200px; margin: 0 auto; padding: 20px; }
                .header { background: #007bff; color: white; padding: 20px; margin: -20px -20px 20px -20px; }
                .header h1 { margin: 0; }
                .header p { margin: 5px 0 0 0; }
                .nav { background: #f8f9fa; padding: 15px; margin-bottom: 20px; border-radius: 4px; }
                .nav a { margin-right: 15px; color: #007bff; text-decoration: none; }
                .nav a:hover { text-decoration: underline; }
                .card { background: white; border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; border-radius: 4px; }
                .card h2 { margin-top: 0; color: #333; }
                .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; }
                .btn:hover { background: #0056b3; }
                .btn-success { background: #28a745; }
                .btn-success:hover { background: #218838; }
                .flash { padding: 10px; margin-bottom: 20px; border-radius: 4px; }
                .flash.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
                .flash.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
                .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 20px; }
                .stat-card { background: #f8f9fa; padding: 15px; border-radius: 4px; text-align: center; }
                .stat-card h3 { margin: 0; font-size: 32px; color: #007bff; }
                .stat-card p { margin: 5px 0 0 0; color: #666; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>Customer Dashboard</h1>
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
                    <h3>0</h3>
                    <p>Active Orders</p>
                </div>
                <div class="stat-card">
                    <h3>0</h3>
                    <p>Pending Orders</p>
                </div>
                <div class="stat-card">
                    <h3>0</h3>
                    <p>Completed Orders</p>
                </div>
            </div>

            <div class="card">
                <h2>Quick Actions</h2>
                <p>Get started by creating your first delivery order.</p>
                <a href="/customer/orders/create" class="btn btn-success">Create New Order</a>
            </div>

            <div class="card">
                <h2>Recent Orders</h2>
                <p>You don't have any orders yet. Create your first order to get started!</p>
            </div>
        </body>
        </html>
        <?php
    }

    /**
     * Driver Dashboard
     */
    private function driverDashboard(): void
    {
        $userName = $_SESSION['user_name'];
        $flash = getFlashMessage();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Driver Dashboard - DMS</title>
            <style>
                body { font-family: Arial, sans-serif; max-width: 1200px; margin: 0 auto; padding: 20px; }
                .header { background: #28a745; color: white; padding: 20px; margin: -20px -20px 20px -20px; }
                .header h1 { margin: 0; }
                .header p { margin: 5px 0 0 0; }
                .nav { background: #f8f9fa; padding: 15px; margin-bottom: 20px; border-radius: 4px; }
                .nav a { margin-right: 15px; color: #28a745; text-decoration: none; }
                .nav a:hover { text-decoration: underline; }
                .card { background: white; border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; border-radius: 4px; }
                .card h2 { margin-top: 0; color: #333; }
                .flash { padding: 10px; margin-bottom: 20px; border-radius: 4px; }
                .flash.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
                .flash.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
                .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 20px; }
                .stat-card { background: #f8f9fa; padding: 15px; border-radius: 4px; text-align: center; }
                .stat-card h3 { margin: 0; font-size: 32px; color: #28a745; }
                .stat-card p { margin: 5px 0 0 0; color: #666; }
                .status { display: inline-block; padding: 5px 10px; background: #ffc107; color: #000; border-radius: 4px; font-weight: bold; }
                .status.available { background: #28a745; color: white; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>Driver Dashboard</h1>
                <p>Welcome, <?= htmlspecialchars($userName) ?>!</p>
            </div>

            <?php if ($flash): ?>
                <div class="flash <?= $flash['type'] ?>">
                    <?= $flash['message'] ?>
                </div>
            <?php endif; ?>

            <div class="nav">
                <a href="/dashboard">Dashboard</a>
                <a href="/driver/deliveries">My Deliveries</a>
                <a href="/driver/history">Delivery History</a>
                <a href="/logout">Logout</a>
            </div>

            <div class="card">
                <h2>Current Status</h2>
                <p>Your availability: <span class="status">Offline</span></p>
                <p><em>Note: Availability status management coming soon</em></p>
            </div>

            <div class="stats">
                <div class="stat-card">
                    <h3>0</h3>
                    <p>Active Deliveries</p>
                </div>
                <div class="stat-card">
                    <h3>0</h3>
                    <p>Today's Deliveries</p>
                </div>
                <div class="stat-card">
                    <h3>0</h3>
                    <p>Total Deliveries</p>
                </div>
                <div class="stat-card">
                    <h3>0.00</h3>
                    <p>Rating</p>
                </div>
            </div>

            <div class="card">
                <h2>Assigned Deliveries</h2>
                <p>You don't have any assigned deliveries at the moment.</p>
            </div>
        </body>
        </html>
        <?php
    }

    /**
     * Dispatcher Dashboard
     */
    private function dispatcherDashboard(): void
    {
        $userName = $_SESSION['user_name'];
        $flash = getFlashMessage();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Dispatcher Dashboard - DMS</title>
            <style>
                body { font-family: Arial, sans-serif; max-width: 1200px; margin: 0 auto; padding: 20px; }
                .header { background: #6c757d; color: white; padding: 20px; margin: -20px -20px 20px -20px; }
                .header h1 { margin: 0; }
                .header p { margin: 5px 0 0 0; }
                .nav { background: #f8f9fa; padding: 15px; margin-bottom: 20px; border-radius: 4px; }
                .nav a { margin-right: 15px; color: #6c757d; text-decoration: none; }
                .nav a:hover { text-decoration: underline; }
                .card { background: white; border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; border-radius: 4px; }
                .card h2 { margin-top: 0; color: #333; }
                .btn { display: inline-block; padding: 10px 20px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px; }
                .btn:hover { background: #5a6268; }
                .flash { padding: 10px; margin-bottom: 20px; border-radius: 4px; }
                .flash.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
                .flash.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
                .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 20px; }
                .stat-card { background: #f8f9fa; padding: 15px; border-radius: 4px; text-align: center; }
                .stat-card h3 { margin: 0; font-size: 32px; color: #6c757d; }
                .stat-card p { margin: 5px 0 0 0; color: #666; }
                .stat-card.pending h3 { color: #ffc107; }
                .stat-card.active h3 { color: #007bff; }
                .stat-card.completed h3 { color: #28a745; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>Dispatcher Dashboard</h1>
                <p>Welcome, <?= htmlspecialchars($userName) ?>!</p>
            </div>

            <?php if ($flash): ?>
                <div class="flash <?= $flash['type'] ?>">
                    <?= $flash['message'] ?>
                </div>
            <?php endif; ?>

            <div class="nav">
                <a href="/dashboard">Dashboard</a>
                <a href="/dispatcher/orders/pending">Pending Orders</a>
                <a href="/dispatcher/orders">All Orders</a>
                <a href="/dispatcher/drivers">Drivers</a>
                <a href="/logout">Logout</a>
            </div>

            <div class="stats">
                <div class="stat-card pending">
                    <h3>0</h3>
                    <p>Pending Orders</p>
                </div>
                <div class="stat-card active">
                    <h3>0</h3>
                    <p>Active Deliveries</p>
                </div>
                <div class="stat-card completed">
                    <h3>0</h3>
                    <p>Completed Today</p>
                </div>
                <div class="stat-card">
                    <h3>0</h3>
                    <p>Available Drivers</p>
                </div>
            </div>

            <div class="card">
                <h2>Pending Orders Requiring Assignment</h2>
                <p>No pending orders at the moment.</p>
                <a href="/dispatcher/orders/pending" class="btn">View All Pending Orders</a>
            </div>

            <div class="card">
                <h2>Active Deliveries</h2>
                <p>No active deliveries at the moment.</p>
            </div>

            <div class="card">
                <h2>Driver Status</h2>
                <p>All drivers are currently offline.</p>
            </div>
        </body>
        </html>
        <?php
    }
}
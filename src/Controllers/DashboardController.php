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
        // Redirect to CustomerController dashboard
        $customerController = new CustomerController();
        $customerController->dashboard();
    }

    /**
     * Driver Dashboard
     */
    private function driverDashboard(): void
    {
        // Redirect to DriverController dashboard
        $driverController = new DriverController();
        $driverController->dashboard();
    }

    /**
     * Dispatcher Dashboard
     */
    private function dispatcherDashboard(): void
    {
        // Redirect to DispatcherController dashboard
        $dispatcherController = new DispatcherController();
        $dispatcherController->dashboard();
    }
}
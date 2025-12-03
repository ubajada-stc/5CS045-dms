<?php

namespace App;

use FastRoute\Dispatcher;
use FastRoute\RouteCollector;
use function FastRoute\simpleDispatcher;

class Router
{
    private $dispatcher;

    public function __construct()
    {
        $this->dispatcher = simpleDispatcher(function(RouteCollector $r) {
            $this->defineRoutes($r);
        });
    }

    /**
     * Define all application routes
     */
    private function defineRoutes(RouteCollector $r): void
    {
        // Home route
        $r->addRoute('GET', '/', ['App\Controllers\HomeController', 'index']);

        // Authentication routes
        $r->addRoute('GET', '/login', ['App\Controllers\AuthController', 'showLogin']);
        $r->addRoute('POST', '/login', ['App\Controllers\AuthController', 'login']);
        $r->addRoute('GET', '/register', ['App\Controllers\AuthController', 'showRegister']);
        $r->addRoute('POST', '/register', ['App\Controllers\AuthController', 'register']);
        $r->addRoute('GET', '/logout', ['App\Controllers\AuthController', 'logout']);

        // Dashboard routes (we'll add middleware later)
        $r->addRoute('GET', '/dashboard', ['App\Controllers\DashboardController', 'index']);

        // Customer Order Routes
        $r->addRoute('GET', '/orders', ['App\Controllers\CustomerController', 'orders']);
        $r->addRoute('GET', '/orders/create', ['App\Controllers\CustomerController', 'createOrderForm']);
        $r->addRoute('POST', '/orders/create', ['App\Controllers\CustomerController', 'createOrder']);
        $r->addRoute('GET', '/orders/view/{guid}', ['App\Controllers\CustomerController', 'viewOrder']);
        $r->addRoute('POST', '/orders/cancel/{guid}', ['App\Controllers\CustomerController', 'cancelOrder']);

        // Customer Address Routes
        $r->addRoute('GET', '/addresses', ['App\Controllers\CustomerController', 'listAddresses']);
        $r->addRoute('GET', '/addresses/create', ['App\Controllers\CustomerController', 'createAddressForm']);
        $r->addRoute('POST', '/addresses/create', ['App\Controllers\CustomerController', 'createAddress']);
        $r->addRoute('GET', '/addresses/edit/{guid}', ['App\Controllers\CustomerController', 'editAddressForm']);
        $r->addRoute('POST', '/addresses/edit/{guid}', ['App\Controllers\CustomerController', 'updateAddress']);
        $r->addRoute('POST', '/addresses/delete/{guid}', ['App\Controllers\CustomerController', 'deleteAddress']);
        $r->addRoute('POST', '/addresses/set-default/{guid}', ['App\Controllers\CustomerController', 'setDefaultAddress']);

        // Profile routes (shared - will route based on role)
        $r->addRoute('GET', '/profile', ['App\Controllers\ProfileController', 'index']);
        $r->addRoute('GET', '/profile/edit', ['App\Controllers\ProfileController', 'edit']);
        $r->addRoute('POST', '/profile/edit', ['App\Controllers\ProfileController', 'update']);
        $r->addRoute('GET', '/profile/change-password', ['App\Controllers\ProfileController', 'changePasswordForm']);
        $r->addRoute('POST', '/profile/change-password', ['App\Controllers\ProfileController', 'changePassword']);

        // Driver routes
        $r->addRoute('GET', '/deliveries', ['App\Controllers\DriverController', 'deliveries']);
        $r->addRoute('GET', '/deliveries/view/{guid}', ['App\Controllers\DriverController', 'viewDelivery']);
        $r->addRoute('POST', '/deliveries/update-status/{guid}', ['App\Controllers\DriverController', 'updateDeliveryStatus']);
        $r->addRoute('GET', '/availability', ['App\Controllers\DriverController', 'availability']);
        $r->addRoute('POST', '/availability/update', ['App\Controllers\DriverController', 'updateAvailability']);
        $r->addRoute('POST', '/location/update', ['App\Controllers\DriverController', 'updateLocation']);

        // Dispatcher routes
        $r->addRoute('GET', '/dispatcher/orders', ['App\Controllers\DispatcherController', 'orders']);
        $r->addRoute('GET', '/dispatcher/orders/pending', ['App\Controllers\DispatcherController', 'pendingOrders']);
        $r->addRoute('GET', '/dispatcher/orders/view/{guid}', ['App\Controllers\DispatcherController', 'viewOrder']);
        $r->addRoute('POST', '/dispatcher/orders/assign/{guid}', ['App\Controllers\DispatcherController', 'assignDriver']);
        $r->addRoute('POST', '/dispatcher/orders/cancel/{guid}', ['App\Controllers\DispatcherController', 'cancelOrder']);

        // Dispatcher - Driver Management
        $r->addRoute('GET', '/dispatcher/drivers', ['App\Controllers\DispatcherController', 'drivers']);
        $r->addRoute('GET', '/dispatcher/drivers/view/{userGuid}', ['App\Controllers\DispatcherController', 'viewDriver']);
        $r->addRoute('GET', '/dispatcher/drivers/create', ['App\Controllers\DispatcherController', 'createDriverForm']);
        $r->addRoute('POST', '/dispatcher/drivers/create', ['App\Controllers\DispatcherController', 'createDriver']);
        $r->addRoute('GET', '/dispatcher/drivers/edit/{userGuid}', ['App\Controllers\DispatcherController', 'editDriverForm']);
        $r->addRoute('POST', '/dispatcher/drivers/edit/{userGuid}', ['App\Controllers\DispatcherController', 'updateDriver']);
        $r->addRoute('POST', '/dispatcher/drivers/delete/{userGuid}', ['App\Controllers\DispatcherController', 'deleteDriver']);
        $r->addRoute('GET', '/dispatcher/drivers/change-password/{userGuid}', ['App\Controllers\DispatcherController', 'changeDriverPasswordForm']);
        $r->addRoute('POST', '/dispatcher/drivers/change-password/{userGuid}', ['App\Controllers\DispatcherController', 'changeDriverPassword']);

        // Dispatcher - Customer Management
        $r->addRoute('GET', '/dispatcher/customers', ['App\Controllers\DispatcherController', 'customers']);
        $r->addRoute('GET', '/dispatcher/customers/view/{userGuid}', ['App\Controllers\DispatcherController', 'viewCustomer']);
        $r->addRoute('GET', '/dispatcher/customers/create', ['App\Controllers\DispatcherController', 'createCustomerForm']);
        $r->addRoute('POST', '/dispatcher/customers/create', ['App\Controllers\DispatcherController', 'createCustomer']);
        $r->addRoute('GET', '/dispatcher/customers/edit/{userGuid}', ['App\Controllers\DispatcherController', 'editCustomerForm']);
        $r->addRoute('POST', '/dispatcher/customers/edit/{userGuid}', ['App\Controllers\DispatcherController', 'updateCustomer']);
        $r->addRoute('POST', '/dispatcher/customers/delete/{userGuid}', ['App\Controllers\DispatcherController', 'deleteCustomer']);
        $r->addRoute('GET', '/dispatcher/customers/change-password/{userGuid}', ['App\Controllers\DispatcherController', 'changeCustomerPasswordForm']);
        $r->addRoute('POST', '/dispatcher/customers/change-password/{userGuid}', ['App\Controllers\DispatcherController', 'changeCustomerPassword']);

        // Dispatcher - Warehouse Settings Management
        $r->addRoute('GET', '/dispatcher/warehouses', ['App\Controllers\DispatcherController', 'warehouses']);
        $r->addRoute('GET', '/dispatcher/warehouses/create', ['App\Controllers\DispatcherController', 'createWarehouseForm']);
        $r->addRoute('POST', '/dispatcher/warehouses/create', ['App\Controllers\DispatcherController', 'createWarehouse']);
        $r->addRoute('GET', '/dispatcher/warehouses/edit/{guid}', ['App\Controllers\DispatcherController', 'editWarehouseForm']);
        $r->addRoute('POST', '/dispatcher/warehouses/edit/{guid}', ['App\Controllers\DispatcherController', 'updateWarehouse']);
        $r->addRoute('POST', '/dispatcher/warehouses/delete/{guid}', ['App\Controllers\DispatcherController', 'deleteWarehouse']);
        $r->addRoute('POST', '/dispatcher/warehouses/set-default/{guid}', ['App\Controllers\DispatcherController', 'setDefaultWarehouse']);

        // Notification API routes
        $r->addRoute('GET', '/notifications/unread', ['App\Controllers\NotificationController', 'getUnread']);
        $r->addRoute('POST', '/notifications/mark-read/{guid}', ['App\Controllers\NotificationController', 'markAsRead']);
        $r->addRoute('POST', '/notifications/mark-all-read', ['App\Controllers\NotificationController', 'markAllAsRead']);
    }

    /**
     * Dispatch the current request
     */
    public function dispatch(): void
    {
        // Get HTTP method
        $httpMethod = $_SERVER['REQUEST_METHOD'];

        // Get URI
        $uri = $_SERVER['REQUEST_URI'];

        // Strip query string (?foo=bar) and decode URI
        if (false !== $pos = strpos($uri, '?')) {
            $uri = substr($uri, 0, $pos);
        }
        $uri = rawurldecode($uri);

        // Remove /dms prefix if present (for WAMP subdirectory installations)
        if (strpos($uri, '/dms') === 0) {
            $uri = substr($uri, 4); // Remove '/dms'
            if (empty($uri)) {
                $uri = '/'; // If URI becomes empty, set it to root
            }
        }

        // Debug logging in development
        if ($_ENV['APP_ENV'] === 'development') {
            error_log("Router Debug - Method: $httpMethod, URI: $uri");
        }

        // Dispatch the route
        $routeInfo = $this->dispatcher->dispatch($httpMethod, $uri);
        
        switch ($routeInfo[0]) {
            case Dispatcher::NOT_FOUND:
                // Route not found
                $this->handleNotFound();
                break;
                
            case Dispatcher::METHOD_NOT_ALLOWED:
                // Method not allowed
                $this->handleMethodNotAllowed();
                break;
                
            case Dispatcher::FOUND:
                // Route found - extract handler and vars
                $handler = $routeInfo[1];
                $vars = $routeInfo[2];
                
                // Call the controller method
                $this->callController($handler, $vars);
                break;
        }
    }

    /**
     * Call the controller method
     */
    private function callController(array $handler, array $vars): void
    {
        [$controllerClass, $method] = $handler;
        
        // Check if controller exists
        if (!class_exists($controllerClass)) {
            die("Controller not found: $controllerClass");
        }
        
        // Create controller instance
        $controller = new $controllerClass();
        
        // Check if method exists
        if (!method_exists($controller, $method)) {
            die("Method not found: $controllerClass::$method");
        }
        
        // Call the method with route parameters
        call_user_func_array([$controller, $method], $vars);
    }

    /**
     * Handle 404 Not Found
     */
    private function handleNotFound(): void
    {
        http_response_code(404);
        echo "<h1>404 - Page Not Found</h1>";
        echo "<p>The page you are looking for does not exist.</p>";

        // Debug information in development
        if ($_ENV['APP_ENV'] === 'development') {
            echo "<hr>";
            echo "<h2>Debug Information:</h2>";
            echo "<p><strong>Requested URI:</strong> " . htmlspecialchars($_SERVER['REQUEST_URI']) . "</p>";
            echo "<p><strong>Request Method:</strong> " . htmlspecialchars($_SERVER['REQUEST_METHOD']) . "</p>";
            echo "<p><strong>Script Name:</strong> " . htmlspecialchars($_SERVER['SCRIPT_NAME']) . "</p>";
            echo "<p><strong>Document Root:</strong> " . htmlspecialchars($_SERVER['DOCUMENT_ROOT']) . "</p>";
        }

        echo "<a href='/'>Go to Home</a>";
    }

    /**
     * Handle 405 Method Not Allowed
     */
    private function handleMethodNotAllowed(): void
    {
        http_response_code(405);
        echo "<h1>405 - Method Not Allowed</h1>";
        echo "<p>The HTTP method is not allowed for this route.</p>";
        echo "<a href='/'>Go to Home</a>";
    }
}
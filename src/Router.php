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
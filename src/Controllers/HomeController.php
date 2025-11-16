<?php

namespace App\Controllers;

class HomeController
{
    public function index(): void
    {
        echo "<h1>Welcome to Delivery Management System</h1>";
        echo "<p>The application is working!</p>";
        echo "<ul>";
        echo "<li><a href='/login'>Login</a></li>";
        echo "<li><a href='/register'>Register</a></li>";
        echo "</ul>";
    }
}
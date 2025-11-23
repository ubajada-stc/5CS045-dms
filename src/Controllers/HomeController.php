<?php

namespace App\Controllers;

class HomeController
{
    public function index(): void
    {
        // Check if user is already logged in
        if (isLoggedIn()) {
            redirect('/dashboard');
            return;
        }

        view('home/index', [
            'title' => 'Welcome - DMS'
        ]);
    }
}
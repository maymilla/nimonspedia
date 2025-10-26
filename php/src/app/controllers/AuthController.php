<?php
// filepath: php/src/app/controllers/AuthController.php

class AuthController extends BaseController {
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            // Render login form with layout
            $this->render('auth/login', [
                'title' => 'Login - Nimonspedia',
                'hideNavbar' => true  // Don't show navbar on login page
            ]);
        } else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle login POST request
            $this->handleLogin();
        }
    }
    
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            // Render register form with layout
            $this->render('auth/register', [
                'title' => 'Register - Nimonspedia',
                'hideNavbar' => true  // Don't show navbar on register page
            ]);
        } else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle register POST request
            $this->handleRegister();
        }
    }
    
    private function handleLogin() {
        // TODO: Implement login logic
        echo "Login POST handler - TODO";
    }
    
    private function handleRegister() {
        // TODO: Implement register logic
        echo "Register POST handler - TODO";
    }
    
    public function logout() {
        // TODO: Implement logout logic
        session_destroy();
        $this->redirect('/login');
    }
}
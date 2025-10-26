<?php
// filepath: php/src/app/controllers/AuthController.php

class AuthController extends BaseController {
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {


            $stmt = $this->db->query('SELECT * FROM "User"');
            $userdata = $stmt->fetchAll();
            print_r($userdata);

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


            $stmt = $this->db->query('SELECT * FROM "User"');
            $userdata = $stmt->fetchAll();

            $this->render('auth/register', [
                'title' => 'Register - Nimonspedia',
                'hideNavbar' => true,  // Don't show navbar on register page
                'users' => $userdata
            ]);
        } else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle register POST request
            $this->handleRegister();
        }
    }
    
    private function handleLogin() {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];


        // cek apakah user ada 
        $stmt = $this->db->query(
            'SELECT * FROM "User" WHERE name = ?',
            [$username]
        );
        
        if ($stmt->rowCount() > 0) {

            // user ada, cek apakah password dan email benar
            $user = $stmt->fetch();

            if (isset($user) && password_verify($_POST['password'], $user['password']) && $email === $user['email']) {
                
                // set session
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'BUYER') {
                    $this->redirect('/products');
                } else { // seller
                    $this->redirect('/dashboard');
                }
            } else {
                // Invalid password or email
                $this->render('auth/login', [
                    'error' => 'Invalid email or password',
                    'title' => 'Login - Nimonspedia',
                    'hideNavbar' => true
                ]);
            }

            
        } else {
            // User not found
            $this->render('auth/login', [
                'error' => 'Invalid username',
                'title' => 'Login - Nimonspedia',
                'hideNavbar' => true
            ]);
        }
    }
    
    private function handleRegister() {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = $_POST['role'];
        $address = $_POST['address'];


        $stmt = $this->db->query(
            'INSERT INTO "User" (email, password, role, name, address) VALUES (?,?,?,?,?)',
            [$email, $password, $role, $username, $address]
        );

        
        // redirect ke login page 
        header("Location: /login");
        exit;
    }
    
    public function logout() {
        // TODO: Implement logout logic
        session_start();
        session_destroy();

        // Cek apakah request via AJAX (bisa menggunakan header X-Requested-With)
        $isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        if ($isAjax) {
            // Kirim response JSON
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'success',
                'message' => 'Logout berhasil'
            ]);
        } else {
            // Jika bukan AJAX, redirect biasa
            $this->redirect('/login');
        }
    }
}
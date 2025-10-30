<?php

class AuthController extends BaseController {
    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new UserModel();  // Inisialisasi UserModel
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            // Handle login GET request
            $this->render('auth/login', [
                'title' => 'Login - Nimonspedia',
                'hideNavbar' => true  
            ]);

        } else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle login POST request
            $this->handleLogin();
        }
    }
    
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            // Handle register GET request
            $this->render('auth/register', [
                'title' => 'Register - Nimonspedia',
                'hideNavbar' => true
            ]);
        } else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle register POST request
            $this->handleRegister();
        }
    }
    
    private function handleLogin() {

        // ambil data dari form POST
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];


        // cek apakah user ada         
        if (!$this->userModel->isUsernameExists($username)) {
            $this->render('auth/login', [
                'notification' => 'Username tidak valid',
                'notification_type' => 'error',
                'title' => 'Login - Nimonspedia',
                'hideNavbar' => true
            ]);
            exit();
        }

        // ambil data user dari model
        $user = $this->userModel->getUserByUsername($username);
        $username = $user['name'];
        $realPassword = $user['password'];
        $realEmail = $user['email'];
        $userid = $user['user_id'];
        $role = $user['role'];
        
        // cek apakah password dan email benar
        if (!isset($user) || !password_verify($password, $realPassword) || $email !== $realEmail) {
            $this->render('auth/login', [
                'notification' => 'Email atau password tidak valid',
                'notification_type' => 'error',
                'title' => 'Login - Nimonspedia',
                'hideNavbar' => true
            ]);
        }

        // ambil path avatar seller jika ada
        $avatarPath = $this->userModel->getAvatarPathByUserId($userid) ?? "/public/assets/default-avatar.webp";


        // set session dan redirect 
        if ($role === 'BUYER') {
            $this->setSession($userid, $username, $role, $avatarPath, $password);
            $this->render('components/productDiscovery', [
                'notification' => 'Login successful! Welcome to Nimonspedia',
                'notification_type' => 'success'
            ]);               
        } else { // seller
            $this->setSession($userid, $username, $role, $avatarPath);
            $this->render('components/dashboard', [
                'notification' => 'Login successful! Welcome to Nimonspedia',
                'notification_type' => 'success',
                'hideNavbar' => false
            ]);
        }

    }
    
    private function handleRegister() {

        // ambil data dari form POST
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = $_POST['role'];
        $address = $_POST['address'];
        $avatar = $_FILES['avatar'] ?? null;
        $store_name = $_POST['store_name'] ?? null;
        $store_description = $_POST['store_description'] ?? null;

        // cek apakah email atau username sudah terdaftar
        if ($this->userModel->isUsernameExists($username) || $this->userModel->isEmailExists($email)) {
            $this->render('auth/register', [
                'notification' => 'Email or username already registered',
                'notification_type' => 'error',
                'title' => 'Register - Nimonspedia',
                'hideNavbar' => true
            ]);
            exit();
        }

        // simpan ke database dan ambil user id nya
        $user_id = $this->userModel->addUser($email, $password, $role, $username, $address);

        // handle data khusus seller 
        if ($role === 'SELLER') {

            $targetDir = "public/upload/";
            if (isset($avatar) && $avatar['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $avatar['tmp_name'];
                $fileName = $avatar['name'];
                $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
                $newFileName = $username . '_avatar.' . $fileExtension;
    
                $destPath = $targetDir . $newFileName;
    
                if (!move_uploaded_file($fileTmpPath, $destPath)) {
                    // echo "Error moving the uploaded file.";
                    $this->render('auth/register', [
                        'notification' => 'Error uploading avatar file',
                        'notification_type' => 'error',
                        'title' => 'Register - Nimonspedia',
                        'hideNavbar' => true
                    ]);
                }
            }
            
            // simpan data toko ke database
            $this->userModel->addStore($user_id, $store_name, $store_description, $destPath);

        }
            
        $defaultAvatarPath = "/public/assets/default-avatar.webp";
        
        // set session dan redirect  
        if ($role === 'BUYER') {
            $this->setSession($user_id, $username, $role, $defaultAvatarPath, $password);
            $this->render('components/productDiscovery', [
                'notification' => 'Registration successful! Welcome to Nimonspedia',
                'notification_type' => 'success'
            ]);
        } else { // seller
            $this->setSession($user_id, $username, $role, $destPath);
            $this->render('components/dashboard', [
                'notification' => 'Registration successful! Welcome to Nimonspedia',
                'notification_type' => 'success'
            ]);
        }
    }

    private function setSession($user_id, $username, $role, $avatarPath = null, $password = null) {
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;

        if (isset($avatarPath)) {
            $_SESSION['avatar_path'] = $avatarPath;
        }

        $_SESSION['password'] = $password;
    }
    
    public function logout() {
        
        // Hapus semua data session
        $_SESSION = [];
        session_destroy();


        // Hapus cookie session di browser
        // if (ini_get("session.use_cookies")) {
        //     $params = session_get_cookie_params();
        //     setcookie(
        //         session_name(), 
        //         '', 
        //         time() - 42000,
        //         $params["path"], 
        //         $params["domain"],
        //         $params["secure"], 
        //         $params["httponly"]
        //     );
        // }

        // $isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
        //         strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        // if ($isAjax) {
        //     // redirect ke login page
        //     $this->render('auth/login', [
        //         'notification' => 'You have been logged out successfully',
        //         'notification_type' => 'success',
        //         'title' => 'Login - Nimonspedia',
        //         'hideNavbar' => true
        //     ]);
        // } else {
        //     // Jika bukan AJAX, redirect biasa
        //     $this->redirect('/login');
        // }

        // redirect ke login page
        $this->render('auth/login', [
            'notification' => 'You have been logged out successfully',
            'notification_type' => 'success',
            'title' => 'Login - Nimonspedia',
            'hideNavbar' => true
        ]);
    }
}
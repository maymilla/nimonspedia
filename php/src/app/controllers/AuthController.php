<?php

class AuthController extends BaseController {
    private $userModel;
    private $productModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new UserModel();  // Inisialisasi UserModel
        $this->productModel = new ProductModel();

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

        
        // ambil store id jika seller 
        $storeid = $this->userModel->getStoreIdByUserId($userid);

        // ambil path avatar jika ada
        $avatarPath = $this->userModel->getAvatarPathByUserId($userid) ?? "/public/assets/default-avatar.webp";

        // untuk seller, ambil semua data store yang diperlukan
        if ($role === 'SELLER') {
            $store_name = $this->userModel->getStoreNameByUserId($userid);
            $store_description = $this->userModel->getStoreDescriptionByUserId($userid);
            $productCount = $this->userModel->getProductCountByStoreId($storeid);
            $pendingOrdersCount = $this->userModel->getPendingOrdersCountByStoreId($storeid);
            $lowStockCount = $this->userModel->getLowStockProductCountByStoreId($storeid);
            $storeBalance = $this->userModel->getStoreBalanceByStoreId($storeid);
        }

        // set session dan redirect 
        if ($role === 'BUYER') {
            $this->setSession($userid, $username, $role, $email, null, null, null, $avatarPath, null, null, null, null);
            $products = $this->productModel->getAllWithStoreAndCategory();
            $this->render('discover/index', [
                'hideNavbar' => false,
                'notification' => 'Login successful! Welcome to Nimonspedia',
                'notification_type' => 'success',
                'products' => $products
            ]);
        } else { // seller
            $this->setSession($userid, $username, $role, $email, $storeid, $store_name, $store_description, $avatarPath, $productCount, $pendingOrdersCount, $lowStockCount, $storeBalance);
            $this->render('components/dashboard', [
                'hideNavbar' => false,
                'notification' => 'Login successful! Welcome to Nimonspedia',
                'notification_type' => 'success',
            ]);
        }
        exit();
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
                $newFileName = $username . '_avatar_' . uniqid() . '.' . $fileExtension;
    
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

        // ambil store id jika seller
        $store_id = $this->userModel->getStoreIdByUserId($user_id);

        // untuk seller, ambil semua data store yang diperlukan
        if ($role === 'SELLER') {
            $productCount = $this->userModel->getProductCountByStoreId($store_id);
            $pendingOrdersCount = $this->userModel->getPendingOrdersCountByStoreId($store_id);
            $lowStockCount = $this->userModel->getLowStockProductCountByStoreId($store_id);
            $storeBalance = $this->userModel->getStoreBalanceByStoreId($store_id);
        }

        // set session dan redirect  
        if ($role === 'BUYER') {
            $this->setSession($user_id, $username, $role, $email, null, null, null, $defaultAvatarPath, null, null, null, null);
            $products = $this->productModel->getAllWithStoreAndCategory();
            $this->render('discover/index', [
                'notification' => 'Registration successful! Welcome to Nimonspedia',
                'notification_type' => 'success',
                'hideNavbar' => false,
                'products' => $products
            ]);
        } else { // seller
            $this->setSession($user_id, $username, $role, $email, $store_id, $store_name, $store_description, $destPath, $productCount, $pendingOrdersCount, $lowStockCount, $storeBalance);
            $this->render('components/dashboard', [
                'notification' => 'Registration successful! Welcome to Nimonspedia',
                'notification_type' => 'success',
                'hideNavbar' => false,
            ]);
        }

        exit();
    }

    private function setSession(
                $user_id, 
                $username, 
                $role, 
                $email, 
                $store_id, 
                $store_name, 
                $store_description, 
                $avatarPath, 
                $productCount, 
                $pendingOrdersCount, 
                $lowStockCount, 
                $storeBalance) 
    {
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;
        $_SESSION['email'] = $email;

        // seller specific
        $_SESSION['store_id'] = $store_id;
        $_SESSION['store_name'] = $store_name;
        $_SESSION['store_description'] = $store_description;
        $_SESSION['avatar_path'] = $avatarPath;
        $_SESSION['product_count'] = $productCount;
        $_SESSION['pending_orders_count'] = $pendingOrdersCount;
        $_SESSION['low_stock_count'] = $lowStockCount;
        $_SESSION['store_balance'] = $storeBalance;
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


        // redirect ke login page
        $this->render('auth/login', [
            'notification' => 'You have been logged out successfully',
            'notification_type' => 'success',
            'title' => 'Login - Nimonspedia',
            'hideNavbar' => true
        ]);
    }
}
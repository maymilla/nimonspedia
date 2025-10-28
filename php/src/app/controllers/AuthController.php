<?php
class AuthController extends BaseController {
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {


            $stmt = $this->db->query('SELECT * FROM "User"');
            $userdata = $stmt->fetchAll();
            // var_dump($userdata);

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


            $stmt = $this->db->query('SELECT * FROM "User"');
            $userdata = $stmt->fetchAll();

            $this->render('auth/register', [
                'title' => 'Register - Nimonspedia',
                'hideNavbar' => true,  
                'users' => $userdata
            ]);
        } else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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

                // ambil path avatar jika ada 
                // harusnya bisa lebih rapi kalo pake model (todo: bikin model)
                if ($user['role'] === 'SELLER') {
                    $stmt = $this->db->query(
                        'SELECT store_logo_path FROM Store WHERE user_id = ?',
                        [$user['user_id']]
                    );
                    $store = $stmt->fetch();
                    $destPath = $store ? $store['store_logo_path'] : null;
                }
                
                // set session dan redirect 
                if ($user['role'] === 'BUYER') {
                    $this->setSession($user['user_id'], $user['name'], $user['role']);
                    $this->redirect('/products');
                } else { // seller
                    $this->setSession($user['user_id'], $user['name'], $user['role'], $destPath);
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

        // cek apakah email atau username sudah terdaftar
        $stmt = $this->db->query(
            'SELECT * FROM "User" WHERE email = ? OR name = ?',
            [$email, $username]
        );

        if ($stmt->rowCount() > 0) {
            $this->render('auth/register', [
                'error' => 'Email or username already registered',
                'title' => 'Register - Nimonspedia',
                'hideNavbar' => true
            ]);
            return;
        }

        
        // simpan ke database
        $stmt = $this->db->query(
            'INSERT INTO "User" (email, password, role, name, address) VALUES (?,?,?,?,?)',
            [$email, $password, $role, $username, $address]
        );
        
        // ambil user id 
        $stmt = $this->db->query(
            'SELECT user_id FROM "User" WHERE email = ?',
            [$email]
        );

        $user_id = $stmt->fetchColumn(); 

        if (isset($_POST['role']) && $_POST['role'] === 'SELLER') {

            // handle logo seller 
            $targetDir = "public/upload/";
    
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['logo']['tmp_name'];
                $fileName = $_FILES['logo']['name'];
                $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
                $newFileName = $username . '_logo.' . $fileExtension;
    
                $destPath = $targetDir . $newFileName;
    
                if (!move_uploaded_file($fileTmpPath, $destPath)) {
                    // echo "Error moving the uploaded file.";
                    $this->render('auth/register', [
                        'error' => 'Error uploading logo file',
                        'title' => 'Register - Nimonspedia',
                        'hideNavbar' => true
                    ]);
                }
            }

            $store_name = $_POST['store_name'];
            $store_description = $_POST['store_description'];


            $stmt = $this->db->query(
                'INSERT INTO Store (user_id, store_name, store_description, store_logo_path) VALUES (?,?,?,?)',
                [$user_id, $store_name, $store_description, $destPath]
            );

        }
            
        
        // set session dan redirect ke login page 
        
        if ($role === 'BUYER') {
            $this->setSession($user_id, $username, $role);
            $this->redirect('/products');
        } else { // seller
            $this->setSession($user_id, $username, $role, $destPath);
            $this->redirect('/dashboard');
        }
    }

    // masih bisa ditambah ya
    private function setSession($user_id, $username, $role, $avatar_path = null) {
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;

        if (isset($avatar_path)) {
            $_SESSION['avatar_path'] = $avatar_path;
        }
    }
    
    public function logout() {
        session_start();
        $_SESSION = [];
        session_destroy();

        // Hapus cookie session di browser
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), 
                '', 
                time() - 42000,
                $params["path"], 
                $params["domain"],
                $params["secure"], 
                $params["httponly"]
            );
        }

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
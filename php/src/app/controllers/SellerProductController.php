<?php
// sellerproductcontroller..php
class SellerProductController extends BaseController {
    private $productModel;
    private $userModel;

    public function __construct() {
        parent::__construct(); 
        $this->productModel = new ProductModel();
        $this->userModel = new UserModel();
    }

    public function create(){
        ini_set('display_errors', 1);
        error_reporting(E_ALL);
        $this->render('product/add', [
            'title' => 'Tambah Produk',
        ]);
    }
  

    public function edit($id){
        ini_set('display_errors', 1);
        error_reporting(E_ALL);
        
        $product = $this->productModel->getById($id);
        
        if (!$product) {
            $this->redirect('/seller/products');
            return;
        }
        
        $this->render('product/edit', [
            'title' => 'Edit Produk',
            'product_id' => $id,
            'product' => $product  
        ]);
    }

    // POST
    public function add() {
        //  HARDCODE SESSION UNTUK TESTING (ganti kalau udah integrate sm login)
        $_SESSION['user_id'] = 3; 
        $_SESSION['role'] = 'SELLER';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/seller/products/create');
            return;
        }

        $errors = [];

        try {
            if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'SELLER') {
                $_SESSION['error'] = 'Silakan login sebagai seller terlebih dahulu';
                $this->redirect('/login');
                return;
            }
            
            $user_id = $_SESSION['user_id'] ?? null; 
            $store_id = $this->userModel->getStoreIdByUserId($user_id);

            if (!$store_id) {
                $errors[] = "Toko tidak ditemukan. Silakan daftar sebagai seller terlebih dahulu.";
                $this->render('product/add', [
                    'title' => 'Tambah Produk',
                    'errors' => $errors
                ]);
                return;
            }

            $data['store_id'] = $store_id;
            $data['product_name'] = $_POST['product_name'];
            $data['description'] = $_POST['description'];
            $data['price'] = $_POST['price'];
            $data['stock'] = $_POST['stock'];

            if (empty($data['product_name'])) $errors[] = "Nama produk wajib diisi";
            if (strlen($data['product_name']) > 200) $errors[] = "Nama produk maksimal 200 karakter";
            if (empty($data['description'])) $errors[] = "Deskripsi wajib diisi";
            if (strlen($data['description']) > 1000) $errors[] = "Deskripsi maksimal 1000 karakter";
            // if (empty($data['category'])) $errors[] = "Kategori wajib dipilih";
            if (!is_numeric($data['price']) || $data['price'] < 1000) $errors[] = "Harga minimal Rp 1.000";
            if (!is_numeric($data['stock']) || $data['stock'] < 0) $errors[] = "Stok minimal 0";

            $imagePath = null;
            if (isset($_FILES['main_image_path']) && $_FILES['main_image_path']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['main_image_path'];

                $allowed = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
                if (!in_array($file['type'], $allowed)) {
                    $errors[] = "Tipe file tidak valid (hanya jpg, jpeg, png, webp)";
                }
                if ($file['size'] > 2 * 1024 * 1024) {
                    $errors[] = "Ukuran foto maksimal 2MB";
                }

                if (empty($errors)) {
                    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                    $filename = uniqid('product_') . '.' . $extension;
                    $targetDir = __DIR__ . '/../../public/upload/';
                    
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0755, true);
                    }
                    
                    $targetPath = $targetDir . $filename;
                    
                    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                        $imagePath = 'public/upload/' . $filename;
                        $data['main_image_path'] = $imagePath;
                    } else {
                        $errors[] = "Gagal upload foto";
                    }
                }
            } else {
                $errors[] = "Foto produk wajib diunggah";
            }

            if (!empty($errors)) {
                $this->render('product/add', [
                    'title' => 'Tambah Produk',
                    'errors' => $errors,
                    'old' => $_POST 
                ]);
            
                return;
            }

            $result = $this->productModel->add($data);

            if ($result) {
                // Set success message
                $_SESSION['success'] = 'Produk berhasil ditambahkan!';
                // $tqhis->redirect('/seller/products');
            } else {
                $errors[] = "Gagal menyimpan produk ke database";
                $this->render('product/add', [
                    'title' => 'Tambah Produk',
                    'errors' => $errors
                ]);
            }

        } catch (Exception $e) {
            error_log("Error adding product: " . $e->getMessage());
            $this->render('product/add', [
                'title' => 'Tambah Produk',
                'errors' => ['Terjadi kesalahan sistem. Silakan coba lagi.']
            ]);
        }

    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            // $productId = $_GET['product_id'];
            // $data = [
            //     'product_name' => $_GET['product_name'],
            //     'description' => $_GET['description'],
            //     'price' => $_GET['price'],
            //     'stock' => $_GET['stock'],
            //     'main_image_path' => null
            // ];

            $productId = 10;
            $data = [
                'product_name' => "hai",
                'description' => "hai",
                'price' => 9999999,
                'stock' => 22,
                'main_image_path' => null
            ];

            // // upload gambar jika ada
            // if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
            //     $fileTmp = $_FILES['main_image']['tmp_name'];
            //     $fileName = basename($_FILES['main_image']['name']);
            //     $targetDir = "public/upload/";
            //     $imgPath = $targetDir . $fileName;
            //     move_uploaded_file($fileTmp, $imgPath);
            //     $data['main_image_path'] = $imgPath;
            // }

            $this->productModel->update($productId, $data);

            // $this->redirect('/dashboard');
        }
    }

    public function delete($id) {
        $this->productModel->delete($id);
    }
}

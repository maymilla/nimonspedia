<?php

require_once __DIR__ . '/../utils/toast.php';

class SellerProductController extends BaseController {
    private $productModel;
    private $userModel;
    private $categoryModel;

    public function __construct() {
        parent::__construct(); 
        $this->productModel = new ProductModel();
        $this->userModel = new UserModel();
        $this->categoryModel = new CategoryModel();
    }

    public function create(){
        $categories = $this->categoryModel->getAll();
        $this->render('product/add', [
            'title' => 'Tambah Produk',
            'categories' => $categories
        ]);
    }
  

    public function edit($id){
        
        $product = $this->productModel->getById($id);
        $categories = $this->categoryModel->getAll();
        $selected_category_id = $this->categoryModel->getCategoryIdByProductId($id);
        if (is_array($selected_category_id) && isset($selected_category_id[0]['category_id'])) {
            $selected_category_id = $selected_category_id[0]['category_id'];
        }
        error_log("Selected category: " . var_export($selected_category_id, true));

        // DEBUG: Cek hasil query
        error_log("Product found: " . var_export($product, true));
        
        if (!$product) {
            echo "Produk tidak ditemukan.";
            // $this->redirect('/seller/products/');
            return;
        }
        
        $this->render('product/edit', [
            'title' => 'Edit Produk',
            'product_id' => $id,
            'product' => $product,
            'categories' => $categories,
            'currentCategory' => $selected_category_id
        ]);
    }

    public function index() {

        $user_id = $_SESSION['user_id'];
        $store_id = $this->userModel->getStoreIdByUserId($user_id);

        if (!$store_id) {
            $_SESSION['error'] = 'Toko tidak ditemukan';
            $this->redirect('/'); // atau /seller/products/create
            return;
        }

        $products = $this->productModel->getByStoreId($store_id);


        // ssementara aj
        $this->render('discover/index', [
            'title' => 'Daftar Produk Saya',
            'products' => $products,
            'store_id' => $store_id
        ]);
        exit();

    }


    // POST
    public function add() {
        error_log("=== ADD PRODUCT DEBUG START ===");
        error_log("POST data: " . var_export($_POST, true));
        error_log("FILES data: " . var_export($_FILES, true));

        //  HARDCODE SESSION UNTUK TESTING (ganti kalau udah integrate sm login)
        // $_SESSION['user_id'] = 3; 
        // $_SESSION['role'] = 'SELLER';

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
            $data['category_id'] = $_POST['category_id'] ?? $_POST['category'] ?? '';

            if (empty($data['product_name'])) $errors[] = "Nama produk wajib diisi";
            if (strlen($data['product_name']) > 200) $errors[] = "Nama produk maksimal 200 karakter";
            if (empty($data['description'])) $errors[] = "Deskripsi wajib diisi";
            if (strlen($data['description']) > 1000) $errors[] = "Deskripsi maksimal 1000 karakter";
            if (empty($data['category_id'])) $errors[] = "Kategori wajib dipilih";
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
                    $targetDir = __DIR__ . '/../../public/assets/images/products/';
                    
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0755, true);
                    }
                    
                    $targetPath = $targetDir . $filename;
                    
                    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                        $data['main_image_path'] = $filename;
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

            $product_id = $this->productModel->add($data);
            error_log("DEBUG: add() returned product_id = " . var_export($product_id, true));
            error_log("DEBUG: POST category_id = " . var_export($_POST['category_id'] ?? null, true));

            if ($product_id) {
                $_SESSION['success'] = 'Produk berhasil ditambahkan!';
                $ok = $this->categoryModel->addProductCategory((int)($_POST['category_id'] ?? 0), $product_id);
                error_log("DEBUG: addProductCategory returned = " . var_export($ok, true));
                $this->render('product/add', [
                    'title' => 'Tambah Produk',
                    'errors' => $errors,
                    'notification' => 'Produk berhasil ditambahkan!',
                    'notification_type' => 'success'
                ]);
                // echo "<script>
                //     setTimeout(() => { window.location.href = '/productmanagement'; }, 1500);
                // </script>";
                error_log("DEBUG: SEBELUM EXIT");
                exit();
            } else {
                $errors[] = "Gagal menyimpan produk ke database";
                $this->render('product/add', [
                    'title' => 'Tambah Produk',
                    'errors' => $errors,
                    'notification' => 'Gagal menyimpan produk ke database',
                    'notification_type' => 'error'
                ]);
                exit();
            }

            // echo "<script>
            //     setTimeout(() => { window.location.href = '/productmanagement'; }, 1500);
            //     </script>";

            // // redirect ke halaman product management 
            // $this->redirect('/productmanagement');

        } catch (Exception $e) {
            error_log("Error adding product: " . $e->getMessage());
            $this->render('product/add', [
                'title' => 'Tambah Produk',
                'errors' => ['Terjadi kesalahan sistem. Silakan coba lagi.']
            ]);
        }

    }

    public function update($id) {
        //  HARDCODE SESSION UNTUK TESTING (ganti kalau udah integrate sm login)
        // $_SESSION['user_id'] = 1; 
        // $_SESSION['role'] = 'SELLER';
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            // error_log("DEBUG: masuk 1" );

            // $this->redirect('/seller/products');
            $this->redirect('/productmanagement');
            return;
        }

        $errors = [];
        
        try {
            if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'SELLER') {
                $_SESSION['error'] = 'Silakan login sebagai seller terlebih dahulu';
                error_log("DEBUG: masuk 2" );

                $this->redirect('/login');

                return;
            }
;
            $product = $this->productModel->getById($id);
            
            if (!$product) {
                $_SESSION['error'] = 'Produk tidak ditemukan';
                error_log("DEBUG: masuk 3" );

                $this->redirect('/seller/products');

                return;
            }

            $user_id = $_SESSION['user_id'];
            $store_id = $this->userModel->getStoreIdByUserId($user_id);
            if ($product['store_id'] != $store_id) {
                $_SESSION['error'] = 'Anda tidak memiliki akses ke produk ini';
                error_log("DEBUG: masuk 4" );

                $this->redirect('/seller/products');
                return;
            }

            $data = [
                'product_name' => $_POST['product_name'],
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'stock' => $_POST['stock'],
                'store_id' => $store_id,
                'main_image_path' => $product['main_image_path']
            ];

            if (empty($data['product_name'])) $errors[] = "Nama produk wajib diisi";
            if (strlen($data['product_name']) > 200) $errors[] = "Nama produk maksimal 200 karakter";
            if (empty($data['description'])) $errors[] = "Deskripsi wajib diisi";
            if (strlen($data['description']) > 1000) $errors[] = "Deskripsi maksimal 1000 karakter";
            if (!is_numeric($data['price']) || $data['price'] < 1000) $errors[] = "Harga minimal Rp 1.000";
            if (!is_numeric($data['stock']) || $data['stock'] < 0) $errors[] = "Stok minimal 0";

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
                    $targetDir = __DIR__ . '/../../public/assets/images/products/';
                    
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0755, true);
                    }
                    
                    $targetPath = $targetDir . $filename;
                    
                    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                        // Store only filename in database
                        $data['main_image_path'] = $filename;
                    } else {
                        $errors[] = "Gagal upload foto";
                    }
                }
            }

            if (!empty($errors)) {
                $this->render('product/edit', [
                    'title' => 'Edit Produk',
                    'errors' => $errors,
                    'product' => array_merge($product, $_POST),
                    'product_id' => $id
                ]);
                return;
            }

            $result = $this->productModel->update($id, $data);

            if ($result) {
                $_SESSION['success'] = 'Produk berhasil diperbarui!';
                error_log("".(int)($_POST['category_id'] ?? 0) . $id );
                $ok = $this->categoryModel->updateCategoryByProductId((int)($_POST['category_id'] ?? 0), $id);
                $this->render('product/edit', [
                    'title' => 'Edit Produk',
                    'errors' => $errors,
                    'notification' => 'Produk berhasil diperbarui!',
                    'notification_type' => 'success',
                    'product' => array_merge($product, $_POST),
                    'product_id' => $id
                ]);
                error_log("DEBUG: SEBELUM EXIT");
                exit();
            } else {
                $errors[] = "Gagal memperbarui produk";
                $this->render('product/edit', [
                    'title' => 'Edit Produk',
                    'errors' => $errors,
                    'notification' => 'Gagal memperbarui produk',
                    'notification_type' => 'error',
                    'product' => array_merge($product, $_POST),
                    'product_id' => $id
                ]);
                exit();
            }

        } catch (Exception $e) {
            error_log("Error updating product: " . $e->getMessage());
            $this->render('product/edit', [
                'title' => 'Edit Produk',
                'errors' => ['Terjadi kesalahan sistem. Silakan coba lagi.'],
                'product' => $product,
                'product_id' => $id
            ]);
        }
    }

    public function delete($id) {
        $this->productModel->delete($id);
    }
}

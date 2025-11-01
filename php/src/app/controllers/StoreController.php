<?php

class StoreController extends BaseController {
    private $productModel;
    private $storeModel;
    private $categoryModel;

    public function __construct() {
        parent::__construct(); 
        $this->productModel = new ProductModel();
        $this->storeModel = new StoreModel();
        $this->categoryModel = new CategoryModel();
    }

    public function show($id) {
        if (!$id) {
            $stores = $this->storeModel->getAll();
            $store = count($stores) ? $stores[0] : null;
            $id = $store ? $store['store_id'] : null;
        } else {
            $store = $this->storeModel->getById($id);
        }
        $products = $this->productModel->getByStoreId($id);
        $categories = $this->categoryModel->getAll();
        $this->render('store/index', [
            'title' => 'Store Produk',
            'products' => $products,
            'store' => $store,
            'categories'=> $categories
        ]);
    }

    // POST 
    public function addStore() {

        $data = [
            'user_id' => $_SESSION['user_id'],
            'store_name' => $_POST['store_name'],
            'store_description' => $_POST['store_description'] ?? null,
            'store_logo_path' => null,
            'balance' => 0 // default 
        ];

        if (isset($_FILES['store_logo']) && $_FILES['store_logo']['error'] === UPLOAD_ERR_OK) {
            $fileTmp = $_FILES['store_logo']['tmp_name'];
            $fileName = time() . '_' . basename($_FILES['store_logo']['name']);
            $targetDir = "public/upload/store_logos/";
            
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            
            $imgPath = $targetDir . $fileName;
            
            if (move_uploaded_file($fileTmp, $imgPath)) {
                $data['store_logo_path'] = $imgPath;
            }
        }

        try {
            $success = $this->storeModel->add($data);
            if ($success) {
                $this->redirect('/dashboard?success=store_created');
            } else {
                $this->redirect('/dashboard?error=store_creation_failed');
            }
        } catch (Exception $e) {
            // Log error and redirect with error message
            error_log($e->getMessage());
            $this->redirect('/dashboard?error=store_creation_failed');
        }
    }
}



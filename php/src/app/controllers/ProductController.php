<?php

class ProductController extends BaseController {
    private $productModel;

    public function __construct() {
        parent::__construct(); 
        $this->productModel = new ProductModel();
    }

    public function discover() {
        $products = $this->productModel->getgetByStoreId();
        $this->render('discover/index', [
            'title' => 'Discover Produk',
            'products' => $products
        ]);
    }

    public function storePage() {
        $products = $this->productModel->getAll();
        $this->render('store/index', [
            'title' => 'Store Produk',
            'products' => $products
        ]);
    }

    // POST 
    public function addProduct() {
        $data['store_id'] = $_SESSION['user_id']; 
        $data['product_name'] = $_POST['product_name'];
        $data['description'] = $_POST['description'];
        $data['price'] = $_POST['price'];
        $data['stock'] = $_POST['stock'];
        $data['main_image_path'] = null;

        // upload gambar
        if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
            $fileTmp = $_FILES['main_image']['tmp_name'];
            $fileName = basename($_FILES['main_image']['name']);
            $targetDir = "public/upload/";
            $imgPath = $targetDir . $fileName;
            move_uploaded_file($fileTmp, $imgPath);
        }

        $this->productModel->add($data);

        $this->redirect('/dashboard'); 
    }
}



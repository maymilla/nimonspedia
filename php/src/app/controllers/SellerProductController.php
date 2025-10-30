<?php

class SellerProductController extends BaseController {
    private $productModel;

    public function __construct() {
        parent::__construct(); 
        $this->productModel = new ProductModel();
    }

    // public function create(){
    //     $this->render('product/add', [
    //         'title' => 'Tambah Produk',
    //     ]);
    // }


    public function create(){
        ini_set('display_errors', 1);
        error_reporting(E_ALL);
        // debugging:
        // var_dump('in create'); exit;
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
        // $data['store_id'] = $_SESSION['store_id']; 
        // $data['product_name'] = $_POST['product_name'];
        // $data['description'] = $_POST['description'];
        // $data['price'] = $_POST['price'];
        // $data['stock'] = $_POST['stock'];
        // $data['main_image_path'] = null;

        $data['store_id'] = 3;
        $data['product_name'] = "test";
        $data['description'] = "test";
        $data['price'] = 10000;
        $data['stock'] = 1;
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

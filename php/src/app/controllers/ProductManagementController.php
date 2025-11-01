<?php

class ProductManagementController extends BaseController {
    private $productModel;

    public function __construct() {
        parent::__construct();
        $this->productModel = new ProductModel();
    }
    
    public function index() {

        $page = $_GET['page'] ?? 1;  // dimulai dari 1
        $sortby = $_GET['sortby'] ?? 'Default';
        $filterby = $_GET['filterby'] ?? 'Default';

        // echo "Sort by: " . $sortby . "<br>";
        // echo "Filter by: " . $filterby . "<br>";

        $limit = 5;
        $offset = ($page - 1) * $limit;




        // ambil store id dari session
        $store_id = $_SESSION['store_id'];

        // ambil data produk dari model berdasarkan store id
        $count = $this->productModel->countProductsByStoreId($store_id);
        $products = $this->productModel->getProductsByStoreIdWithSort($store_id, $offset, $sortby);

        // dummy data 
        // $products = [
        //     ['product_id' => 1, 'main_image_path' => '/public/assets/prabski.png', 'product_name' => 'Product 1', 'category_name' => 'Category A', 'price' => 10000, 'stock' => 50],
        //     ['product_id' => 2, 'main_image_path' => '/public/assets/prabski.png', 'product_name' => 'Product 2', 'category_name' => 'Category B', 'price' => 20000, 'stock' => 30],
        //     ['product_id' => 3, 'main_image_path' => '/public/assets/prabski.png', 'product_name' => 'Product 3', 'category_name' => 'Category A', 'price' => 15000, 'stock' => 20],
        //     ['product_id' => 4, 'main_image_path' => '/public/assets/prabski.png', 'product_name' => 'Product 4', 'category_name' => 'Category C', 'price' => 25000, 'stock' => 10],
        //     ['product_id' => 5, 'main_image_path' => '/public/assets/prabski.png', 'product_name' => 'Product 5', 'category_name' => 'Category B', 'price' => 30000, 'stock' => 5],
        // ];

        // $count = 53;

        // echo "<pre>";
        // print_r($products);
        // echo "</pre>";

        $this->render('components/productManagement', [
            'title' => 'Product Management - Nimonspedia',
            'hideNavbar' => false,
            'products' => $products,
            'productCount' => $count,
            'page' => $page,
            'filterBy' => $filterby
        ]);
    }
}
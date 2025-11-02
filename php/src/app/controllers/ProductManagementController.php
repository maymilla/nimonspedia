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
        $limit = 5;
        $offset = ($page - 1) * $limit;

        // menyesuaikan sort by 
        $sortOptions = [
            'Default' => 'product_id',
            'Nama A-Z' => 'product_name ASC',
            'Nama Z-A' => 'product_name DESC',
            'Harga Termurah' => 'price ASC',
            'Harga Termahal' => 'price DESC',
            'Stok Terendah' => 'stock ASC',
            'Stok Tertinggi' => 'stock DESC'
        ];
        $orderBy = $sortOptions[$sortby] ?? 'Default';


        // ambil store id dari session
        $store_id = $_SESSION['store_id'];

        // ambil data produk dari model berdasarkan store id
        $count = $this->productModel->countProductsByStoreIdWithFilter($store_id, $filterby);
        $products = $this->productModel->getProductsByStoreIdWithSortAndFilter($store_id, $offset, $orderBy, $filterby);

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
        // echo "product count: " . $count . "\n";
        // echo "page: " . $page . "\n";
        // echo "sortby: " . $sortby . "\n";
        // echo "filterby: " . $filterby . "\n";
        // echo "</pre>";

        $this->render('components/productManagement', [
            'title' => 'Product Management - Nimonspedia',
            'hideNavbar' => false,
            'products' => $products,
            'productCount' => $count,
            'page' => $page,
            'sortby' => $sortby,
            'filterby' => $filterby
        ]);
    }

    // live search dengan ajax
    public function search() {
        $keyword = $_GET['keyword'] ?? '';
        $page = $_GET['page'] ?? 1;  // dimulai dari 1
        $sortby = $_GET['sortby'] ?? 'Default';
        $filterby = $_GET['filterby'] ?? 'Default';
        $limit = 5;
        $offset = ($page - 1) * $limit;

        // menyesuaikan sort by 
        $sortOptions = [
            'Default' => 'product_id',
            'Nama A-Z' => 'product_name ASC',
            'Nama Z-A' => 'product_name DESC',
            'Harga Termurah' => 'price ASC',
            'Harga Termahal' => 'price DESC',
            'Stok Terendah' => 'stock ASC',
            'Stok Tertinggi' => 'stock DESC'
        ];
        $orderBy = $sortOptions[$sortby] ?? 'Default';


        // ambil store id dari session
        $store_id = $_SESSION['store_id'];

        // ambil data produk dari model berdasarkan store id
        $count = $this->productModel->countProductsByStoreIdWithFilter($store_id, $filterby);
        $products = $this->productModel->getProductsByStoreIdWithSortAndFilterAndKeyword($store_id, $offset, $orderBy, $filterby, $keyword);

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
        // echo "product count: " . $count . "\n";
        // echo "page: " . $page . "\n";
        // echo "sortby: " . $sortby . "\n";
        // echo "filterby: " . $filterby . "\n";
        //     echo "keyword: " . $keyword . "\n";
        // print_r($products);
        // echo "</pre>";

        $this->render('components/productManagementTables', [
            'title' => 'Product Management - Nimonspedia',
            'hideNavbar' => true,
            'products' => $products,
            'productCount' => $count,
            'page' => $page,
            'sortby' => $sortby,
            'filterby' => $filterby
        ]);
    }

    public function delete() {
        $productid = $_POST['product_id'] ?? null;

        // echo "<pre>";
        // echo "Deleting product with ID: " . $productid . "\n";
        // echo "</pre>";

        if ($productid !== null && is_numeric($productid)) {

            $this->productModel->softDeleteProductById($productid);
        }

        // redirect kembali ke halaman product management
        $this->redirect('/productmanagement');
        exit();
    }
}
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
        $keyword = $_GET['keyword'] ?? '';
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
        // $products = $this->productModel->getProductsByStoreIdWithSortAndFilter($store_id, $offset, $orderBy, $filterby);
        $products = $this->productModel->getProductsByStoreIdWithSortAndFilterAndKeyword($store_id, $offset, $orderBy, $filterby, $keyword);


        $this->render('components/productManagement', [
            'title' => 'Product Management - Nimonspedia',
            'hideNavbar' => false,
            'products' => $products,
            'productCount' => $count,
            'page' => $page,
            'sortby' => $sortby,
            'filterby' => $filterby,
            'keyword' => $keyword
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
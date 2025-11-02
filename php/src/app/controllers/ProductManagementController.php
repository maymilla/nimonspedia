<?php

class ProductManagementController extends BaseController {
    private $productModel;

    public function __construct() {
        parent::__construct();
        $this->productModel = new ProductModel();
    }
    
    public function index() {

        $offset = $_GET['offset'] ?? 0;
        $sortby = $_GET['sortby'] ?? 'product_id';
    

        // Dummy data: array of array
        // $products = [
        //     ["/public/assets/defaut-avatar.webp", "Kopi Arabika Gayo", "Minuman", "Rp 75.000", 25, "Tersedia"],
        //     ["/public/assets/defaut-avatar.webp", "Teh Hijau Premium", "Minuman", "Rp 50.000", 12, "Tersedia"],
        //     ["/public/assets/defaut-avatar.webp", "Cokelat Hitam 80%", "Makanan", "Rp 40.000", 8, "Hampir Habis"],
        //     ["/public/assets/defaut-avatar.webp", "Madu Hutan Asli", "Kesehatan", "Rp 120.000", 0, "Stok Habis"],
        //     ["/public/assets/defaut-avatar.webp", "Minyak Zaitun Extra Virgin", "Bahan Dapur", "Rp 90.000", 17, "Tersedia"]
        // ];

        // ambil store id dari session
        $store_id = $_SESSION['store_id'];

        // mengambil data produk dari model berdasarkan store id
        $products = $this->productModel->getProductsByStoreIdWithSort($store_id, $offset, $sortby);

        // echo '<pre>';
        // print_r($products);
        // echo '</pre>';


        $this->render('components/productManagement', [
            'title' => 'Product Management - Nimonspedia',
            'hideNavbar' => false,
            'products' => $products
        ]);
    }
}
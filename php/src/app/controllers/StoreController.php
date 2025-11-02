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

        $filters = [
            'q' => isset($_GET['q']) ? trim($_GET['q']) : '', // TAMBAHKAN INI!
            'category' => isset($_GET['category']) ? trim($_GET['category']) : '',
            'min_price' => isset($_GET['min_price']) && $_GET['min_price'] !== '' ? $_GET['min_price'] : null,
            'max_price' => isset($_GET['max_price']) && $_GET['max_price'] !== '' ? $_GET['max_price'] : null,
            'sort' => isset($_GET['sort']) ? trim($_GET['sort']) : '',
        ];

        error_log("FILTERS: " . print_r($filters, true));

        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = isset($_GET['per_page']) ? max(1, (int)$_GET['per_page']) : 18;
        
        $products = $this->productModel->getFilteredStoreProductsWithPagination($filters, $id, $page, $perPage);
        $totalProducts = $this->productModel->getFilteredStoreProductsCount($filters, $id);
        error_log("PRODUCTS RETURNED: " . count($products));
        $totalPages = (int) max(1, ceil($totalProducts / $perPage));
        $page = min($page, $totalPages);

        $categories = $this->categoryModel->getAll();

        error_log("STORE: " . $store['store_id'] . " - " . $store['store_name']);
        
        $this->render('store/index', [
            'title' => 'Store Produk',
            'products' => $products,
            'store' => $store,
            'categories'=> $categories,
            'filters' => $filters,
            'pagination' => [
                'page' => $page,
                'perPage' => $perPage,
                'totalPages' => $totalPages,
                'totalProducts' => $totalProducts,
            ]
        ]);
    }

}



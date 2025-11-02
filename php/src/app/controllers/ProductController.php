<?php

class ProductController extends BaseController {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        parent::__construct(); 
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function discover() {
        $filters = [
            'q' => isset($_GET['q']) ? trim($_GET['q']) : '', // TAMBAHKAN INI!
            'category' => isset($_GET['category']) ? trim($_GET['category']) : '',
            'min_price' => isset($_GET['min_price']) && $_GET['min_price'] !== '' ? $_GET['min_price'] : null,
            'max_price' => isset($_GET['max_price']) && $_GET['max_price'] !== '' ? $_GET['max_price'] : null,
            'sort' => isset($_GET['sort']) ? trim($_GET['sort']) : '',
        ];

        error_log("FILTERS: " . print_r($filters, true));
        
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = isset($_GET['per_page']) ? max(1, (int)$_GET['per_page']) : 15;
        
        $products = $this->productModel->getFilteredProductsWithPagination($filters, $page, $perPage);
        $totalProducts = $this->productModel->getFilteredProductsCount($filters);
        error_log("PRODUCTS RETURNED: " . count($products));
        $totalPages = (int) max(1, ceil($totalProducts / $perPage));
        $page = min($page, $totalPages);
        
        $categories = $this->categoryModel->getAll();
        
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json; charset=utf-8');
            
            ob_start();
            foreach ($products as $p) {
                $id = htmlspecialchars($p['product_id'] ?? '');
                $image = htmlspecialchars($p['main_image_path'] ?? '');
                $name = htmlspecialchars($p['product_name'] ?? '');
                $price = htmlspecialchars($p['price'] ?? 0);
                $stock = htmlspecialchars($p['stock'] ?? 0);
                $store = htmlspecialchars($p['store_name'] ?? '');
                $category = $p['category_name'] ?? '';
                
                include(__DIR__ . '/../views/components/productCard.php');
            }
            $cardsHtml = ob_get_clean();
            
            echo json_encode([
                'html' => $cardsHtml,
                'total' => $totalProducts,
                'page' => $page,
                'perPage' => $perPage,
                'totalPages' => $totalPages,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit;
        }
        
        $this->render('discover/index', [
            'title' => 'Discover Produk',
            'products' => $products,
            'categories' => $categories,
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



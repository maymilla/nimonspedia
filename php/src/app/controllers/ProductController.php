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
            'q' => isset($_GET['q']) ? trim($_GET['q']) : '', 
            'category' => isset($_GET['category']) ? trim($_GET['category']) : '',
            'min_price' => isset($_GET['min_price']) && $_GET['min_price'] !== '' ? $_GET['min_price'] : null,
            'max_price' => isset($_GET['max_price']) && $_GET['max_price'] !== '' ? $_GET['max_price'] : null,
            'sort' => isset($_GET['sort']) ? trim($_GET['sort']) : '',
        ];

        error_log("FILTERS: " . print_r($filters, true));
        
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = isset($_GET['per_page']) ? max(1, (int)$_GET['per_page']) : 18;
        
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
                $image = htmlspecialchars('/public/assets/images/products/' . $p['main_image_path'] ?? '');
                $name = htmlspecialchars($p['product_name'] ?? '');
                $price = htmlspecialchars($p['price'] ?? 0);
                $stock = htmlspecialchars($p['stock'] ?? 0);
                $storeName = htmlspecialchars($p['store_name'] ?? '');
                $storeId = htmlspecialchars($p['store_id'] ?? '');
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

    public function discoverApi() {
        try {
            $filters = [
                'q' => isset($_GET['q']) ? trim($_GET['q']) : '', 
                'category' => isset($_GET['category']) ? trim($_GET['category']) : '',
                'min_price' => isset($_GET['min_price']) && $_GET['min_price'] !== '' ? $_GET['min_price'] : null,
                'max_price' => isset($_GET['max_price']) && $_GET['max_price'] !== '' ? $_GET['max_price'] : null,
                'sort' => isset($_GET['sort']) ? trim($_GET['sort']) : '',
            ];
            
            $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
            $perPage = isset($_GET['per_page']) ? max(1, (int)$_GET['per_page']) : 18;
            
            $products = $this->productModel->getFilteredProductsWithPagination($filters, $page, $perPage);
            $totalProducts = $this->productModel->getFilteredProductsCount($filters);
            $totalPages = (int) max(1, ceil($totalProducts / $perPage));
            $page = min($page, $totalPages);
            
            $formattedProducts = array_map(function($p) {
                return [
                    'product_id' => $p['product_id'] ?? null,
                    'product_name' => $p['product_name'] ?? '',
                    'price' => (float)($p['price'] ?? 0),
                    'stock' => (int)($p['stock'] ?? 0),
                    'main_image_path' => $p['main_image_path'] ?? '',
                    'store_id' => $p['store_id'] ?? null,
                    'store_name' => $p['store_name'] ?? '',
                    'category_name' => $p['category_name'] ?? '',
                ];
            }, $products);
            
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => true,
                'data' => $formattedProducts,
                'pagination' => [
                    'page' => $page,
                    'perPage' => $perPage,
                    'totalPages' => $totalPages,
                    'total' => $totalProducts,
                ]
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit;
        } catch (Exception $e) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit;
        }
    }
}



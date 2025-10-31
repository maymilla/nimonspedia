<?php

class ProductDetailController extends BaseController {
    private $productModel;

    public function __construct() {
        parent::__construct(); 
        $this->productModel = new ProductModel();
    }

    public function detail($id) {
        $product = $this->productModel->getProductDetailById($id);
        
        if (!$product) {
            http_response_code(404);
            $this->render('errors/404', [
                'title' => '404 - Product Not Found'
            ]);
            return;
        }
        
        $this->render('product/product-detail', [
            'title' => escape($product['product_name']) . ' - Nimonspedia',
            'product' => $product,
            'hideNavbar' => false
        ]);
    }

}



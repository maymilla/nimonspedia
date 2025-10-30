<?php

class ProductController extends BaseController {
    private $productModel;

    public function __construct() {
        parent::__construct(); 
        $this->productModel = new ProductModel();
    }

    public function discover() {
        $products = $this->productModel->getAll();
        $this->render('discover/index', [
            'title' => 'Discover Produk',
            'products' => $products
        ]);
    }

}



<?php

class ProductController extends BaseController {
    private $productModel;
    private $storeModel;

    public function __construct() {
        parent::__construct(); 
        $this->productModel = new ProductModel();
        $this->storeModel = new StoreModel();
    }

    public function discover() {
        $products = $this->productModel->getAll();
        $store = $this->storeModel->getById($products[0]["store_id"]);
        $this->render('discover/index', [
            'title' => 'Discover Produk',
            'products' => $products,
            'store' => $store
        ]);
    }

}



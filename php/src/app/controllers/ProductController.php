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
        $products = $this->productModel->getAllWithStoreAndCategory();
        $categories = $this->categoryModel->getAll();
        error_log(print_r($products, true));
        $this->render('discover/index', [
            'title' => 'Discover Produk',
            'products' => $products,
            'categories'=> $categories
        ]);
    }

}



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
            $_SESSION['notification'] = 'Produk tidak ditemukan';
            $_SESSION['notification_type'] = 'error';
            header('Location: /products');
            exit;
        }
        
        // Construct full image paths
        $product['main_image_url'] = !empty($product['main_image_path']) 
            ? '/public/assets/images/products/' . $product['main_image_path']
            : '/public/assets/images/tes.jpg';
        
        $product['store_logo_url'] = !empty($product['store_logo_path'])
            ? '/public/assets/images/stores/' . $product['store_logo_path']
            : '/public/assets/images/owlcat.webp';
        
        // Check if product has active or scheduled auction
        $auctionModel = new AuctionModel();
        $auction = $auctionModel->getActiveOrScheduledAuctionByProductId($id);
        
        $this->render('product/product-detail', [
            'title' => escape($product['product_name']) . ' - Nimonspedia',
            'product' => $product,
            'auction' => $auction,
            'hideNavbar' => false
        ]);
    }

}



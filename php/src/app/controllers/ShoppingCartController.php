<?php

class ShoppingCartController extends BaseController {
    
    private $cartModel;
    private $productModel;

    public function __construct() {
        parent::__construct();
        $this->cartModel = new CartModel();
        $this->productModel = new ProductModel();
    }

    public function index() {
        $this->render('components/shoppingCart', [
            'title' => 'Cart - Nimonspedia',
            'hideNavbar' => false
        ]);
    }

    public function add() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'BUYER') {
            $this->render('auth/login', [
                'notification' => 'Anda harus login sebagai buyer untuk menambahkan produk ke keranjang',
                'notification_type' => 'error',
                'title' => 'Login - Nimonspedia',
                'hideNavbar' => true
            ]);
            exit;
        }

        $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
        $buyerId = $_SESSION['user_id'];

        $product = $this->productModel->getProductDetailById($productId);
        
        if (!$product) {
            $this->render('errors/404', [
                'title' => '404 - Product Not Found',
                'notification' => 'Produk tidak ditemukan',
                'notification_type' => 'error'
            ]);
            exit;
        }

        // Validate quantity
        if ($quantity <= 0) {
            $this->render('product/product-detail', [
                'title' => escape($product['product_name']) . ' - Nimonspedia',
                'product' => $product,
                'hideNavbar' => false,
                'notification' => 'Jumlah produk harus lebih dari 0',
                'notification_type' => 'error'
            ]);
            exit;
        }

        if ($product['stock'] < $quantity) {
            $this->render('product/product-detail', [
                'title' => escape($product['product_name']) . ' - Nimonspedia',
                'product' => $product,
                'hideNavbar' => false,
                'notification' => 'Stok tidak mencukupi. Stok tersedia: ' . $product['stock'],
                'notification_type' => 'error'
            ]);
            exit;
        }

        // Check if product already in cart
        $existingCartItem = $this->cartModel->getByBuyerAndProduct($buyerId, $productId);

        try {
            if ($existingCartItem) {
                // Update quantity
                $newQuantity = $existingCartItem['quantity'] + $quantity;
                
                if ($newQuantity > $product['stock']) {
                    $this->render('product/product-detail', [
                        'title' => escape($product['product_name']) . ' - Nimonspedia',
                        'product' => $product,
                        'hideNavbar' => false,
                        'notification' => 'Total quantity melebihi stok. Stok tersedia: ' . $product['stock'],
                        'notification_type' => 'error'
                    ]);
                    exit;
                }
                
                $this->cartModel->updateQuantity($existingCartItem['cart_item_id'], $newQuantity);
            } else {
                // Add new cart item
                $this->cartModel->add([
                    'buyer_id' => $buyerId,
                    'product_id' => $productId,
                    'quantity' => $quantity
                ]);
            }

            // Success - re-render product detail with success notification
            $this->render('product/product-detail', [
                'title' => escape($product['product_name']) . ' - Nimonspedia',
                'product' => $product,
                'hideNavbar' => false,
                'notification' => 'Produk berhasil ditambahkan ke keranjang',
                'notification_type' => 'success'
            ]);
            exit;
        } catch (Exception $e) {
            $this->render('product/product-detail', [
                'title' => escape($product['product_name']) . ' - Nimonspedia',
                'product' => $product,
                'hideNavbar' => false,
                'notification' => 'Terjadi kesalahan saat menambahkan produk ke keranjang',
                'notification_type' => 'error'
            ]);
            exit;
        }
    }

    public function count() {
        // Return cart item count for current user
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'BUYER') {
            echo '0';
            return;
        }

        $buyerId = $_SESSION['user_id'];
        $count = $this->cartModel->getCartCount($buyerId);
        echo $count;
    }
}
?>
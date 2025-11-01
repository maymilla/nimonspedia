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
        // Check if user is logged in as buyer
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'BUYER') {
            header('Location: /login');
            exit;
        }

        $buyerId = $_SESSION['user_id'];
        $cartGroups = $this->cartModel->getGroupedByStore($buyerId);
        
        // Calculate grand total
        $grandTotal = 0;
        $totalItems = 0;
        foreach ($cartGroups as $group) {
            $grandTotal += $group['total'];
            $totalItems += count($group['items']);
        }

        $this->render('order/shopping-cart', [
            'title' => 'Keranjang - Nimonspedia',
            'hideNavbar' => false,
            'cartGroups' => $cartGroups,
            'grandTotal' => $grandTotal,
            'totalItems' => $totalItems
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

    public function update($id) {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'BUYER') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        // Get JSON input
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        $quantity = isset($data['quantity']) ? (int)$data['quantity'] : 0;
        
        if ($quantity <= 0) {
            echo json_encode(['success' => false, 'message' => 'Quantity harus lebih dari 0']);
            return;
        }

        try {
            // Get cart item to check ownership and stock
            $cartItem = $this->cartModel->getByBuyerAndProduct($_SESSION['user_id'], $data['product_id'] ?? 0);
            
            if (!$cartItem || $cartItem['cart_item_id'] != $id) {
                echo json_encode(['success' => false, 'message' => 'Item tidak ditemukan']);
                return;
            }

            // Check stock
            $product = $this->productModel->getProductDetailById($cartItem['product_id']);
            if ($quantity > $product['stock']) {
                echo json_encode(['success' => false, 'message' => 'Stok tidak mencukupi. Stok tersedia: ' . $product['stock']]);
                return;
            }

            $this->cartModel->updateQuantity($id, $quantity);
            
            $subtotal = $product['price'] * $quantity;
            echo json_encode([
                'success' => true,
                'message' => 'Quantity berhasil diupdate',
                'subtotal' => $subtotal,
                'formatted_subtotal' => formatCurrency($subtotal)
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan']);
        }
    }

    public function remove($id) {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'BUYER') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        try {
            $this->cartModel->delete($id);
            echo json_encode(['success' => true, 'message' => 'Item berhasil dihapus']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan']);
        }
    }

    public function updateSelection($id) {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'BUYER') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        // Get JSON input
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        $isSelected = isset($data['is_selected']) ? (bool)$data['is_selected'] : false;

        try {
            $this->cartModel->updateSelected($id, $isSelected);
            echo json_encode(['success' => true, 'message' => 'Selection updated']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan']);
        }
    }

    public function updateAllSelection() {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'BUYER') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        // Get JSON input
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        $isSelected = isset($data['is_selected']) ? (bool)$data['is_selected'] : false;

        try {
            $this->cartModel->updateSelectedByBuyerId($_SESSION['user_id'], $isSelected);
            echo json_encode(['success' => true, 'message' => 'All selections updated']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan']);
        }
    }
}
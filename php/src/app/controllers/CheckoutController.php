<?php

class CheckoutController extends BaseController {
    
    private $cartModel;
    private $productModel;
    private $userModel;
    private $orderModel;

    public function __construct() {
        parent::__construct();
        $this->cartModel = new CartModel();
        $this->productModel = new ProductModel();
        $this->userModel = new UserModel();
        $this->orderModel = new OrderModel();
    }

    public function index() {
        // Check if user is logged in as buyer
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'BUYER') {
            header('Location: /login');
            exit;
        }

        $buyerId = $_SESSION['user_id'];
        
        // Get only selected items from cart
        $cartItems = $this->cartModel->getByBuyerId($buyerId);
        $selectedItems = array_filter($cartItems, function($item) {
            return $item['is_selected'] == 't' || $item['is_selected'] === true;
        });

        // Redirect back to cart if no items selected
        if (empty($selectedItems)) {
            $_SESSION['notification'] = 'Pilih produk yang ingin dibeli terlebih dahulu';
            $_SESSION['notification_type'] = 'error';
            header('Location: /shoppingcart');
            exit;
        }

        // Group selected items by store
        $checkoutGroups = [];
        foreach ($selectedItems as $item) {
            $storeId = $item['store_id'];
            if (!isset($checkoutGroups[$storeId])) {
                $checkoutGroups[$storeId] = [
                    'store_id' => $storeId,
                    'store_name' => $item['store_name'],
                    'store_logo_path' => $item['store_logo_path'],
                    'items' => [],
                    'total' => 0
                ];
            }
            $subtotal = $item['price'] * $item['quantity'];
            $item['subtotal'] = $subtotal;
            $checkoutGroups[$storeId]['items'][] = $item;
            $checkoutGroups[$storeId]['total'] += $subtotal;
        }
        $checkoutGroups = array_values($checkoutGroups);

        // Calculate grand total and total quantity
        $grandTotal = 0;
        $totalItems = 0;
        $totalQuantity = 0;
        foreach ($checkoutGroups as $group) {
            $grandTotal += $group['total'];
            $totalItems += count($group['items']);
            foreach ($group['items'] as $item) {
                $totalQuantity += $item['quantity'];
            }
        }

        // Get user balance and address
        $user = $this->userModel->getUserById($buyerId);
        $currentBalance = $user['balance'];
        $balanceAfterCheckout = $currentBalance - $grandTotal;
        $isBalanceSufficient = $balanceAfterCheckout >= 0;

        $this->render('order/checkout', [
            'title' => 'Checkout - Nimonspedia',
            'hideNavbar' => false,
            'checkoutGroups' => $checkoutGroups,
            'grandTotal' => $grandTotal,
            'totalItems' => $totalItems,
            'totalQuantity' => $totalQuantity,
            'currentBalance' => $currentBalance,
            'balanceAfterCheckout' => $balanceAfterCheckout,
            'isBalanceSufficient' => $isBalanceSufficient,
            'shippingAddress' => $user['address'],
            'userName' => $user['name']
        ]);
    }

    public function process() {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'BUYER') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $buyerId = $_SESSION['user_id'];
        
        try {
            // Begin transaction
            $this->cartModel->db->beginTransaction();

            // Get selected items from cart
            $cartItems = $this->cartModel->getByBuyerId($buyerId);
            $selectedItems = array_filter($cartItems, function($item) {
                return $item['is_selected'] == 't' || $item['is_selected'] === true;
            });

            if (empty($selectedItems)) {
                throw new Exception('Tidak ada produk yang dipilih');
            }

            // Group by store
            $storeGroups = [];
            foreach ($selectedItems as $item) {
                $storeId = $item['store_id'];
                if (!isset($storeGroups[$storeId])) {
                    $storeGroups[$storeId] = [
                        'items' => [],
                        'total' => 0
                    ];
                }
                $storeGroups[$storeId]['items'][] = $item;
                $storeGroups[$storeId]['total'] += $item['price'] * $item['quantity'];
            }

            // Calculate grand total
            $grandTotal = 0;
            foreach ($storeGroups as $group) {
                $grandTotal += $group['total'];
            }

            // Get user data
            $user = $this->userModel->getUserById($buyerId);
            
            // Validate balance
            if ($user['balance'] < $grandTotal) {
                throw new Exception('Balance tidak mencukupi');
            }

            // Validate stock and check if products are deleted
            foreach ($selectedItems as $item) {
                $product = $this->productModel->getProductDetailById($item['product_id']);
                
                // Check if product is soft deleted
                if ($product['deleted_at'] !== null) {
                    throw new Exception('Produk "' . $product['product_name'] . '" sudah tidak tersedia');
                }
                
                // Check stock
                if ($product['stock'] < $item['quantity']) {
                    throw new Exception('Stok produk "' . $product['product_name'] . '" tidak mencukupi. Stok tersedia: ' . $product['stock']);
                }
            }

            // Deduct balance (hold balance)
            $newBalance = $user['balance'] - $grandTotal;
            $this->userModel->updateBalance($buyerId, $newBalance);

            // Create orders per store
            $orderIds = [];
            foreach ($storeGroups as $storeId => $group) {
                // Create order
                $orderId = $this->orderModel->createOrder(
                    $buyerId,
                    $storeId,
                    $group['total'],
                    $user['address']
                );
                $orderIds[] = $orderId;

                // Create order items and reduce stock
                foreach ($group['items'] as $item) {
                    // Create order item
                    $this->orderModel->createOrderItem(
                        $orderId,
                        $item['product_id'],
                        $item['quantity'],
                        $item['price']
                    );

                    // Reduce stock
                    $product = $this->productModel->getProductDetailById($item['product_id']);
                    $newStock = $product['stock'] - $item['quantity'];
                    $this->productModel->updateStock($item['product_id'], $newStock);

                    // Remove from cart
                    $this->cartModel->delete($item['cart_item_id']);
                }
            }

            // Commit transaction
            $this->cartModel->db->commit();

            $_SESSION['notification'] = 'Checkout berhasil! Order menunggu konfirmasi seller.';
            $_SESSION['notification_type'] = 'success';

            echo json_encode([
                'success' => true,
                'redirect' => '/orderhistory',
                'orderIds' => $orderIds
            ]);

        } catch (Exception $e) {
            // Rollback on error
            $this->cartModel->db->rollback();
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}

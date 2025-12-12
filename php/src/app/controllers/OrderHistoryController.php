<?php

class OrderHistoryController extends BaseController {
    private $orderModel;
    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->orderModel = new OrderModel();
        $this->userModel = new UserModel();
    }

    public function index() {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['notification'] = 'Silakan login terlebih dahulu';
            $_SESSION['notification_type'] = 'error';
            header('Location: /login');
            exit;
        }

        $buyerId = $_SESSION['user_id'];
        $status = $_GET['status'] ?? 'all';

        // Validate status parameter
        $validStatuses = ['all', 'waiting_approval', 'approved', 'on_delivery', 'received', 'rejected'];
        if (!in_array($status, $validStatuses)) {
            $status = 'all';
        }

        // Get orders with optional status filter
        $orders = $this->orderModel->getOrdersByBuyerAndStatus($buyerId, $status);

        // Get items for each order and check delivery confirmation needs
        foreach ($orders as $key => $order) {
            $orders[$key]['items'] = $this->orderModel->getOrderItems($order['order_id']);
            
            // Add image URLs for each item
            foreach ($orders[$key]['items'] as $itemKey => $item) {
                $orders[$key]['items'][$itemKey]['image_url'] = !empty($item['main_image_path'])
                    ? '/public/assets/images/products/' . $item['main_image_path']
                    : '/public/assets/images/tes.jpg';
            }
            
            // Add store logo URL
            $orders[$key]['store_logo_url'] = !empty($order['store_logo_path'])
                ? '/public/assets/images/stores/' . $order['store_logo_path']
                : '/public/assets/images/tes.jpg';
            
            // Check if needs delivery confirmation
            if ($order['status'] === 'on_delivery') {
                $orders[$key]['needs_confirmation'] = $this->orderModel->needsDeliveryConfirmation($order['order_id']);
            } else {
                $orders[$key]['needs_confirmation'] = false;
            }
        }

        // Calculate status counts for filter badges
        $allOrders = $this->orderModel->getOrdersByBuyer($buyerId);
        $statusCounts = [
            'all' => count($allOrders),
            'waiting_approval' => 0,
            'approved' => 0,
            'on_delivery' => 0,
            'received' => 0,
            'rejected' => 0
        ];

        foreach ($allOrders as $order) {
            if (isset($statusCounts[$order['status']])) {
                $statusCounts[$order['status']]++;
            }
        }

        $this->render('pages/order-history', [
            'title' => 'Riwayat Pesanan - Nimonspedia',
            'hideNavbar' => false,
            'orders' => $orders,
            'status' => $status,
            'statusCounts' => $statusCounts
        ]);
    }

    public function detail() {
        header('Content-Type: application/json');
        
        try {
            if (!isset($_SESSION['user_id'])) {
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                return;
            }

            $orderId = $_GET['id'] ?? null;
            if (!$orderId) {
                echo json_encode(['success' => false, 'message' => 'Order ID required']);
                return;
            }

            $order = $this->orderModel->getOrderById($orderId);
            if (!$order || $order['buyer_id'] != $_SESSION['user_id']) {
                echo json_encode(['success' => false, 'message' => 'Order not found']);
                return;
            }

            $order['items'] = $this->orderModel->getOrderItems($orderId);
            
            // Add image URLs for each item
            foreach ($order['items'] as $key => $item) {
                $order['items'][$key]['image_url'] = !empty($item['main_image_path'])
                    ? '/public/assets/images/products/' . $item['main_image_path']
                    : '/public/assets/images/tes.jpg';
            }
            
            // Add store logo URL
            $order['store_logo_url'] = !empty($order['store_logo_path'])
                ? '/public/assets/images/stores/' . $order['store_logo_path']
                : '/public/assets/images/tes.jpg';
            
            $order['needs_confirmation'] = false;
            
            if ($order['status'] === 'on_delivery') {
                $order['needs_confirmation'] = $this->orderModel->needsDeliveryConfirmation($orderId);
            }

            echo json_encode(['success' => true, 'order' => $order]);
        } catch (Exception $e) {
            error_log("OrderHistory detail error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Internal server error: ' . $e->getMessage()]);
        }
    }

    public function confirmDelivery() {
        header('Content-Type: application/json');
        
        try {
            if (!isset($_SESSION['user_id'])) {
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                return;
            }

            $input = file_get_contents('php://input');
            $data = json_decode($input, true);
            $orderId = $data['order_id'] ?? null;

            if (!$orderId) {
                echo json_encode(['success' => false, 'message' => 'Order ID required']);
                return;
            }

            // Verify order belongs to user
            $order = $this->orderModel->getOrderById($orderId);
            if (!$order || $order['buyer_id'] != $_SESSION['user_id']) {
                echo json_encode(['success' => false, 'message' => 'Order not found']);
                return;
            }

            // Verify order is on_delivery
            if ($order['status'] !== 'on_delivery') {
                echo json_encode(['success' => false, 'message' => 'Order is not on delivery']);
                return;
            }

            // Confirm delivery
            $this->orderModel->confirmDelivery($orderId);
            
            // Add balance to store
            $this->orderModel->addStoreBalance($order['store_id'], $order['total_price']);
            
            // Send push notification to seller
            $orderItems = $this->orderModel->getOrderItems($orderId);
            $productName = !empty($orderItems) ? $orderItems[0]['product_name'] : 'Produk';
            
            // Get seller_id from store
            $storeModel = new StoreModel();
            $store = $storeModel->getStoreById($order['store_id']);
            if ($store) {
                sendOrderPushNotification(
                    $orderId,
                    $order['buyer_id'],
                    $store['user_id'],
                    'received',
                    $productName,
                    $order['total_price']
                );
            }
            
            echo json_encode(['success' => true, 'message' => 'Order confirmed as received']);
        } catch (Exception $e) {
            error_log("OrderHistory confirmDelivery error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Internal server error: ' . $e->getMessage()]);
        }
    }
}
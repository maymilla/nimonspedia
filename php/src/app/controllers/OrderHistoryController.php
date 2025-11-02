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
            $this->redirect('/login');
        }

        $buyerId = $_SESSION['user_id'];
        $status = $_GET['status'] ?? 'all';

        // Get orders with optional status filter
        $orders = $this->orderModel->getOrdersByBuyerAndStatus($buyerId, $status);

        // Get items for each order and check delivery confirmation needs
        foreach ($orders as $key => $order) {
            $orders[$key]['items'] = $this->orderModel->getOrderItems($order['order_id']);
            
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
        try {
            if (!isset($_SESSION['user_id'])) {
                $this->json(['success' => false, 'message' => 'Unauthorized'], 401);
                return;
            }

            $orderId = $_GET['id'] ?? null;
            if (!$orderId) {
                $this->json(['success' => false, 'message' => 'Order ID required'], 400);
                return;
            }

            $order = $this->orderModel->getOrderById($orderId);
            if (!$order || $order['buyer_id'] != $_SESSION['user_id']) {
                $this->json(['success' => false, 'message' => 'Order not found'], 404);
                return;
            }

            $order['items'] = $this->orderModel->getOrderItems($orderId);
            $order['needs_confirmation'] = false;
            
            if ($order['status'] === 'on_delivery') {
                $order['needs_confirmation'] = $this->orderModel->needsDeliveryConfirmation($orderId);
            }

            $this->json(['success' => true, 'order' => $order]);
        } catch (Exception $e) {
            error_log("OrderHistory detail error: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Internal server error: ' . $e->getMessage()], 500);
        }
    }

    public function confirmDelivery() {
        try {
            if (!isset($_SESSION['user_id'])) {
                $this->json(['success' => false, 'message' => 'Unauthorized'], 401);
                return;
            }

            $input = file_get_contents('php://input');
            $data = json_decode($input, true);
            $orderId = $data['order_id'] ?? null;

            if (!$orderId) {
                $this->json(['success' => false, 'message' => 'Order ID required'], 400);
                return;
            }

            // Verify order belongs to user
            $order = $this->orderModel->getOrderById($orderId);
            if (!$order || $order['buyer_id'] != $_SESSION['user_id']) {
                $this->json(['success' => false, 'message' => 'Order not found'], 404);
                return;
            }

            // Verify order is on_delivery
            if ($order['status'] !== 'on_delivery') {
                $this->json(['success' => false, 'message' => 'Order is not on delivery'], 400);
                return;
            }

            $this->orderModel->confirmDelivery($orderId);
            $this->json(['success' => true, 'message' => 'Order confirmed as received']);
        } catch (Exception $e) {
            error_log("OrderHistory confirmDelivery error: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Internal server error: ' . $e->getMessage()], 500);
        }
    }
}
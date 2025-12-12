<?php

class OrderManagementController extends BaseController {
    private $orderModel;
    private $storeModel;

    public function __construct() {
        parent::__construct();
        $this->orderModel = new OrderModel();
        $this->storeModel = new StoreModel();
    }

    public function index() {
        // Check if user is logged in as seller
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'SELLER') {
            $_SESSION['notification'] = 'Silakan login sebagai seller terlebih dahulu';
            $_SESSION['notification_type'] = 'error';
            header('Location: /login');
            exit;
        }

        $userId = $_SESSION['user_id'];
        
        // Get seller's store
        $store = $this->storeModel->getStoreByUserId($userId);
        if (!$store) {
            $_SESSION['notification'] = 'Toko tidak ditemukan';
            $_SESSION['notification_type'] = 'error';
            header('Location: /dashboard');
            exit;
        }

        $storeId = $store['store_id'];
        $status = $_GET['status'] ?? 'all';
        $search = $_GET['search'] ?? null;
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 12;
        
        // Validate status parameter
        $validStatuses = ['all', 'waiting_approval', 'approved', 'on_delivery', 'received', 'rejected'];
        if (!in_array($status, $validStatuses)) {
            $status = 'all';
        }
        
        // Validate perPage
        if (!in_array($perPage, [4, 8, 12, 20])) {
            $perPage = 12;
        }

        $offset = ($page - 1) * $perPage;

        // Get orders with pagination
        $orders = $this->orderModel->getOrdersByStore($storeId, $status, $search, $perPage, $offset);
        
        // Get items for each order
        foreach ($orders as $key => $order) {
            $orders[$key]['items'] = $this->orderModel->getOrderItems($order['order_id']);
            
            // Add image URLs for each item
            foreach ($orders[$key]['items'] as $itemKey => $item) {
                $orders[$key]['items'][$itemKey]['image_url'] = !empty($item['main_image_path'])
                    ? '/public/assets/images/products/' . $item['main_image_path']
                    : '/public/assets/images/tes.jpg';
            }
        }

        // Get total count for pagination
        $totalOrders = $this->orderModel->getOrdersCountByStore($storeId, $status, $search);
        $totalPages = ceil($totalOrders / $perPage);

        // Get status counts for filter badges
        $statusCounts = $this->orderModel->getStatusCounts($storeId);

        $this->render('pages/order-management', [
            'title' => 'Kelola Pesanan - Nimonspedia',
            'hideNavbar' => false,
            'orders' => $orders,
            'status' => $status,
            'search' => $search,
            'statusCounts' => $statusCounts,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'perPage' => $perPage,
            'totalOrders' => $totalOrders,
            'storeName' => $store['store_name']
        ]);
    }

    public function detail() {
        header('Content-Type: application/json');
        
        try {
            if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'SELLER') {
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                return;
            }

            $orderId = $_GET['id'] ?? null;
            if (!$orderId) {
                echo json_encode(['success' => false, 'message' => 'Order ID required']);
                return;
            }

            // Get seller's store
            $store = $this->storeModel->getStoreByUserId($_SESSION['user_id']);
            if (!$store) {
                echo json_encode(['success' => false, 'message' => 'Store not found']);
                return;
            }

            $order = $this->orderModel->getOrderById($orderId);
            if (!$order || $order['store_id'] != $store['store_id']) {
                echo json_encode(['success' => false, 'message' => 'Order not found']);
                return;
            }

            $order['items'] = $this->orderModel->getOrderItems($orderId);

            echo json_encode(['success' => true, 'order' => $order]);
        } catch (Exception $e) {
            error_log("OrderManagement detail error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Internal server error']);
        }
    }

    public function approve() {
        header('Content-Type: application/json');
        
        try {
            if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'SELLER') {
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

            // Get seller's store
            $store = $this->storeModel->getStoreByUserId($_SESSION['user_id']);
            if (!$store) {
                echo json_encode(['success' => false, 'message' => 'Store not found']);
                return;
            }

            // Verify order belongs to seller's store
            $order = $this->orderModel->getOrderById($orderId);
            if (!$order || $order['store_id'] != $store['store_id']) {
                echo json_encode(['success' => false, 'message' => 'Order not found']);
                return;
            }

            // Verify order is waiting_approval
            if ($order['status'] !== 'waiting_approval') {
                echo json_encode(['success' => false, 'message' => 'Order cannot be approved']);
                return;
            }

            $this->orderModel->approveOrder($orderId);
            
            // Send push notification to buyer
            $orderItems = $this->orderModel->getOrderItems($orderId);
            $productName = !empty($orderItems) ? $orderItems[0]['product_name'] : 'Produk';
            sendOrderPushNotification(
                $orderId,
                $order['buyer_id'],
                $_SESSION['user_id'],
                'approved',
                $productName,
                $order['total_price']
            );
            
            $_SESSION['notification'] = 'Pesanan berhasil disetujui!';
            $_SESSION['notification_type'] = 'success';
            
            echo json_encode(['success' => true, 'redirect' => '/ordermanagement?status=all']);
        } catch (Exception $e) {
            error_log("OrderManagement approve error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Internal server error']);
        }
    }

    public function reject() {
        header('Content-Type: application/json');
        
        try {
            if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'SELLER') {
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                return;
            }

            $input = file_get_contents('php://input');
            $data = json_decode($input, true);
            $orderId = $data['order_id'] ?? null;
            $rejectReason = trim($data['reject_reason'] ?? '');

            if (!$orderId) {
                echo json_encode(['success' => false, 'message' => 'Order ID required']);
                return;
            }

            if (empty($rejectReason)) {
                echo json_encode(['success' => false, 'message' => 'Reject reason required']);
                return;
            }

            // Get seller's store
            $store = $this->storeModel->getStoreByUserId($_SESSION['user_id']);
            if (!$store) {
                echo json_encode(['success' => false, 'message' => 'Store not found']);
                return;
            }

            // Verify order belongs to seller's store
            $order = $this->orderModel->getOrderById($orderId);
            if (!$order || $order['store_id'] != $store['store_id']) {
                echo json_encode(['success' => false, 'message' => 'Order not found']);
                return;
            }

            // Begin transaction
            $this->orderModel->db->beginTransaction();

            $result = $this->orderModel->rejectOrder($orderId, $rejectReason);
            
            if (!$result) {
                $this->orderModel->db->rollback();
                echo json_encode(['success' => false, 'message' => 'Failed to reject order']);
                return;
            }

            // Commit transaction
            $this->orderModel->db->commit();
            
            // Send push notification to buyer
            $orderItems = $this->orderModel->getOrderItems($orderId);
            $productName = !empty($orderItems) ? $orderItems[0]['product_name'] : 'Produk';
            sendOrderPushNotification(
                $orderId,
                $order['buyer_id'],
                $_SESSION['user_id'],
                'rejected',
                $productName,
                $order['total_price'],
                $rejectReason
            );

            $_SESSION['notification'] = 'Pesanan berhasil ditolak. Balance buyer telah dikembalikan.';
            $_SESSION['notification_type'] = 'success';

            echo json_encode(['success' => true, 'redirect' => '/ordermanagement?status=all']);
        } catch (Exception $e) {
            if (isset($this->orderModel->db)) {
                $this->orderModel->db->rollback();
            }
            error_log("OrderManagement reject error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Internal server error']);
        }
    }

    public function setDelivery() {
        header('Content-Type: application/json');
        
        try {
            if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'SELLER') {
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                return;
            }

            $input = file_get_contents('php://input');
            $data = json_decode($input, true);
            $orderId = $data['order_id'] ?? null;
            $deliveryTime = $data['delivery_time'] ?? null;

            if (!$orderId) {
                echo json_encode(['success' => false, 'message' => 'Order ID required']);
                return;
            }

            if (!$deliveryTime) {
                echo json_encode(['success' => false, 'message' => 'Delivery time required']);
                return;
            }

            // Get seller's store
            $store = $this->storeModel->getStoreByUserId($_SESSION['user_id']);
            if (!$store) {
                echo json_encode(['success' => false, 'message' => 'Store not found']);
                return;
            }

            // Verify order belongs to seller's store
            $order = $this->orderModel->getOrderById($orderId);
            if (!$order || $order['store_id'] != $store['store_id']) {
                echo json_encode(['success' => false, 'message' => 'Order not found']);
                return;
            }

            // Verify order is approved
            if ($order['status'] !== 'approved') {
                echo json_encode(['success' => false, 'message' => 'Order must be approved first']);
                return;
            }

            $this->orderModel->setDelivery($orderId, $deliveryTime);
            
            // Send push notification to buyer
            $orderItems = $this->orderModel->getOrderItems($orderId);
            $productName = !empty($orderItems) ? $orderItems[0]['product_name'] : 'Produk';
            sendOrderPushNotification(
                $orderId,
                $order['buyer_id'],
                $_SESSION['user_id'],
                'on_delivery',
                $productName,
                $order['total_price']
            );
            
            $_SESSION['notification'] = 'Barang berhasil dikirim!';
            $_SESSION['notification_type'] = 'success';
            
            echo json_encode(['success' => true, 'redirect' => '/ordermanagement?status=all']);
        } catch (Exception $e) {
            error_log("OrderManagement setDelivery error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Internal server error']);
        }
    }
}
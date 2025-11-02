<?php

class OrderModel {
    public $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function createOrder($buyerId, $storeId, $totalPrice, $shippingAddress) {
        $sql = "INSERT INTO orders (buyer_id, store_id, total_price, shipping_address, status)
                VALUES (?, ?, ?, ?, 'waiting_approval')
                RETURNING order_id";
        $stmt = $this->db->query($sql, [$buyerId, $storeId, $totalPrice, $shippingAddress]);
        $result = $stmt->fetch();
        return $result['order_id'];
    }

    public function createOrderItem($orderId, $productId, $quantity, $priceAtOrder) {
        $subtotal = $quantity * $priceAtOrder;
        $sql = "INSERT INTO order_items (order_id, product_id, quantity, price_at_order, subtotal)
                VALUES (?, ?, ?, ?, ?)";
        return $this->db->query($sql, [$orderId, $productId, $quantity, $priceAtOrder, $subtotal]);
    }

    public function getOrdersByBuyer($buyerId) {
        $sql = "SELECT o.*, s.store_name, s.store_logo_path,
                COUNT(oi.order_item_id) as item_count
                FROM orders o
                JOIN store s ON o.store_id = s.store_id
                LEFT JOIN order_items oi ON o.order_id = oi.order_id
                WHERE o.buyer_id = ?
                GROUP BY o.order_id, s.store_name, s.store_logo_path
                ORDER BY o.created_at DESC";
        return $this->db->query($sql, [$buyerId])->fetchAll();
    }

    public function getOrderById($orderId) {
        $sql = "SELECT o.*, s.store_name, s.store_logo_path, u.name as buyer_name
                FROM orders o
                JOIN store s ON o.store_id = s.store_id
                JOIN \"User\" u ON o.buyer_id = u.user_id
                WHERE o.order_id = ?";
        $stmt = $this->db->query($sql, [$orderId]);
        return $stmt->fetch();
    }

    public function getOrderItems($orderId) {
        $sql = "SELECT oi.*, p.product_name, p.main_image_path
                FROM order_items oi
                JOIN product p ON oi.product_id = p.product_id
                WHERE oi.order_id = ?";
        return $this->db->query($sql, [$orderId])->fetchAll();
    }

    public function getOrdersByBuyerAndStatus($buyerId, $status = null) {
        if ($status && $status !== 'all') {
            $sql = "SELECT o.*, s.store_name, s.store_logo_path,
                    COUNT(oi.order_item_id) as item_count
                    FROM orders o
                    JOIN store s ON o.store_id = s.store_id
                    LEFT JOIN order_items oi ON o.order_id = oi.order_id
                    WHERE o.buyer_id = ? AND o.status = ?
                    GROUP BY o.order_id, s.store_name, s.store_logo_path
                    ORDER BY o.created_at DESC";
            return $this->db->query($sql, [$buyerId, $status])->fetchAll();
        } else {
            return $this->getOrdersByBuyer($buyerId);
        }
    }

    public function confirmDelivery($orderId) {
        $sql = "UPDATE orders 
                SET status = 'received', received_at = CURRENT_TIMESTAMP
                WHERE order_id = ? AND status = 'on_delivery'";
        return $this->db->query($sql, [$orderId]);
    }

    public function needsDeliveryConfirmation($orderId) {
        $sql = "SELECT * FROM orders 
                WHERE order_id = ? 
                AND status = 'on_delivery' 
                AND delivery_time < CURRENT_TIMESTAMP";
        $stmt = $this->db->query($sql, [$orderId]);
        return $stmt->fetch() !== false;
    }

    // Order Management (Seller) methods
    public function getOrdersByStore($storeId, $status = null, $search = null, $limit = 12, $offset = 0) {
        $params = [$storeId];
        $conditions = ["o.store_id = ?"];

        if ($status && $status !== 'all') {
            $conditions[] = "o.status = ?";
            $params[] = $status;
        }

        if ($search) {
            $conditions[] = "(CAST(o.order_id AS TEXT) LIKE ? OR LOWER(u.name) LIKE LOWER(?))";
            $searchParam = "%{$search}%";
            $params[] = $searchParam;
            $params[] = $searchParam;
        }

        $whereClause = implode(' AND ', $conditions);

        $sql = "SELECT o.*, u.name as buyer_name, u.email as buyer_email,
                COUNT(oi.order_item_id) as item_count
                FROM orders o
                JOIN \"User\" u ON o.buyer_id = u.user_id
                LEFT JOIN order_items oi ON o.order_id = oi.order_id
                WHERE {$whereClause}
                GROUP BY o.order_id, u.name, u.email
                ORDER BY o.created_at DESC
                LIMIT ? OFFSET ?";
        
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->query($sql, $params)->fetchAll();
    }

    public function getOrdersCountByStore($storeId, $status = null, $search = null) {
        $params = [$storeId];
        $conditions = ["o.store_id = ?"];

        if ($status && $status !== 'all') {
            $conditions[] = "o.status = ?";
            $params[] = $status;
        }

        if ($search) {
            $conditions[] = "(CAST(o.order_id AS TEXT) LIKE ? OR LOWER(u.name) LIKE LOWER(?))";
            $searchParam = "%{$search}%";
            $params[] = $searchParam;
            $params[] = $searchParam;
        }

        $whereClause = implode(' AND ', $conditions);

        $sql = "SELECT COUNT(DISTINCT o.order_id) as total
                FROM orders o
                JOIN \"User\" u ON o.buyer_id = u.user_id
                WHERE {$whereClause}";
        
        $stmt = $this->db->query($sql, $params);
        $result = $stmt->fetch();
        return (int)$result['total'];
    }

    public function getStatusCounts($storeId) {
        $sql = "SELECT status, COUNT(*) as count
                FROM orders
                WHERE store_id = ?
                GROUP BY status";
        $results = $this->db->query($sql, [$storeId])->fetchAll();
        
        $counts = [
            'all' => 0,
            'waiting_approval' => 0,
            'approved' => 0,
            'on_delivery' => 0,
            'received' => 0,
            'rejected' => 0
        ];

        foreach ($results as $row) {
            $counts[$row['status']] = (int)$row['count'];
            $counts['all'] += (int)$row['count'];
        }

        return $counts;
    }

    public function approveOrder($orderId) {
        $sql = "UPDATE orders 
                SET status = 'approved', confirmed_at = CURRENT_TIMESTAMP
                WHERE order_id = ? AND status = 'waiting_approval'";
        return $this->db->query($sql, [$orderId]);
    }

    public function rejectOrder($orderId, $rejectReason) {
        // Get order details
        $order = $this->getOrderById($orderId);
        if (!$order || $order['status'] !== 'waiting_approval') {
            return false;
        }

        // Update order status
        $sql = "UPDATE orders 
                SET status = 'rejected', reject_reason = ?
                WHERE order_id = ? AND status = 'waiting_approval'";
        $this->db->query($sql, [$rejectReason, $orderId]);

        // Refund buyer balance
        $refundSql = "UPDATE \"User\" 
                      SET balance = balance + ?
                      WHERE user_id = ?";
        $this->db->query($refundSql, [$order['total_price'], $order['buyer_id']]);

        // Restore product stock
        $items = $this->getOrderItems($orderId);
        foreach ($items as $item) {
            $updateStockSql = "UPDATE product 
                              SET stock = stock + ?
                              WHERE product_id = ?";
            $this->db->query($updateStockSql, [$item['quantity'], $item['product_id']]);
        }

        return true;
    }

    public function setDelivery($orderId, $deliveryTime) {
        $sql = "UPDATE orders 
                SET status = 'on_delivery', delivery_time = ?
                WHERE order_id = ? AND status = 'approved'";
        return $this->db->query($sql, [$deliveryTime, $orderId]);
    }

    public function addStoreBalance($storeId, $amount) {
        $sql = "UPDATE store 
                SET balance = balance + ?
                WHERE store_id = ?";
        return $this->db->query($sql, [$amount, $storeId]);
    }
}

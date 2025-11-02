<?php

class OrderModel {
    private $db;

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
}

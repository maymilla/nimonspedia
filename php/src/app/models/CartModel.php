<?php

class CartModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getByBuyerId($buyerId) {
        $sql = "SELECT ci.*, p.product_name, p.price, p.stock, p.main_image_path, s.store_name
                FROM cart_item ci
                JOIN product p ON ci.product_id = p.product_id
                JOIN store s ON p.store_id = s.store_id
                WHERE ci.buyer_id = ?
                ORDER BY ci.created_at DESC";
        return $this->db->query($sql, [$buyerId])->fetchAll();
    }

    public function getByBuyerAndProduct($buyerId, $productId) {
        $sql = "SELECT * FROM cart_item 
                WHERE buyer_id = ? AND product_id = ?";
        $stmt = $this->db->query($sql, [$buyerId, $productId]);
        return $stmt->fetch();
    }

    public function add($data) {
        $sql = "INSERT INTO cart_item (buyer_id, product_id, quantity)
                VALUES (?, ?, ?)";
        return $this->db->query($sql, [
            $data['buyer_id'],
            $data['product_id'],
            $data['quantity']
        ]);
    }

    public function updateQuantity($cartItemId, $quantity) {
        $sql = "UPDATE cart_item 
                SET quantity = ?, updated_at = CURRENT_TIMESTAMP
                WHERE cart_item_id = ?";
        return $this->db->query($sql, [$quantity, $cartItemId]);
    }
 
    public function delete($cartItemId) {
        $sql = "DELETE FROM cart_item WHERE cart_item_id = ?";
        return $this->db->query($sql, [$cartItemId]);
    }

    public function getCartCount($buyerId) {
        $sql = "SELECT COALESCE(SUM(quantity), 0) as total
                FROM cart_item
                WHERE buyer_id = ?";
        $stmt = $this->db->query($sql, [$buyerId]);
        $result = $stmt->fetch();
        return $result['total'];
    }
}

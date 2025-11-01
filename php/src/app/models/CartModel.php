<?php

class CartModel {
    public $db; // Changed to public for transaction access

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getByBuyerId($buyerId) {
        $sql = "SELECT ci.*, p.product_name, p.price, p.stock, p.main_image_path, p.store_id,
                s.store_name, s.store_logo_path
                FROM cart_item ci
                JOIN product p ON ci.product_id = p.product_id
                JOIN store s ON p.store_id = s.store_id
                WHERE ci.buyer_id = ?
                ORDER BY s.store_name, ci.created_at DESC";
        return $this->db->query($sql, [$buyerId])->fetchAll();
    }

    public function updateSelected($cartItemId, $isSelected) {
        $sql = "UPDATE cart_item 
                SET is_selected = ?, updated_at = CURRENT_TIMESTAMP
                WHERE cart_item_id = ?";
        $pgBool = $isSelected ? 't' : 'f';
        return $this->db->query($sql, [$pgBool, $cartItemId]);
    }

    public function updateSelectedByBuyerId($buyerId, $isSelected) {
        $sql = "UPDATE cart_item 
                SET is_selected = ?, updated_at = CURRENT_TIMESTAMP
                WHERE buyer_id = ?";
        $pgBool = $isSelected ? 't' : 'f';
        return $this->db->query($sql, [$pgBool, $buyerId]);
    }

    public function getGroupedByStore($buyerId) {
        $items = $this->getByBuyerId($buyerId);
        $grouped = [];
        
        foreach ($items as $item) {
            $storeId = $item['store_id'];
            if (!isset($grouped[$storeId])) {
                $grouped[$storeId] = [
                    'store_id' => $storeId,
                    'store_name' => $item['store_name'],
                    'store_logo_path' => $item['store_logo_path'],
                    'items' => [],
                    'total' => 0
                ];
            }
            $subtotal = $item['price'] * $item['quantity'];
            $item['subtotal'] = $subtotal;
            $grouped[$storeId]['items'][] = $item;
            $grouped[$storeId]['total'] += $subtotal;
        }
        
        return array_values($grouped);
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

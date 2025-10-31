<?php

class CategoryModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM category")->fetchAll();
    }

    public function getCategoryIdByProductId($product_id) {
        return $result = $this->db->query("SELECT category_id FROM category_item WHERE product_id = ?", [$product_id])->fetchAll();
    }

    public function addProductCategory($category_id, $product_id) {
        if (empty($category_id) || empty($product_id)) return false;

        $sql = "INSERT INTO category_item (category_id, product_id) VALUES (?, ?)";
        $stmt = $this->db->query($sql, [$category_id, $product_id]);
        if ($stmt) {
            try {
                return ($stmt->rowCount() > 0);
            } catch (Exception $e) {
                return true;
            }
        }
        return false;
    }

    public function updateCategoryByProductId($category_id, $product_id) {
        if (empty($category_id) || empty($product_id)) return false;

        $sql = "UPDATE category_item SET category_id = ? WHERE product_id = ?";
        $stmt = $this->db->query($sql, [$category_id, $product_id]);

        if ($stmt) {
            try {
                return ($stmt->rowCount() > 0);
            } catch (Exception $e) {
                return true; 
            }
        }

        return false;
    }

}
<?php

class ProductModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM product")->fetchAll();
    }

    public function getAllWithStoreAndCategory() {
        $sql = "SELECT p.*, s.store_name, c.name AS category_name
                FROM product p
                JOIN store s ON p.store_id = s.store_id
                JOIN category_item ci ON p.product_id = ci.product_id
                JOIN category c ON ci.category_id = c.category_id
                ";
        return $this->db->query($sql)->fetchAll();
    }


    public function getById($id) {
        $stmt = $this->db->query("SELECT * FROM product WHERE product_id = ?", [$id]);
        return $stmt->fetch();
    }

    public function getProductDetailById($id) {
        $sql = "SELECT 
                    p.*,
                    s.store_name,
                    s.store_description,
                    s.store_logo_path,
                    c.name AS category_name
                FROM product p
                JOIN store s ON p.store_id = s.store_id
                LEFT JOIN category_item ci ON p.product_id = ci.product_id
                LEFT JOIN category c ON ci.category_id = c.category_id
                WHERE p.product_id = ? AND p.deleted_at IS NULL
                LIMIT 1";
        $stmt = $this->db->query($sql, [$id]);
        return $stmt->fetch();
    }

    public function getByStoreId($storeId) {
        $stmt = $this->db->query("SELECT p.*, c.name As category_name FROM product p JOIN category_item ci ON p.product_id = ci.product_id JOIN category c ON ci.category_id = c.category_id WHERE store_id = ?", [$storeId]);
        return $stmt->fetchAll();
    }

    public function add($data) {
        return $this->db->query(
            "INSERT INTO product (store_id, product_name, description, price, stock, main_image_path)
            VALUES (?, ?, ?, ?, ?, ?)",
            [
                $data['store_id'],
                $data['product_name'],
                $data['description'],
                $data['price'],
                $data['stock'],
                $data['main_image_path']
            ]
        );
    }

    public function update($id, $data) {
        return $this->db->query(
            "UPDATE product 
            SET store_id = ?, product_name = ?, description = ?, price = ?, stock = ?, main_image_path = ?
            WHERE product_id = ?",
            [
                $data['store_id'],
                $data['product_name'],
                $data['description'],
                $data['price'],
                $data['stock'],
                $data['main_image_path'],
                $id
            ]
        );
    }

    public function delete($id) {
        $stmt = $this->db->query("DELETE FROM product WHERE product_id = ?");
        return $stmt->execute([$id]);
    }
}
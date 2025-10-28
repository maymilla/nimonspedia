<?php

class ProductModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM product")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->query("SELECT * FROM product WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByStoreId($storeId) {
        $stmt = $this->db->query("SELECT * FROM product WHERE store_id = ?");
        $stmt->execute([$storeId]);
        return $stmt->fetchAll();
    }

    public function add($data) {
        $stmt = $this->db->query("INSERT INTO product (store_id, product_name, description, price, stock, main_image_path)
                                    VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['store_id'],
            $data['product_name'],
            $data['description'],
            $data['price'],
            $data['stock'],
            $data['main_image_path']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->db->query("UPDATE product 
                                    SET store_id = ?, product_name = ?, description = ?, price = ?, stock = ?, main_image_path = ?
                                    WHERE id=?");
        return $stmt->execute([
            $data['store_id'],
            $data['product_name'],
            $data['description'],
            $data['price'],
            $data['stock'],
            $data['main_image_path'],
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->query("DELETE FROM product WHERE id=?");
        return $stmt->execute([$id]);
    }
}


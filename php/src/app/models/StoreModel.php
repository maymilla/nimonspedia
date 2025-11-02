<?php

class StoreModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM store")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->query("SELECT * FROM store WHERE store_id = ?", [$id]);
        return $stmt->fetch();
    }

    public function getStoreByUserId($userId) {
        $stmt = $this->db->query("SELECT * FROM store WHERE user_id = ?", [$userId]);
        return $stmt->fetch();
    }

    public function add($data) {
        $stmt = $this->db->query(
            "INSERT INTO store (user_id, store_name, store_description, store_logo_path, balance, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, NOW(), NOW())", [
            $data['user_id'],
            $data['store_name'],
            $data['store_description'],
            isset($data['store_logo_path']) ? $data['store_logo_path'] : null,
            isset($data['balance']) ? $data['balance'] : 0]
        );

        return $stmt->execute();
    }

    public function update($id, $data) {
        $stmt = $this->db->query(
            "UPDATE store
             SET user_id = ?, store_name = ?, store_description = ?, store_logo_path = ?, balance = ?, updated_at = NOW()
             WHERE store_id = ?"
        );

        return $stmt->execute([
            $data['user_id'],
            $data['store_name'],
            $data['store_description'],
            isset($data['store_logo_path']) ? $data['store_logo_path'] : null,
            isset($data['balance']) ? $data['balance'] : 0,
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->query("DELETE FROM store WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function isStoreNameTaken($storeName) {
        $stmt = $this->db->query(
            'SELECT COUNT(*) as count FROM store WHERE store_name = ?',
            [$storeName]
        );
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
}


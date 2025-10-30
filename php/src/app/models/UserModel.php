<?php
class UserModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll() {
        return $this->db->query('SELECT * FROM "User"')->fetchAll();
    }

    public function isUsernameExists($username) {
        $stmt = $this->db->query(
            'SELECT COUNT(*) as count FROM "User" WHERE name = ?',
            [$username]
        );
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    public function isEmailExists($email) {
        $stmt = $this->db->query(
            'SELECT COUNT(*) as count FROM "User" WHERE email = ?',
            [$email]
        );
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    public function getUserByUsername($username) {
        $stmt = $this->db->query(
            'SELECT * FROM "User" WHERE name = ?',
            [$username]
        );
        return $stmt->fetch();
    }

    public function getAvatarPathByUserId($userId) {
        $stmt = $this->db->query(
            'SELECT store_logo_path FROM Store WHERE user_id = ?',
            [$userId]
        );
        $result = $stmt->fetch();
        return $result ? $result['store_logo_path'] : null;
    }

    public function addUser($email, $password, $role, $name, $address) {
        $stmt = $this->db->query(
            'INSERT INTO "User" (email, password, role, name, address) VALUES (?,?,?,?,?)',
            [$email, $password, $role, $name, $address]
        );

        // return user id yang baru ditambahkan
        return $this->db->lastInsertId();
    }

    public function addStore($user_id, $store_name, $store_description, $store_logo_path) {
        $stmt = $this->db->query(
            'INSERT INTO Store (user_id, store_name, store_description, store_logo_path) VALUES (?,?,?,?)',
            [$user_id, $store_name, $store_description, $store_logo_path]
        );

        return $this->db->lastInsertId();
    }

    public function getUsernameById($userId) {
        $stmt = $this->db->query(
            'SELECT name FROM "User" WHERE user_id = ?',
            [$userId]
        );
        $result = $stmt->fetch();
        return $result ? $result['name'] : null;
    }

    public function getEmailById($userId) {
        $stmt = $this->db->query(
            'SELECT email FROM "User" WHERE user_id = ?',
            [$userId]
        );
        $result = $stmt->fetch();
        return $result ? $result['email'] : null;
    }

    public function getAddressById($userId) {
        $stmt = $this->db->query(
            'SELECT address FROM "User" WHERE user_id = ?',
            [$userId]
        );
        $result = $stmt->fetch();
        return $result ? $result['address'] : null;
    }

    public function getPasswordById($userId) {
        $stmt = $this->db->query(
            'SELECT password FROM "User" WHERE user_id = ?',
            [$userId]
        );
        $result = $stmt->fetch();
        return $result ? $result['password'] : null;
    }

    public function updateUsername($userId, $newUsername) {
        $stmt = $this->db->query(
            'UPDATE "User" SET name = ? WHERE user_id = ?',
            [$newUsername, $userId]
        );
    }

    public function updateAddress($userId, $newAddress) {
        $stmt = $this->db->query(
            'UPDATE "User" SET address = ? WHERE user_id = ?',
            [$newAddress, $userId]
        );
    }

    public function updatePassword($userId, $newPassword) {
        $stmt = $this->db->query(
            'UPDATE "User" SET password = ? WHERE user_id = ?',
            [$newPassword, $userId]
        );
    }

}
?>



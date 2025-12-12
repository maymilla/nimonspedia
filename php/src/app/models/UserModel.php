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

    public function getUserByEmail($email) {
        $stmt = $this->db->query(
            'SELECT * FROM "User" WHERE email = ?',
            [$email]
        );
        return $stmt->fetch();
    }

    public function getPushPreferences($userId) {
        $stmt = $this->db->query(
            'SELECT chat_enabled, auction_enabled, order_enabled FROM Push_Preferences WHERE user_id = ?',
            [$userId]
        );
        $result = $stmt->fetch();

        if ($result) {
            return [
                'chat_enabled' => (bool) $result['chat_enabled'],
                'auction_enabled' => (bool) $result['auction_enabled'],
                'order_enabled' => (bool) $result['order_enabled'],
            ];
        }

        return [
            'chat_enabled' => true,
            'auction_enabled' => true,
            'order_enabled' => true,
        ];
    }

    public function updatePushPreferences($userId, $chatEnabled, $auctionEnabled, $orderEnabled) {
        // explicit boolean casting to avoid empty-string issues on PostgreSQL
        $chatVal = $chatEnabled ? 'true' : 'false';
        $auctionVal = $auctionEnabled ? 'true' : 'false';
        $orderVal = $orderEnabled ? 'true' : 'false';

        $this->db->query(
            'INSERT INTO Push_Preferences (user_id, chat_enabled, auction_enabled, order_enabled)
             VALUES (?, ?, ?, ?)
             ON CONFLICT (user_id) DO UPDATE SET
                 chat_enabled = EXCLUDED.chat_enabled,
                 auction_enabled = EXCLUDED.auction_enabled,
                 order_enabled = EXCLUDED.order_enabled,
                 updated_at = now()',
            [$userId, $chatVal, $auctionVal, $orderVal]
        );
    }

    public function createDefaultPushPreferences($userId) {
        $this->db->query(
            'INSERT INTO Push_Preferences (user_id, chat_enabled, auction_enabled, order_enabled)
             VALUES (?, TRUE, TRUE, TRUE)',
            [$userId]
        );
    }

    public function createDefaultUserFeatureAccess($userId) {
        $features = ['checkout_enabled', 'chat_enabled', 'auction_enabled'];
        foreach ($features as $feature) {
            $this->db->query(
                'INSERT INTO User_Feature_Access (user_id, feature_name, is_enabled, reason)
                 VALUES (?, ?, TRUE, NULL)',
                [$userId, $feature]
            );
        }
    }

    public function getAvatarPathByUserId($userId) {
        $stmt = $this->db->query(
            'SELECT user_logo_path FROM "User" WHERE user_id = ?',
            [$userId]
        );
        $result = $stmt->fetch();
        return $result ? $result['user_logo_path'] : null;
    }

    // public function getAvatarPathByUserId($userId) {
    //     $stmt = $this->db->query(
    //         'SELECT store_logo_path FROM Store WHERE user_id = ?',
    //         [$userId]
    //     );
    //     $result = $stmt->fetch();
    //     return $result ? $result['store_logo_path'] : null;
    // }

    public function addUser($email, $password, $role, $name, $address) {
        $defaultAvatarPath = "/public/assets/default-avatar.webp";
        $stmt = $this->db->query(
            'INSERT INTO "User" (email, password, role, name, address, user_logo_path) VALUES (?,?,?,?,?,?)',
            [$email, $password, $role, $name, $address, $defaultAvatarPath]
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

    public function updateAvatar($userId, $newAvatarPath) {
        $stmt = $this->db->query(
            'UPDATE "User" SET user_logo_path = ? WHERE user_id = ?',
            [$newAvatarPath, $userId]
        );
    }

    public function updateLogo($storeId, $newLogoPath) {
        $stmt = $this->db->query(
            'UPDATE store SET store_logo_path = ? WHERE store_id = ?',
            [$newLogoPath, $storeId]
        );
    }

    public function updatePassword($userId, $newPassword) {
        $stmt = $this->db->query(
            'UPDATE "User" SET password = ? WHERE user_id = ?',
            [$newPassword, $userId]
        );
    }

    public function getStoreNameByUserId($userId) {
        $stmt = $this->db->query(
            'SELECT store_name FROM store WHERE user_id = ?',
            [$userId]
        );
        $result = $stmt->fetch();
        return $result ? $result['store_name'] : null;
    }

    public function getStoreDescriptionByUserId($userId) {
        $stmt = $this->db->query(
            'SELECT store_description FROM store WHERE user_id = ?',
            [$userId]
        );
        $result = $stmt->fetch();
        return $result ? $result['store_description'] : null;
    }

    public function getStoreLogoPathByUserId($userId) {
        $stmt = $this->db->query(
            'SELECT store_logo_path FROM store WHERE user_id = ?',
            [$userId]
        );
        $result = $stmt->fetch();
        return $result ? $result['store_logo_path'] : null;
    }

    public function getStoreIdByUserId($userId) {
        $stmt = $this->db->query(
            'SELECT store_id FROM store WHERE user_id = ?',
            [$userId]
        );
        $result = $stmt->fetch();
        return $result ? $result['store_id'] : null;
    }

    public function getProductCountByStoreId($storeId) {
        $stmt = $this->db->query(
            'SELECT COUNT(*) as count FROM product WHERE store_id = ?',
            [$storeId]
        );
        $result = $stmt->fetch();
        return $result ? $result['count'] : 0;
    }

    public function getPendingOrdersCountByStoreId($storeId) {
        $stmt = $this->db->query(
            'SELECT COUNT(*) as count FROM orders WHERE store_id = ? AND status = ?',
            [$storeId, 'waiting_approval']
        );
        $result = $stmt->fetch();
        return $result ? $result['count'] : 0;
    }

    public function getLowStockProductCountByStoreId($storeId) {
        $stmt = $this->db->query(
            'SELECT COUNT(*) as count FROM product WHERE store_id = ? AND stock < ?',
            [$storeId, 10]
        );
        $result = $stmt->fetch();
        return $result ? $result['count'] : 0;
    }

    public function getStoreBalanceByStoreId($storeId) {
        $stmt = $this->db->query(
            'SELECT balance FROM store WHERE store_id = ?',
            [$storeId]
        );
        $result = $stmt->fetch();
        return $result ? $result['balance'] : 0;
    }

    public function updateStoreName($userId, $newStoreName) {
        $stmt = $this->db->query(
            'UPDATE store SET store_name = ? WHERE user_id = ?',
            [$newStoreName, $userId]
        );
    }

    public function updateStoreDescription($userId, $newStoreDescription) {
        $stmt = $this->db->query(
            'UPDATE store SET store_description = ? WHERE user_id = ?',
            [$newStoreDescription, $userId]
        );
    }

    public function updateStoreLogoPath($userId, $newStoreLogoPath) {
        $stmt = $this->db->query(
            'UPDATE store SET store_logo_path = ? WHERE user_id = ?',
            [$newStoreLogoPath, $userId]
        );
    }

    public function getUserById($userId) {
        $stmt = $this->db->query(
            'SELECT * FROM "User" WHERE user_id = ?',
            [$userId]
        );
        return $stmt->fetch();
    }

    public function getBalanceByUserId($userId) {
        $stmt = $this->db->query(
            'SELECT balance FROM "User" WHERE user_id = ?',
            [$userId]
        );
        $result = $stmt->fetch();
        return $result ? $result['balance'] : 0;
    }

    public function updateBalance($userId, $newBalance) {
        $stmt = $this->db->query(
            'UPDATE "User" SET balance = ? WHERE user_id = ?',
            [$newBalance, $userId]
        );
    }
}
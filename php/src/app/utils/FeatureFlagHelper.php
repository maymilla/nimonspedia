<?php
/**
 * Feature Flag Helper
 * Handles checking feature access for users (global and per-user)
 */

class FeatureFlagHelper {
    private $db;

    // Feature names
    const CHECKOUT = 'checkout_enabled';
    const CHAT = 'chat_enabled';
    const AUCTION = 'auction_enabled';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Check if a feature is enabled for a user
     * Checks global flag first, then user-specific flag
     * 
     * @param int $userId User ID
     * @param string $featureName Feature name (chat_enabled, auction_enabled, checkout_enabled)
     * @return array ['enabled' => bool, 'reason' => string|null, 'global' => bool]
     */
    public function checkFeatureAccess($userId, $featureName) {
        // 1. Check global feature flag (user_id IS NULL)
        $globalFlag = $this->getGlobalFeatureFlag($featureName);
        
        if ($globalFlag && !$globalFlag['is_enabled']) {
            return [
                'enabled' => false,
                'reason' => $globalFlag['reason'],
                'global' => true
            ];
        }

        // 2. Check user-specific feature flag
        $userFlag = $this->getUserFeatureFlag($userId, $featureName);
        
        if ($userFlag) {
            return [
                'enabled' => $userFlag['is_enabled'],
                'reason' => $userFlag['reason'],
                'global' => false
            ];
        }

        // 3. Default: enabled if no specific rules
        return [
            'enabled' => true,
            'reason' => null,
            'global' => false
        ];
    }

    /**
     * Get global feature flag (user_id IS NULL)
     * 
     * @param string $featureName
     * @return array|null
     */
    private function getGlobalFeatureFlag($featureName) {
        $stmt = $this->db->query(
            'SELECT is_enabled, reason FROM User_Feature_Access 
             WHERE user_id IS NULL AND feature_name = ?',
            [$featureName]
        );
        return $stmt->fetch();
    }

    /**
     * Get user-specific feature flag
     * 
     * @param int $userId
     * @param string $featureName
     * @return array|null
     */
    private function getUserFeatureFlag($userId, $featureName) {
        $stmt = $this->db->query(
            'SELECT is_enabled, reason FROM User_Feature_Access 
             WHERE user_id = ? AND feature_name = ?',
            [$userId, $featureName]
        );
        return $stmt->fetch();
    }

    /**
     * Get all feature access for a user
     * 
     * @param int $userId
     * @return array ['chat' => [...], 'auction' => [...], 'checkout' => [...]]
     */
    public function getAllFeatureAccess($userId) {
        return [
            'chat' => $this->checkFeatureAccess($userId, self::CHAT),
            'auction' => $this->checkFeatureAccess($userId, self::AUCTION),
            'checkout' => $this->checkFeatureAccess($userId, self::CHECKOUT)
        ];
    }
}
?>

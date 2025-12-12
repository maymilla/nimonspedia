<?php
class FeatureController {
    private $featureFlagHelper;
    private $db;

    public function __construct() {
        $this->featureFlagHelper = new FeatureFlagHelper();
        $this->db = Database::getInstance();
    }

    /**
     * Check if a feature is accessible for the current user
     * GET /api/features/check?feature=chat_enabled
     */
    public function checkAccess() {
        try {
            $featureName = $_GET['feature'] ?? null;

            if (!$featureName) {
                http_response_code(400);
                echo json_encode(['error' => 'Feature name is required']);
                return;
            }

            // Get current user ID from session
            $userId = $_SESSION['user_id'] ?? null;

            if (!$userId) {
                // Not logged in - return default (enabled for all features)
                echo json_encode([
                    'enabled' => true,
                    'reason' => null,
                    'global' => false
                ]);
                return;
            }

            // Check feature access for logged-in user
            $result = $this->featureFlagHelper->checkFeatureAccess($userId, $featureName);

            header('Content-Type: application/json');
            echo json_encode($result);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    /**
     * Get all feature access for current user
     * GET /api/features/all
     */
    public function getAllAccess() {
        try {
            $userId = $_SESSION['user_id'] ?? null;

            if (!$userId) {
                // Not logged in - all enabled by default
                echo json_encode([
                    'chat' => ['enabled' => true, 'reason' => null, 'global' => false],
                    'auction' => ['enabled' => true, 'reason' => null, 'global' => false],
                    'checkout' => ['enabled' => true, 'reason' => null, 'global' => false]
                ]);
                return;
            }

            $result = $this->featureFlagHelper->getAllFeatureAccess($userId);

            header('Content-Type: application/json');
            echo json_encode($result);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
?>

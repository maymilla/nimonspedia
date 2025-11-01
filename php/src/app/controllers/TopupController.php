<?php

class TopupController extends BaseController {
    
    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new UserModel();
    }

    public function topup() {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'BUYER') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        // Get JSON input
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        $amount = isset($data['amount']) ? (int)$data['amount'] : 0;
        
        // Validate amount
        if ($amount < 10000) {
            echo json_encode(['success' => false, 'message' => 'Minimum top-up adalah Rp10.000']);
            return;
        }

        if ($amount > 100000000) {
            echo json_encode(['success' => false, 'message' => 'Maximum top-up adalah Rp100.000.000']);
            return;
        }

        try {
            $userId = $_SESSION['user_id'];
            
            // Get current balance
            $user = $this->userModel->getUserById($userId);
            $currentBalance = $user['balance'];
            $newBalance = $currentBalance + $amount;

            // Update balance
            $this->userModel->updateBalance($userId, $newBalance);

            echo json_encode([
                'success' => true,
                'message' => 'Top-up berhasil',
                'newBalance' => $newBalance,
                'amount' => $amount
            ]);
        } catch (Exception $e) {
            error_log('Topup error: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan saat top-up']);
        }
    }
}

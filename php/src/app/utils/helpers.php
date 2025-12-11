<?php

/**
 * Utility functions for the application
 */

/**
 * Sanitize output to prevent XSS attacks
 */
function escape($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Clean rich text input, allowing only safe HTML tags
 */
function clean_richtext($html) {
    if (empty($html)) return '';
    
    $allowed_tags = [
        'p', 'div', 'span', 'strong', 'b', 'i', 'u', 'em',
        'ul', 'ol', 'li', 'br', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'
    ];

    // Remove dangerous attributes and JavaScript
    $html = preg_replace('/on\w+="[^"]*"/i', '', $html);
    $html = preg_replace('/on\w+=\'[^\']*\'/i', '', $html);
    $html = preg_replace("/javascript:/i", "", $html);
    $html = preg_replace("/<script\b[^>]*>(.*?)<\/script>/is", "", $html);

    // Remove non-whitelisted tags
    return strip_tags($html, "<" . implode("><", $allowed_tags) . ">");
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Get current user ID
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user role
 */
function getCurrentUserRole() {
    return $_SESSION['role'] ?? null;
}

/**
 * Check if current user is a buyer
 */
function isBuyer() {
    return getCurrentUserRole() === 'BUYER';
}

/**
 * Check if current user is a seller
 */
function isSeller() {
    return getCurrentUserRole() === 'SELLER';
}

/**
 * Redirect to a URL
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Return JSON response
 */
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Validate required fields
 */
function validateRequired($fields, $data) {
    $errors = [];
    foreach ($fields as $field) {
        if (!isset($data[$field]) || empty(trim($data[$field]))) {
            $errors[] = ucfirst($field) . ' is required';
        }
    }
    return $errors;
}

/**
 * Validate email format
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate password strength
 */
function validatePassword($password) {
    $errors = [];
    
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long';
    }
    
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = 'Password must contain at least one uppercase letter';
    }
    
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = 'Password must contain at least one lowercase letter';
    }
    
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password must contain at least one number';
    }
    
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors[] = 'Password must contain at least one special character';
    }
    
    return $errors;
}

/**
 * Hash password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Format currency (Indonesian Rupiah)
 */
function formatCurrency($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/**
 * Upload file helper
 */
function uploadFile($file, $uploadDir = 'public/uploads/') {
    $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];
    $maxSize = 2 * 1024 * 1024; // 2MB
    
    if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('File upload error');
    }
    
    if ($file['size'] > $maxSize) {
        throw new Exception('File too large (max 2MB)');
    }
    
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowedTypes)) {
        throw new Exception('Invalid file type. Only JPG, JPEG, PNG, and WebP are allowed');
    }
    
    $filename = uniqid() . '.' . $extension;
    $destination = $uploadDir . $filename;
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new Exception('Failed to upload file');
    }
    
    return $destination;
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Require authentication
 */
function requireAuth() {
    if (!isLoggedIn()) {
        redirect('/login');
    }
}

/**
 * Require buyer role
 */
function requireBuyer() {
    requireAuth();
    if (!isBuyer()) {
        http_response_code(403);
        die('Access denied');
    }
}

/**
 * Require seller role
 */
function requireSeller() {
    requireAuth();
    if (!isSeller()) {
        http_response_code(403);
        die('Access denied');
    }
}

function requireGuest() {
    if (isLoggedIn()) {
        redirect('/');
    }
}

function isStoreNameValid($storeName) {
    return strlen($storeName) <= 100;
}

/**
 * Send push notification via Node.js backend
 */
function sendOrderPushNotification($orderId, $buyerId, $sellerId, $status, $productName = '', $totalPrice = 0, $reason = '') {
    try {
        // Use Nginx reverse proxy (localhost:8080) instead of direct Node.js access
        $endpoint = 'http://localhost:8080/api/node/push/send-order-notification';
        
        $data = [
            'order_id' => $orderId,
            'buyer_id' => $buyerId,
            'seller_id' => $sellerId,
            'status' => $status,
            'product_name' => $productName,
            'total_price' => $totalPrice,
            'reason' => $reason
        ];
        
        $options = [
            'http' => [
                'header'  => "Content-Type: application/json\r\n",
                'method'  => 'POST',
                'content' => json_encode($data),
                'timeout' => 5,
                'ignore_errors' => true
            ]
        ];
        
        $context = stream_context_create($options);
        $result = @file_get_contents($endpoint, false, $context);
        
        if ($result === false) {
            error_log("Failed to send push notification for order $orderId");
            return false;
        }
        
        $response = json_decode($result, true);
        if (isset($response['success']) && $response['success']) {
            error_log("Push notification sent for order $orderId (status: $status)");
            return true;
        }
        
        error_log("Push notification failed for order $orderId: " . ($response['error'] ?? 'unknown error'));
        return false;
    } catch (Exception $e) {
        error_log("Exception sending push notification: " . $e->getMessage());
        return false;
    }
}
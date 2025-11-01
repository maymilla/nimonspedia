<?php
// Start session
session_start();

// Set error reporting for development
if ((getenv('APP_ENV') ?: 'production') === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Include autoloader and configuration
require_once 'config/autoload.php';
require_once 'config/database.php';
require_once 'config/routes.php';

// Initialize router
$router = new Router();

// Get the request URI and method
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Support method override for PATCH, PUT, DELETE
if ($requestMethod === 'POST' && isset($_POST['_method'])) {
    $requestMethod = strtoupper($_POST['_method']);
}

// Remove the base path if running in a subdirectory
$basePath = '';
if (!empty($basePath)) {
    $requestUri = substr($requestUri, strlen($basePath));
}


// Route the request
try {
    // echo "uri : $requestUri<br>";
    // echo "method : $requestMethod<br>";

    $router->route($requestMethod, $requestUri);
} catch (Exception $e) {
    // Handle routing errors
    http_response_code(500);
    echo "<h1>Debug Info:</h1>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "<p><strong>File:</strong> " . $e->getFile() . ":" . $e->getLine() . "</p>";
    echo "<p><strong>Request URI:</strong> " . $requestUri . "</p>";
    echo "<p><strong>Request Method:</strong> " . $requestMethod . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}


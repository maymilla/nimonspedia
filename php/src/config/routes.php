<?php

class Router {
    private $routes = [];
    
    public function __construct() {
        $this->defineRoutes();
    }
    
    private function defineRoutes() {
        // Note: ini contoh aja ya gaes, kalo mau diubah ubah aja
        // Format: $this->get('/path', 'Controller@method');

        // Public routes (no auth required)
        $this->get('/', 'HomeController@index');

        $this->get('/login', 'AuthController@login');
        $this->post('/login', 'AuthController@login');
        $this->get('/register', 'AuthController@register');
        $this->post('/register', 'AuthController@register');
        $this->get('/products', 'ProductController@discover');
        $this->get('/products/{id}', 'ProductDetailController@detail');
        $this->get('/stores/{id}', 'StoreController@index');
        
        // API routes (AJAX endpoints)
        $this->get('/api/products', 'ProductController@discoverApi');
        $this->post('/api/products/search', 'ProductController@search');
        $this->post('/api/shoppingcart/add', 'ShoppingCartController@add');
        $this->get('/api/shoppingcart', 'ShoppingCartController@index');
        $this->get('/api/shoppingcart/count', 'ShoppingCartController@count');
        $this->put('/api/shoppingcart/{id}', 'ShoppingCartController@update');
        $this->delete('/api/shoppingcart/{id}', 'ShoppingCartController@remove');
        $this->patch('/api/shoppingcart/{id}/selection', 'ShoppingCartController@updateSelection');
        $this->patch('/api/shoppingcart/selection/all', 'ShoppingCartController@updateAllSelection');
        $this->post('/api/topup', 'TopupController@topup');
        $this->get('/api/balance', 'ProfileController@getBalance');
        $this->get('/api/profile', 'ProfileController@getProfile');
        $this->get('/api/orderhistory/detail', 'OrderHistoryController@detail');
        $this->post('/api/orderhistory/confirm', 'OrderHistoryController@confirmDelivery');
        $this->get('/api/ordermanagement/detail', 'OrderManagementController@detail');
        $this->post('/api/ordermanagement/approve', 'OrderManagementController@approve');
        $this->post('/api/ordermanagement/reject', 'OrderManagementController@reject');
        $this->post('/api/ordermanagement/setdelivery', 'OrderManagementController@setDelivery');
        $this->get('/api/features/check', 'FeatureController@checkAccess');
        $this->get('/api/features/all', 'FeatureController@getAllAccess');
        
        // Authenticated routes (auth required)
        $this->get('/logout', 'AuthController@logout');
        $this->post('/logout', 'AuthController@logout');
        
        // Buyer routes
        $this->get('/shoppingcart', 'ShoppingCartController@index');
        $this->get('/checkout', 'CheckoutController@index');
        $this->post('/checkout', 'CheckoutController@process');
        $this->get('/orders', 'OrderController@buyerIndex');
        $this->get('/orderhistory', 'OrderHistoryController@index');
        $this->get('/profile', 'ProfileController@index');
        $this->post('/profile/edit-username', 'ProfileController@editUsername');
        $this->post('/profile/edit-password', 'ProfileController@editPassword');
        $this->post('/profile/edit-address', 'ProfileController@editAddress');
        $this->post('/profile/edit-avatar', 'ProfileController@editAvatar');
        $this->post('/profile/notifications', 'ProfileController@updateNotifications');
        $this->post('/balance/topup', 'ProfileController@topup');
        $this->get('/discover', handler: 'ProductController@discover');
        $this->get('/store/{id}', handler: 'StoreController@show');
        
        // Seller routes
        $this->get('/dashboard', 'DashboardController@index');
        $this->post('/dashboard/edit', 'DashboardController@edit');
        $this->get('/productmanagement', 'ProductManagementController@index');
        $this->get('/productmanagement/search', 'ProductManagementController@searchProducts'); 
        $this->get('/productmanagement/auctions/search', 'ProductManagementController@searchAuctions');
        $this->post('/productmanagement/delete', 'ProductManagementController@delete');
        $this->post('/productmanagement/auction/create', 'ProductManagementController@createAuction');
        // $this->get('/productmanagement/create', 'ProductManagementController@create');
        // $this->post('/productmanagement', 'ProductManagementController@store');
        // $this->get('/productmanagement/{id}/edit', 'ProductManagementController@edit');
        // $this->put('/productmanagement/{id}', 'ProductManagementController@update');
        // $this->delete('/productmanagement/{id}', 'ProductManagementController@destroy');
        $this->get('/ordermanagement', 'OrderManagementController@index');
        $this->put('/ordermanagement/{id}/approve', 'OrderManagementController@approve');
        $this->put('/ordermanagement/{id}/reject', 'OrderManagementController@reject');
        $this->put('/ordermanagement/{id}/ship', 'OrderManagementController@ship');
        $this->get('/seller/products', 'SellerProductController@index');
        $this->get('/seller/products/create', 'SellerProductController@create');
        $this->post('/seller/products/create', 'SellerProductController@add');
        // $this->post('/seller/products', 'SellerProductController@store');
        $this->get('/seller/products/{id}/edit', 'SellerProductController@edit');
        $this->post('/seller/products/{id}', 'SellerProductController@update');
        $this->delete('/seller/products/{id}', 'SellerProductController@destroy');
        $this->get('/seller/orders', 'SellerOrderController@index');
        $this->put('/seller/orders/{id}/approve', 'SellerOrderController@approve');
        $this->put('/seller/orders/{id}/reject', 'SellerOrderController@reject');
        $this->put('/seller/orders/{id}/ship', 'SellerOrderController@ship');
    }
    
    public function get($path, $handler) {
        $this->addRoute('GET', $path, $handler);
    }
    
    public function post($path, $handler) {
        $this->addRoute('POST', $path, $handler);
    }
    
    public function put($path, $handler) {
        $this->addRoute('PUT', $path, $handler);
    }
    
    public function delete($path, $handler) {
        $this->addRoute('DELETE', $path, $handler);
    }
    
    public function patch($path, $handler) {
        $this->addRoute('PATCH', $path, $handler);
    }
    
    private function addRoute($method, $path, $handler) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler
        ];
    }
    
    public function route($method, $uri) {
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $this->matchPath($route['path'], $uri)) {
                $params = $this->extractParams($route['path'], $uri);
                $this->callHandler($route['handler'], $params);
                return;
            }
        }
        
        // No route found
        $this->notFound();
    }
    
    private function matchPath($routePath, $uri) {
        // Convert route path to regex pattern
        $pattern = preg_replace('/\{([^}]+)\}/', '([^/]+)', $routePath);
        $pattern = str_replace('/', '\/', $pattern);
        $pattern = '/^' . $pattern . '$/';
        
        return preg_match($pattern, $uri);
    }
    
    private function extractParams($routePath, $uri) {
        $params = [];
        
        // Extract parameter names from route path
        preg_match_all('/\{([^}]+)\}/', $routePath, $paramNames);
        
        // Extract parameter values from URI
        $pattern = preg_replace('/\{([^}]+)\}/', '([^/]+)', $routePath);
        $pattern = str_replace('/', '\/', $pattern);
        $pattern = '/^' . $pattern . '$/';
        
        preg_match($pattern, $uri, $paramValues);
        
        // Combine parameter names with values
        for ($i = 0; $i < count($paramNames[1]); $i++) {
            $params[$paramNames[1][$i]] = $paramValues[$i + 1];
        }
        
        return $params;
    }
    
    private function callHandler($handler, $params = []) {
        [$controllerName, $methodName] = explode('@', $handler);
        
        if (!class_exists($controllerName)) {
            throw new Exception("Controller $controllerName not found");
        }
        
        $controller = new $controllerName();
        
        if (!method_exists($controller, $methodName)) {
            throw new Exception("Method $methodName not found in $controllerName");
        }
        
        // Call the controller method with parameters
        call_user_func_array([$controller, $methodName], $params);
    }
    
    private function notFound() {
        http_response_code(404);
        require_once __DIR__ . '/../app/views/errors/404.php';
    }
}
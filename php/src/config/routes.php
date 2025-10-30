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
        $this->get('/products', 'ProductController@index');
        $this->get('/products/{id}', 'ProductController@show');
        $this->get('/stores/{id}', 'StoreController@show');
        
        // API routes (AJAX endpoints)
        $this->post('/api/products/search', 'ProductController@search');
        $this->post('/api/cart/add', 'CartController@add');
        $this->get('/api/cart', 'CartController@index');
        $this->put('/api/cart/{id}', 'CartController@update');
        $this->delete('/api/cart/{id}', 'CartController@remove');
        
        // Authenticated routes (auth required)
        $this->get('/logout', 'AuthController@logout');
        
        // Buyer routes
        $this->get('/cart', 'CartController@show');
        $this->get('/checkout', 'CheckoutController@show');
        $this->post('/checkout', 'CheckoutController@process');
        $this->get('/orders', 'OrderController@buyerIndex');
        $this->get('/profile', 'ProfileController@show');
        $this->put('/profile', 'ProfileController@update');
        $this->post('/balance/topup', 'ProfileController@topup');
        $this->get('/discover', handler: 'ProductController@discover');
        $this->get('/store/{id}', handler: 'StoreController@show');
        
        // Seller routes
        $this->get('/dashboard', 'DashboardController@index');
        $this->get('/seller/products', 'SellerProductController@index');
        $this->get('/seller/products/create', 'SellerProductController@create');
        $this->post('/seller/products/add', 'SellerProductController@add');
        $this->post('/seller/products', 'SellerProductController@store');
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
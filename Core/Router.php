<?php
// Core/Router.php

namespace Core;

class Router {
    private $routes = [];
    
    public function get($uri, $controller) {
        $this->addRoute('GET', $uri, $controller);
    }
    
    public function post($uri, $controller) {
        $this->addRoute('POST', $uri, $controller);
    }
    
    private function addRoute($method, $uri, $controller) {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'controller' => $controller
        ];
    }
    
    public function dispatch() {
        $requestUri = $this->getRequestUri();
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        
        foreach ($this->routes as $route) {
            $pattern = $this->convertToRegex($route['uri']);
            
            if ($route['method'] === $requestMethod && preg_match($pattern, $requestUri, $matches)) {
                array_shift($matches); // Remove full match
                return $this->callController($route['controller'], $matches);
            }
        }
        
        // 404 Not Found
        $this->notFound($requestUri, $requestMethod);
    }
    
    private function getRequestUri() {
        $uri = $_SERVER['REQUEST_URI'];
        
        // Remove query string
        if (false !== $pos = strpos($uri, '?')) {
            $uri = substr($uri, 0, $pos);
        }
        
        // Get script directory
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        
        // Remove script directory from URI
        if ($scriptDir !== '/' && strpos($uri, $scriptDir) === 0) {
            $uri = substr($uri, strlen($scriptDir));
        }
        
        // Ensure URI starts with /
        if (empty($uri) || $uri[0] !== '/') {
            $uri = '/' . $uri;
        }
        
        // Remove trailing slash except root
        if ($uri !== '/' && strlen($uri) > 1 && substr($uri, -1) === '/') {
            $uri = rtrim($uri, '/');
        }
        
        return $uri;
    }
    
    private function convertToRegex($uri) {
        $pattern = str_replace('/', '\/', $uri);
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([a-zA-Z0-9_-]+)', $pattern);
        return '#^' . $pattern . '$#';
    }
    
    private function callController($controller, $params = []) {
        list($class, $method) = explode('@', $controller);
        
        // Determine full class name with namespace
        if (strpos($class, '\\') !== false) {
            $fullClass = $class;
        } else {
            $fullClass = 'Controllers\\' . $class;
        }
        
        if (!class_exists($fullClass)) {
            throw new \Exception("Controller class not found: $fullClass");
        }
        
        $controllerInstance = new $fullClass();
        
        if (!method_exists($controllerInstance, $method)) {
            throw new \Exception("Method $method not found in controller $fullClass");
        }
        
        return call_user_func_array([$controllerInstance, $method], $params);
    }
    
    private function notFound($requestUri = '', $requestMethod = '') {
        http_response_code(404);
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>404 - Page Not Found</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
            <style>
                body {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    min-height: 100vh;
                    display: flex;
                    align-items: center;
                }
                .error-box {
                    background: white;
                    padding: 3rem;
                    border-radius: 15px;
                    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
                    text-align: center;
                }
                .debug-info {
                    background: #f8f9fa;
                    padding: 1rem;
                    border-radius: 5px;
                    margin-top: 1rem;
                    text-align: left;
                    font-size: 0.9rem;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="error-box">
                            <i class="fas fa-exclamation-triangle fa-5x text-warning mb-4"></i>
                            <h1 class="display-1 fw-bold text-primary">404</h1>
                            <h3 class="mb-3">Page Not Found</h3>
                            <p class="text-muted mb-4">The page you are looking for doesn't exist.</p>
                            <?php if (defined('APP_DEBUG') && APP_DEBUG): ?>
                            <div class="debug-info">
                                <strong>Debug Info:</strong><br>
                                Request URI: <code><?php echo htmlspecialchars($requestUri); ?></code><br>
                                Request Method: <code><?php echo htmlspecialchars($requestMethod); ?></code><br>
                                Base URL: <code><?php echo BASE_URL; ?></code>
                            </div>
                            <?php endif; ?>
                            <a href="<?php echo BASE_URL; ?>" class="btn btn-primary btn-lg mt-3">
                                <i class="fas fa-home"></i> Go to Home
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

?>
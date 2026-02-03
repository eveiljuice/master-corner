<?php

namespace App\Core;

/**
 * Simple Router
 */
class Router
{
    private array $routes = [];
    private array $params = [];
    
    /**
     * Add a GET route
     */
    public function get(string $path, string $handler): self
    {
        $this->addRoute('GET', $path, $handler);
        return $this;
    }
    
    /**
     * Add a POST route
     */
    public function post(string $path, string $handler): self
    {
        $this->addRoute('POST', $path, $handler);
        return $this;
    }
    
    /**
     * Add route to collection
     */
    private function addRoute(string $method, string $path, string $handler): void
    {
        // Convert route params like {id} to regex
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . $pattern . '$#';
        
        $this->routes[] = [
            'method'  => $method,
            'pattern' => $pattern,
            'path'    => $path,
            'handler' => $handler,
        ];
    }
    
    /**
     * Match and dispatch the request
     */
    public function dispatch(string $uri, string $method): void
    {
        // Remove query string
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = rtrim($uri, '/') ?: '/';
        
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            
            if (preg_match($route['pattern'], $uri, $matches)) {
                // Extract named parameters
                $this->params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                
                // Parse handler (Controller@method)
                [$controller, $action] = explode('@', $route['handler']);
                $controllerClass = "App\\Controllers\\{$controller}";
                
                if (!class_exists($controllerClass)) {
                    $this->notFound("Controller {$controller} not found");
                    return;
                }
                
                $controllerInstance = new $controllerClass();
                
                if (!method_exists($controllerInstance, $action)) {
                    $this->notFound("Action {$action} not found in {$controller}");
                    return;
                }
                
                // Call the controller action with params
                call_user_func_array([$controllerInstance, $action], $this->params);
                return;
            }
        }
        
        $this->notFound();
    }
    
    /**
     * Get route parameters
     */
    public function getParams(): array
    {
        return $this->params;
    }
    
    /**
     * Handle 404
     */
    private function notFound(string $message = 'Page not found'): void
    {
        http_response_code(404);
        
        if (file_exists(__DIR__ . '/../Views/errors/404.php')) {
            require __DIR__ . '/../Views/errors/404.php';
        } else {
            echo '<h1>404 - ' . htmlspecialchars($message) . '</h1>';
        }
    }
}

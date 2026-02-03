<?php

namespace App\Core;

/**
 * Base Controller
 */
abstract class Controller
{
    /**
     * Render a view
     */
    protected function view(string $view, array $data = []): void
    {
        // Extract data to variables
        extract($data);
        
        // Make helpers available
        $auth = Auth::class;
        $session = Session::class;
        
        // Start output buffering for content
        ob_start();
        
        // Include the view file
        $viewPath = __DIR__ . '/../Views/' . str_replace('.', '/', $view) . '.php';
        
        if (!file_exists($viewPath)) {
            throw new \RuntimeException("View {$view} not found");
        }
        
        require $viewPath;
        
        $content = ob_get_clean();
        
        // Check if view uses a layout
        $layout = $data['layout'] ?? 'layouts/main';
        $layoutPath = __DIR__ . '/../Views/' . str_replace('.', '/', $layout) . '.php';
        
        if (file_exists($layoutPath)) {
            require $layoutPath;
        } else {
            echo $content;
        }
    }
    
    /**
     * Render partial view (no layout)
     */
    protected function partial(string $view, array $data = []): void
    {
        extract($data);
        
        $viewPath = __DIR__ . '/../Views/' . str_replace('.', '/', $view) . '.php';
        
        if (file_exists($viewPath)) {
            require $viewPath;
        }
    }
    
    /**
     * Redirect to URL
     */
    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }
    
    /**
     * Redirect back
     */
    protected function back(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        $this->redirect($referer);
    }
    
    /**
     * Get POST data
     */
    protected function post(string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $_POST;
        }
        return $_POST[$key] ?? $default;
    }
    
    /**
     * Get GET data
     */
    protected function get(string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $_GET;
        }
        return $_GET[$key] ?? $default;
    }
    
    /**
     * Validate CSRF token
     */
    protected function validateCsrf(): bool
    {
        $token = $this->post('csrf_token');
        
        if (!Session::validateCsrfToken($token)) {
            Session::flash('error', 'Ошибка безопасности. Попробуйте ещё раз.');
            $this->back();
            return false;
        }
        
        return true;
    }
    
    /**
     * Store validation errors and old input in session
     */
    protected function withErrors(array $errors, array $old = []): void
    {
        Session::set('form_errors', $errors);
        
        // Don't store passwords
        unset($old['password'], $old['password_confirm'], $old['confirm_password']);
        Session::set('form_old', $old);
    }
    
    /**
     * Get old input value
     */
    protected function old(string $key, mixed $default = null): mixed
    {
        $old = Session::get('form_old', []);
        $value = $old[$key] ?? $default;
        
        // Clear old input after use
        if (isset($old[$key])) {
            unset($old[$key]);
            Session::set('form_old', $old);
        }
        
        return $value;
    }
    
    /**
     * JSON response
     */
    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}

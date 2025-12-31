<?php
/**
 * Router Class
 * Simple routing mechanism for the application
 */

class Router {
    private $routes = [];
    private $notFoundHandler;

    /**
     * Add GET route
     */
    public function get($pattern, $controller, $action) {
        $this->addRoute('GET', $pattern, $controller, $action);
    }

    /**
     * Add POST route
     */
    public function post($pattern, $controller, $action) {
        $this->addRoute('POST', $pattern, $controller, $action);
    }

    /**
     * Add route for both GET and POST
     */
    public function any($pattern, $controller, $action) {
        $this->addRoute('GET', $pattern, $controller, $action);
        $this->addRoute('POST', $pattern, $controller, $action);
    }

    /**
     * Add route
     */
    private function addRoute($method, $pattern, $controller, $action) {
        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'controller' => $controller,
            'action' => $action
        ];
    }

    /**
     * Set 404 handler
     */
    public function setNotFoundHandler($callback) {
        $this->notFoundHandler = $callback;
    }

    /**
     * Dispatch route
     */
    public function dispatch() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = $this->getRequestUri();

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod) {
                $pattern = '#^' . $route['pattern'] . '$#';

                if (preg_match($pattern, $requestUri, $matches)) {
                    array_shift($matches); // Remove full match

                    // Load controller
                    $controllerName = $route['controller'];
                    $controllerFile = __DIR__ . '/../controllers/' . str_replace('\\', '/', $controllerName) . '.php';

                    if (file_exists($controllerFile)) {
                        require_once $controllerFile;

                        $controllerClass = basename($controllerName);
                        $controller = new $controllerClass();

                        $action = $route['action'];

                        if (method_exists($controller, $action)) {
                            call_user_func_array([$controller, $action], $matches);
                            return;
                        }
                    }
                }
            }
        }

        // No route found - call 404 handler
        $this->handleNotFound();
    }

    /**
     * Get request URI
     */
    private function getRequestUri() {
        $uri = $_SERVER['REQUEST_URI'];

        // Remove query string
        if (($pos = strpos($uri, '?')) !== false) {
            $uri = substr($uri, 0, $pos);
        }

        // Remove base path if exists
        $scriptName = $_SERVER['SCRIPT_NAME'];
        $scriptDir = dirname($scriptName);

        if ($scriptDir !== '/' && strpos($uri, $scriptDir) === 0) {
            $uri = substr($uri, strlen($scriptDir));
        }

        // Remove /public from URI if exists
        if (strpos($uri, '/public') === 0) {
            $uri = substr($uri, 7);
        }

        return '/' . trim($uri, '/');
    }

    /**
     * Handle 404
     */
    private function handleNotFound() {
        http_response_code(404);

        if ($this->notFoundHandler && is_callable($this->notFoundHandler)) {
            call_user_func($this->notFoundHandler);
        } else {
            echo '<h1>404 - Page Not Found</h1>';
            echo '<p>The page you are looking for does not exist.</p>';
        }
    }

    /**
     * Require authentication middleware
     */
    public static function requireAuth() {
        if (!Session::isAuthenticated()) {
            Session::flash('error', 'Please login to continue');
            redirect(baseUrl('login'));
            exit;
        }
    }

    /**
     * Require admin authentication middleware
     */
    public static function requireAdmin() {
        if (!Session::isAdmin()) {
            Session::flash('error', 'Unauthorized access');
            redirect(baseUrl('admin/login'));
            exit;
        }
    }
}

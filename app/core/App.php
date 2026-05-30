<?php
/**
 * App Core Class
 * Creates URL & loads core controller
 * URL FORMAT - /controller/method/params
 */
class App {
    protected $currentController = 'AuthController';
    protected $currentMethod = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->getUrl();

        // Check if user is logged in, redirect to Dashboard instead of AuthController if they are
        if (isset($_SESSION['user_id']) && (!isset($url[0]) || strtolower($url[0]) === 'auth')) {
            $url[0] = 'DashboardController';
        }

        // Look in controllers for first value
        if (isset($url[0])) {
            $controllerName = ucwords($url[0]) . 'Controller';
            if (file_exists(__DIR__ . '/../../app/controllers/' . $controllerName . '.php')) {
                // If exists, set as controller
                $this->currentController = $controllerName;
                // Unset 0 Index
                unset($url[0]);
            } else if (file_exists(__DIR__ . '/../../app/controllers/' . ucwords($url[0]) . '.php')) {
                // Support both 'DashboardController' and 'Dashboard' as URL segments
                $this->currentController = ucwords($url[0]);
                unset($url[0]);
            }
        }

        // Require the controller
        require_once __DIR__ . '/../../app/controllers/' . $this->currentController . '.php';

        // Instantiate controller class
        $this->currentController = new $this->currentController;

        // Check for second part of url
        if (isset($url[1])) {
            // Check to see if method exists in controller
            if (method_exists($this->currentController, $url[1])) {
                $this->currentMethod = $url[1];
                // Unset 1 index
                unset($url[1]);
            }
        }

        // Get params
        $this->params = $url ? array_values($url) : [];

        // Call a callback with array of params
        call_user_func_array([$this->currentController, $this->currentMethod], $this->params);
    }

    public function getUrl() {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
        return [];
    }
}

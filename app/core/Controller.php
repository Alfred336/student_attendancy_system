<?php
/**
 * Base Controller
 * Loads the models and views
 */
class Controller {
    /**
     * Load model
     * @param string $model
     * @return object
     */
    public function model($model) {
        // Require model file
        require_once __DIR__ . '/../../app/models/' . $model . '.php';
        // Instantiate model
        return new $model();
    }

    /**
     * Load view
     * @param string $view
     * @param array $data Data to pass to the view
     */
    public function view($view, $data = []) {
        // Extract data to variables for easy access in views
        extract($data);

        // Require layout files manually inside views if needed, or implement a layout wrapper here
        // We will just require the view, and the view will include header/footer
        if (file_exists(__DIR__ . '/../../app/views/' . $view . '.php')) {
            require_once __DIR__ . '/../../app/views/' . $view . '.php';
        } else {
            die('View ' . $view . ' does not exist.');
        }
    }

    /**
     * Redirect helper
     */
    public function redirect($url) {
        header('Location: ' . URLROOT . '/' . $url);
        exit();
    }
}

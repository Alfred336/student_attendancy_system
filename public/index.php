<?php
/**
 * Main entry point for the application.
 * Starts session and initializes the core application.
 */

session_start();

// Require configuration and core classes
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/core/App.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Auth.php';

// Initialize the application router
$app = new App();

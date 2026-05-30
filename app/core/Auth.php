<?php
/**
 * Authentication and Authorization Helper
 */
class Auth {
    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Get logged in user ID
     */
    public static function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Get logged in user role
     */
    public static function getUserRole() {
        return $_SESSION['role_name'] ?? null;
    }
    
    /**
     * Require authentication for a route
     */
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header('Location: ' . URLROOT . '/auth/login');
            exit();
        }
    }

    /**
     * Check if current user has a specific permission
     * @param string $permissionName
     * @return bool
     */
    public static function hasPermission($permissionName) {
        if (!isset($_SESSION['permissions']) || !is_array($_SESSION['permissions'])) {
            return false;
        }
        return in_array($permissionName, $_SESSION['permissions']);
    }

    /**
     * Require specific permission for a route
     * @param string $permissionName
     */
    public static function requirePermission($permissionName) {
        self::requireLogin();
        if (!self::hasPermission($permissionName)) {
            // Optional: redirect to a specific error page or dashboard with error
            $_SESSION['error_msg'] = "You do not have permission to access this page.";
            header('Location: ' . URLROOT . '/dashboard');
            exit();
        }
    }
}

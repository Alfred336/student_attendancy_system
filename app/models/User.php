<?php
/**
 * User Model
 */
class User {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Find user by username
     */
    public function findUserByUsername($username) {
        $this->db->query('SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.username = :username');
        $this->db->bind(':username', $username);

        $row = $this->db->single();

        // PDO::rowCount() can be unreliable for SELECT statements with some drivers.
        // Check the fetched row directly.
        if ($row) {
            return $row;
        }

        return false;
    }

    /**
     * Login User
     */
    public function login($username, $password) {
        $row = $this->findUserByUsername($username);

        if ($row == false) return false;

        $hashedPassword = $row->password;
        if (password_verify($password, $hashedPassword)) {
            return $row;
        } else {
            return false;
        }
    }

    /**
     * Get user permissions
     */
    public function getUserPermissions($role_id) {
        $this->db->query('SELECT p.name FROM role_permissions rp JOIN permissions p ON rp.permission_id = p.id WHERE rp.role_id = :role_id');
        $this->db->bind(':role_id', $role_id);
        
        $results = $this->db->resultSet();
        $permissions = [];
        foreach($results as $row) {
            $permissions[] = $row->name;
        }
        return $permissions;
    }
}

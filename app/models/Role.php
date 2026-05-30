<?php
/**
 * Role Model
 */
class Role {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Get all roles
     */
    public function getRoles() {
        $this->db->query('SELECT * FROM roles');
        return $this->db->resultSet();
    }

    /**
     * Get all permissions
     */
    public function getPermissions() {
        $this->db->query('SELECT * FROM permissions');
        return $this->db->resultSet();
    }
}

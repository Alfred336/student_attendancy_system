<?php
/**
 * Class Model
 * Named ClassModel to avoid PHP reserved word 'Class'
 */
class ClassModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Get all classes
     */
    public function getClasses() {
        $this->db->query('SELECT * FROM classes ORDER BY name ASC');
        return $this->db->resultSet();
    }

    /**
     * Get Total Classes
     */
    public function getTotalClasses() {
        $this->db->query('SELECT COUNT(*) as total FROM classes');
        return $this->db->single()->total;
    }
}

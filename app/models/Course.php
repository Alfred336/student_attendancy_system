<?php
/**
 * Course Model
 */
class Course {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Get all courses
     */
    public function getCourses() {
        $this->db->query('SELECT * FROM courses ORDER BY name ASC');
        return $this->db->resultSet();
    }

    /**
     * Get Total Courses
     */
    public function getTotalCourses() {
        $this->db->query('SELECT COUNT(*) as total FROM courses');
        return $this->db->single()->total;
    }
}

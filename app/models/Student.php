<?php
/**
 * Student Model
 */
class Student {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Get all students with class and course details
     */
    public function getStudents() {
        $this->db->query('SELECT s.*, c.name as class_name, cr.name as course_name 
                          FROM students s 
                          LEFT JOIN classes c ON s.class_id = c.id 
                          LEFT JOIN courses cr ON s.course_id = cr.id
                          ORDER BY s.created_at DESC');
        return $this->db->resultSet();
    }

    /**
     * Get student by ID
     */
    public function getStudentById($id) {
        $this->db->query('SELECT s.*, c.name as class_name, cr.name as course_name 
                          FROM students s 
                          LEFT JOIN classes c ON s.class_id = c.id 
                          LEFT JOIN courses cr ON s.course_id = cr.id 
                          WHERE s.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Add new student
     */
    public function addStudent($data) {
        $this->db->query('INSERT INTO students (registration_number, full_name, gender, dob, phone, email, address, course_id, class_id) 
                          VALUES (:registration_number, :full_name, :gender, :dob, :phone, :email, :address, :course_id, :class_id)');
        
        $this->db->bind(':registration_number', $data['registration_number']);
        $this->db->bind(':full_name', $data['full_name']);
        $this->db->bind(':gender', $data['gender']);
        $this->db->bind(':dob', $data['dob']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':address', $data['address']);
        $this->db->bind(':course_id', $data['course_id']);
        $this->db->bind(':class_id', $data['class_id']);

        return $this->db->execute();
    }

    /**
     * Update student
     */
    public function updateStudent($data) {
        $this->db->query('UPDATE students SET 
                            registration_number = :registration_number, 
                            full_name = :full_name, 
                            gender = :gender, 
                            dob = :dob, 
                            phone = :phone, 
                            email = :email, 
                            address = :address, 
                            course_id = :course_id, 
                            class_id = :class_id 
                          WHERE id = :id');
        
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':registration_number', $data['registration_number']);
        $this->db->bind(':full_name', $data['full_name']);
        $this->db->bind(':gender', $data['gender']);
        $this->db->bind(':dob', $data['dob']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':address', $data['address']);
        $this->db->bind(':course_id', $data['course_id']);
        $this->db->bind(':class_id', $data['class_id']);

        return $this->db->execute();
    }

    /**
     * Delete student
     */
    public function deleteStudent($id) {
        $this->db->query('DELETE FROM students WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
    
    /**
     * Get Total Students
     */
    public function getTotalStudents() {
        $this->db->query('SELECT COUNT(*) as total FROM students');
        return $this->db->single()->total;
    }
}

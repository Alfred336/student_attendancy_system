<?php
/**
 * Attendance Model
 */
class Attendance {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Mark Attendance
     */
    public function markAttendance($date, $course_id, $class_id, $lecturer_id, $student_id, $status) {
        // Check if attendance already exists for this student on this date for this course
        $this->db->query('SELECT id FROM attendance WHERE date = :date AND student_id = :student_id AND course_id = :course_id');
        $this->db->bind(':date', $date);
        $this->db->bind(':student_id', $student_id);
        $this->db->bind(':course_id', $course_id);
        
        $row = $this->db->single();

        if ($this->db->rowCount() > 0) {
            // Update existing
            $this->db->query('UPDATE attendance SET status = :status, lecturer_id = :lecturer_id WHERE id = :id');
            $this->db->bind(':id', $row->id);
            $this->db->bind(':status', $status);
            $this->db->bind(':lecturer_id', $lecturer_id);
            return $this->db->execute();
        } else {
            // Insert new
            $this->db->query('INSERT INTO attendance (date, course_id, class_id, lecturer_id, student_id, status) VALUES (:date, :course_id, :class_id, :lecturer_id, :student_id, :status)');
            $this->db->bind(':date', $date);
            $this->db->bind(':course_id', $course_id);
            $this->db->bind(':class_id', $class_id);
            $this->db->bind(':lecturer_id', $lecturer_id);
            $this->db->bind(':student_id', $student_id);
            $this->db->bind(':status', $status);
            return $this->db->execute();
        }
    }

    /**
     * Get Attendance by Date and Course and Class
     */
    public function getAttendanceRecords($date, $course_id, $class_id) {
        $this->db->query('SELECT a.*, s.full_name, s.registration_number 
                          FROM attendance a 
                          JOIN students s ON a.student_id = s.id 
                          WHERE a.date = :date AND a.course_id = :course_id AND a.class_id = :class_id');
        $this->db->bind(':date', $date);
        $this->db->bind(':course_id', $course_id);
        $this->db->bind(':class_id', $class_id);
        return $this->db->resultSet();
    }

    /**
     * Get students for a specific class and course to mark attendance
     */
    public function getStudentsForAttendance($class_id, $course_id, $date) {
        // Left join with attendance to show current status if already marked
        $this->db->query('SELECT s.id as student_id, s.full_name, s.registration_number, a.status 
                          FROM students s 
                          LEFT JOIN attendance a ON s.id = a.student_id AND a.date = :date AND a.course_id = :course_id
                          WHERE s.class_id = :class_id AND (s.course_id = :course_id OR s.course_id IS NULL)
                          ORDER BY s.full_name ASC');
        $this->db->bind(':class_id', $class_id);
        $this->db->bind(':course_id', $course_id);
        $this->db->bind(':date', $date);
        return $this->db->resultSet();
    }
    
    /**
     * Get today's attendance stats
     */
    public function getTodayStats() {
        $today = date('Y-m-d');
        
        $this->db->query('SELECT 
                            SUM(CASE WHEN status = "Present" THEN 1 ELSE 0 END) as present,
                            SUM(CASE WHEN status = "Absent" THEN 1 ELSE 0 END) as absent,
                            SUM(CASE WHEN status = "Late" THEN 1 ELSE 0 END) as late,
                            SUM(CASE WHEN status = "Excused" THEN 1 ELSE 0 END) as excused
                          FROM attendance WHERE date = :today');
        $this->db->bind(':today', $today);
        return $this->db->single();
    }
}

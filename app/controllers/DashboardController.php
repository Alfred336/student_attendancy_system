<?php
/**
 * Dashboard Controller
 */
class DashboardController extends Controller {
    private $studentModel;
    private $courseModel;
    private $classModel;
    private $attendanceModel;

    public function __construct() {
        Auth::requireLogin();
        $this->studentModel = $this->model('Student');
        $this->courseModel = $this->model('Course');
        $this->classModel = $this->model('ClassModel');
        $this->attendanceModel = $this->model('Attendance');
    }

    public function index() {
        $totalStudents = $this->studentModel->getTotalStudents();
        $totalCourses = $this->courseModel->getTotalCourses();
        $totalClasses = $this->classModel->getTotalClasses();
        $todayStats = $this->attendanceModel->getTodayStats();

        $data = [
            'total_students' => $totalStudents,
            'total_courses' => $totalCourses,
            'total_classes' => $totalClasses,
            'today_stats' => $todayStats
        ];

        $this->view('dashboard/index', $data);
    }
}

<?php
/**
 * Report Controller
 */
class ReportController extends Controller {
    private $attendanceModel;
    private $courseModel;
    private $classModel;

    public function __construct() {
        Auth::requireLogin();
        $this->attendanceModel = $this->model('Attendance');
        $this->courseModel = $this->model('Course');
        $this->classModel = $this->model('ClassModel');
    }

    public function index() {
        Auth::requirePermission('view_reports');

        $records = [];
        $class_id = '';
        $course_id = '';
        $date = date('Y-m-d');

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $class_id = trim($_POST['class_id']);
            $course_id = trim($_POST['course_id']);
            $date = trim($_POST['date']);

            $records = $this->attendanceModel->getAttendanceRecords($date, $course_id, $class_id);
        }

        $data = [
            'courses' => $this->courseModel->getCourses(),
            'classes' => $this->classModel->getClasses(),
            'class_id' => $class_id,
            'course_id' => $course_id,
            'date' => $date,
            'records' => $records
        ];

        $this->view('reports/index', $data);
    }
}

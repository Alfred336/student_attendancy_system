<?php
/**
 * Attendance Controller
 */
class AttendanceController extends Controller {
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
        $data = [
            'courses' => $this->courseModel->getCourses(),
            'classes' => $this->classModel->getClasses(),
            'date' => date('Y-m-d')
        ];
        $this->view('attendance/index', $data);
    }

    public function take() {
        Auth::requirePermission('take_attendance');

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['search'])) {
            $class_id = trim($_POST['class_id']);
            $course_id = trim($_POST['course_id']);
            $date = trim($_POST['date']);

            $students = $this->attendanceModel->getStudentsForAttendance($class_id, $course_id, $date);

            $data = [
                'courses' => $this->courseModel->getCourses(),
                'classes' => $this->classModel->getClasses(),
                'class_id' => $class_id,
                'course_id' => $course_id,
                'date' => $date,
                'students' => $students
            ];
            $this->view('attendance/take', $data);

        } elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_attendance'])) {
            
            $class_id = trim($_POST['class_id']);
            $course_id = trim($_POST['course_id']);
            $date = trim($_POST['date']);
            $lecturer_id = Auth::getUserId();
            $statuses = $_POST['status'] ?? [];

            foreach ($statuses as $student_id => $status) {
                $this->attendanceModel->markAttendance($date, $course_id, $class_id, $lecturer_id, $student_id, $status);
            }

            // Redirect back with success message (can use session flash messages here)
            $_SESSION['flash_msg'] = "Attendance saved successfully.";
            $this->redirect('attendancecontroller/index');

        } else {
            $this->redirect('attendancecontroller/index');
        }
    }
}

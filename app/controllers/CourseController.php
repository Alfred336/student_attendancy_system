<?php
/**
 * Course Controller
 */
class CourseController extends Controller {
    private $courseModel;

    public function __construct() {
        Auth::requireLogin();
        $this->courseModel = $this->model('Course');
    }

    public function index() {
        $courses = $this->courseModel->getCourses();
        $this->view('courses/index', ['courses' => $courses]);
    }
}

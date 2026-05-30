<?php
/**
 * Class Controller
 */
class ClassController extends Controller {
    private $classModel;

    public function __construct() {
        Auth::requireLogin();
        $this->classModel = $this->model('ClassModel');
    }

    public function index() {
        // Here we just display them, only admin might have permission to manage but for now just view
        $classes = $this->classModel->getClasses();
        $this->view('classes/index', ['classes' => $classes]);
    }
}

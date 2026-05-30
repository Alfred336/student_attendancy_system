<?php
/**
 * Student Controller
 */
class StudentController extends Controller {
    private $studentModel;
    private $courseModel;
    private $classModel;

    public function __construct() {
        Auth::requireLogin();
        $this->studentModel = $this->model('Student');
        $this->courseModel = $this->model('Course');
        $this->classModel = $this->model('ClassModel');
    }

    public function index() {
        Auth::requirePermission('view_student');
        
        $students = $this->studentModel->getStudents();
        $this->view('students/index', ['students' => $students]);
    }

    public function create() {
        Auth::requirePermission('create_student');

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'registration_number' => trim($_POST['registration_number']),
                'full_name' => trim($_POST['full_name']),
                'gender' => trim($_POST['gender']),
                'dob' => trim($_POST['dob']),
                'phone' => trim($_POST['phone']),
                'email' => trim($_POST['email']),
                'address' => trim($_POST['address']),
                'course_id' => trim($_POST['course_id']),
                'class_id' => trim($_POST['class_id']),
                'error' => ''
            ];

            if ($this->studentModel->addStudent($data)) {
                $this->redirect('studentcontroller');
            } else {
                $data['error'] = 'Something went wrong';
                $this->view('students/create', $data);
            }
        } else {
            $data = [
                'registration_number' => '', 'full_name' => '', 'gender' => '',
                'dob' => '', 'phone' => '', 'email' => '', 'address' => '',
                'course_id' => '', 'class_id' => '', 'error' => '',
                'courses' => $this->courseModel->getCourses(),
                'classes' => $this->classModel->getClasses()
            ];
            $this->view('students/create', $data);
        }
    }

    public function edit($id) {
        Auth::requirePermission('edit_student');

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'registration_number' => trim($_POST['registration_number']),
                'full_name' => trim($_POST['full_name']),
                'gender' => trim($_POST['gender']),
                'dob' => trim($_POST['dob']),
                'phone' => trim($_POST['phone']),
                'email' => trim($_POST['email']),
                'address' => trim($_POST['address']),
                'course_id' => trim($_POST['course_id']),
                'class_id' => trim($_POST['class_id']),
                'error' => ''
            ];

            if ($this->studentModel->updateStudent($data)) {
                $this->redirect('studentcontroller');
            } else {
                $data['error'] = 'Something went wrong';
                $this->view('students/edit', $data);
            }
        } else {
            $student = $this->studentModel->getStudentById($id);
            
            $data = [
                'id' => $student->id,
                'registration_number' => $student->registration_number, 
                'full_name' => $student->full_name, 
                'gender' => $student->gender,
                'dob' => $student->dob, 
                'phone' => $student->phone, 
                'email' => $student->email, 
                'address' => $student->address,
                'course_id' => $student->course_id, 
                'class_id' => $student->class_id, 
                'error' => '',
                'courses' => $this->courseModel->getCourses(),
                'classes' => $this->classModel->getClasses()
            ];
            $this->view('students/edit', $data);
        }
    }

    public function delete($id) {
        Auth::requirePermission('delete_student');
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->studentModel->deleteStudent($id)) {
                $this->redirect('studentcontroller');
            } else {
                die('Something went wrong');
            }
        }
    }
}

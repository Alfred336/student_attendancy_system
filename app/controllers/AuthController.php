<?php
/**
 * Auth Controller
 */
class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    public function index() {
        if (Auth::isLoggedIn()) {
            $this->redirect('dashboard');
        }
        $this->view('auth/login', ['error' => '']);
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            if (empty($username) || empty($password)) {
                $this->view('auth/login', ['error' => 'Please enter username and password']);
                return;
            }

            $loggedInUser = $this->userModel->login($username, $password);

            if ($loggedInUser) {
                $this->createUserSession($loggedInUser);
            } else {
                $this->view('auth/login', ['error' => 'Password incorrect or user not found']);
            }
        } else {
            $this->index();
        }
    }

    public function createUserSession($user) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['username'] = $user->username;
        $_SESSION['role_id'] = $user->role_id;
        $_SESSION['role_name'] = $user->role_name;

        // Fetch and store permissions
        $_SESSION['permissions'] = $this->userModel->getUserPermissions($user->role_id);

        $this->redirect('dashboard');
    }

    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['username']);
        unset($_SESSION['role_id']);
        unset($_SESSION['role_name']);
        unset($_SESSION['permissions']);
        session_destroy();
        $this->redirect('auth');
    }
}

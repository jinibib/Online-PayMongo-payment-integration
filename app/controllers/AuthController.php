<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;

    public function __construct($conn) {
        $this->userModel = new User($conn);
    }

    public function login() {
        $err = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $res = $this->userModel->login($email, $password);
            if ($res['success']) {
                $_SESSION['user'] = ['id' => $res['id'], 'name' => $res['name'], 'email' => $res['email']];
                header('Location: /');
                exit;
            }
            $err = $res['message'];
        }
        include __DIR__ . '/../views/auth/login.php';
    }

    public function register() {
        $err = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            if (empty($name) || empty($email) || empty($password)) {
                $err = 'Please fill all fields.';
            } elseif ($password !== $confirm) {
                $err = 'Passwords do not match.';
            } else {
                $res = $this->userModel->register($name, $email, $password);
                if ($res['success']) {
                    $_SESSION['user'] = ['id' => $res['id'], 'name' => $name, 'email' => $email];
                    header('Location: /');
                    exit;
                }
                $err = $res['message'];
            }
        }
        include __DIR__ . '/../views/auth/register.php';
    }

    public function logout() {
        unset($_SESSION['user']);
        header('Location: /');
        exit;
    }
}

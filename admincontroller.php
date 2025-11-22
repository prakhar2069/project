<?php
class AdminController {
    private $admin;

    public function __construct($admin) {
        $this->admin = $admin;
    }

    public function login($username, $password) {
        $admin = $this->admin->login($username, $password);
        if ($admin) {
            // store only necessary session data
            $_SESSION['admin'] = $admin[username];
            header("Location: views/admin/dashboard.php");
            exit();
        } else {
            return "Invalid username or password!";
        }
    }

    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        header("Location: views/admin/login.php");
        exit();
    }
}




?php
class AdminController {
    private $admin;

    public function __construct($admin) {
        $this->admin = $admin;
    }

    public function login($username, $password) {
        $admin = $this->admin->login($username, $password);
        if ($admin) {
            $_SESSION['admin'] = $admin;
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $msg = "Invalid username or password!";
            return $msg;
        }
    }

    public function logout() {
        session_destroy();
        header("Location: login.php");
        exit();
    }
}
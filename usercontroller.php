<?php
class UserController {
    private $user;

    public function __construct($user) {
        $this->user = $user;
    }

    public function login($username, $password) {
        $user = $this->user->login($username, $password);
        if ($user) {
            $_SESSION['user'] = $user;
            header("Location: user_dashboard.php");
            exit();
        } else {
            $msg = "Invalid username or password!";
            return $msg;
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit();
    }
}
class User {
    private $username;
    private $password;

    public function __construct($username, $password) {
        $this->username = $username;
        $this->password = $password;
    }

    public function login($username, $password) {
        if ($username == $this->username && $password == $this->password) {
            return $this;
        } else {
            return false;
        }
    }
}
$user = new User('john', 'password123');
$userController = new UserController($user);

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $msg = $userController->login($username, $password);
    if ($msg) {
        echo $msg;
    }
}
<?php
if (!class_exists('User')) {
class User {
    private $conn;

    // Constructor to receive database connection
    public function __construct($dbConn) {
        $this->conn = $dbConn;
    }

    // Login function to validate user credentials
    public function login($username, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM user WHERE username = ?  AND  password = ?");
        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }

        $stmt->bind_param("ss", $username,$password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
               // Return user data if login is successful
               return [
                'id' => $row['id'],
                'username' => $row['username'],
                'email' => $row['email']
            ];
            }
        }

        return false; // Login failed
    }
}
}
?>

<?php
class Admin {
    private $conn;
    private $table = 'admin';

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function login($username, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM $this->table WHERE username=? AND password=?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
<?php
class User {
    private $conn;
    private $table = "accounts";

    public $username;
    public $password;

    public function __construct($db){
        $this->conn = $db;
    }

    public function login(){
        $query = "SELECT * FROM $this->table WHERE username=? AND password=?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$this->username, $this->password]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
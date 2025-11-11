<?php

require_once __DIR__ . '/Connection.php';

class UserModel {
    private $pdo;

    public function __construct() {
        $this -> pdo = Connection::conectar();
    }

    public function getAllUsers() {
        $stmt = $this -> pdo -> query("SELECT * FROM Users");
        return $stmt -> fetchAll();
    }
}

?>
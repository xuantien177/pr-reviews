<?php
class DB {
    private $pdo;

    public function __construct() {
        $this->pdo = new PDO(
            'mysql:host=localhost;dbname=test;charset=utf8',
            'root',
            'root'
        );
    }

    public function findUser($username, $password) {
        $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
        return $this->pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
    }

    public function getOrder($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM orders WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

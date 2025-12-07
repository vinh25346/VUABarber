<?php

class AdminModel {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function checkLogin($username, $password) {
        $sql = "SELECT * FROM admin 
                WHERE username = :u AND password = :p
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':u' => $username,
            ':p' => $password
        ]);

        return $stmt->fetch();
    }
}

<?php
class Usuario {
    private $conn;

    public function __construct($db){
        $this->conn = $db;
    }

    public function createUsuario($username, $password, $nome, $sobrenome, $data){
        $sql = "INSERT INTO cadastrar_usuario (username, password, nome, sobrenome, data) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $password = password_hash($password, PASSWORD_DEFAULT);
        return $stmt->execute([$username, $password, $nome, $sobrenome, $data]);
    }

    public function getUsuario($username){
        $sql = "SELECT * FROM cadastrar_usuario WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

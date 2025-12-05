<?php
class Database {
    private $host = 'localhost';
    private $dbname = 'cadastro_senai';
    private $username = 'root';
    private $password = 'root';
    private $pdo;

    public function __construct() {
        try {
            // Cria o PDO
            $this->pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
                $this->username,
                $this->password
            );
            // Configura para lançar exceções em caso de erro
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Erro na conexão com o banco de dados: " . $e->getMessage());
        }
    }

    public function getConnection() {
        return $this->pdo;
    }
}

$db = new Database();
$conn = $db->getConnection();
?>

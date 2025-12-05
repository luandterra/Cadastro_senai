<?php
class Aluno {
    private $conn;

    public function __construct($conn){
        $this->conn = $conn; // Recebe o PDO
    }

    // Criar aluno
    public function createAluno($nome, $sobrenome, $data, $cpf, $ra, $endereco){
        $sql = "INSERT INTO cadastrar_aluno (nome, sobrenome, data, cpf, ra, endereco) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$nome, $sobrenome, $data, $cpf, $ra, $endereco]);
    }

    // Listar todos os alunos
    public function getAlunos(){
        $sql = "SELECT * FROM cadastrar_aluno ORDER BY nome ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar aluno por CPF
    public function getAlunoPorCpf($cpf){
        $sql = "SELECT * FROM cadastrar_aluno WHERE cpf = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$cpf]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Atualizar aluno
    public function updateAluno($id, $nome, $sobrenome, $data, $cpf, $ra, $endereco){
        $sql = "UPDATE cadastrar_aluno 
                SET nome = ?, sobrenome = ?, data = ?, cpf = ?, ra = ?, endereco = ? 
                WHERE id_aluno = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$nome, $sobrenome, $data, $cpf, $ra, $endereco, $id]);
    }

    // Deletar aluno
    public function deleteAluno($id){
        $sql = "DELETE FROM cadastrar_aluno WHERE id_aluno = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>

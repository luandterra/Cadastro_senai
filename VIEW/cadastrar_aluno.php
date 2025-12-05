<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

require_once '../MODEL/aluno_model.php';
require_once '../CONFIG/db.php'; // sua conexão PDO

$alunoModel = new Aluno($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $sobrenome = $_POST['sobrenome'];
    $data = $_POST['data'];
    $cpf = $_POST['cpf'];
    $ra = $_POST['ra'];
    $endereco = $_POST['endereco'];

    $alunoModel->createAluno($nome, $sobrenome, $data, $cpf, $ra, $endereco);
    header("Location: aluno.php"); // volta pra lista de alunos
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Aluno - SENAI</title>
    <link rel="stylesheet" href="../CSS/cadastrar_aluno.css">
</head>
<body>
    <header>
        <img src="../IMAGES/SENAI_São_Paulo_logo.png" alt="">
        <p>Sistema de Gestão de atividades<br>São Carlos - SP</p>
    </header>
    <div class="titulo">
        <h1>Cadastrar</h1>
    </div>
    <div class="form-container">
        <div class="formulario">
            <form method="POST">
                <div class="direcao">
                    <div class="esquerda">
                        <input type="text" name="nome" placeholder="Nome" required><br>
                        <input type="text" name="sobrenome" placeholder="Sobrenome" required><br>
                        <input type="date" name="data" placeholder="Data de Nascimento" required>
                    </div>
                    <div class="direira">
                        <input type="text" name="cpf" placeholder="CPF" required><br>
                        <input type="text" name="ra" placeholder="RA" required><br>
                        <input type="text" name="endereco" placeholder="Endereço" required>
                    </div>
                </div>
            </div>
                <div class="botao">
                    <a href="aluno.php">Voltar</a>
                    <button type="submit">Cadastrar</button>
                </div>
            </form>
    </div>
</body>
</html>

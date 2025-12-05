<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

require_once '../CONFIG/db.php';
require_once '../MODEL/aluno_model.php';

$alunoModel = new Aluno($conn);
$alunos = $alunoModel->getAlunos();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Lista de Alunos - SENAI</title>
<link rel="stylesheet" href="../CSS/alunos.css">
</head>
<body>
<div class="sidebar">
    <img src="../IMAGES/SENAI_São_Paulo_logo.png" alt="">
    <p>Sistema de Gestão de atividades<br>São Carlos - SP</p>
    <button>Alunos</button>
    <div style="flex-grow: 1;"></div>
    <form method="POST" action="index.html">
      <button type="submit">Sair</button>
    </form>
</div>

<div class="main">
    <h2>Alunos</h2>
    <div class="top-bar">
      <a href="cadastrar_aluno.php"><button class="add-btn">Adicionar</button></a>
    </div>
    <div class="fundo">
      <table>
        <tr>
          <th>CPF</th>
          <th>Nome</th>
          <th>Sobrenome</th>
          <th>Data de Nascimento</th>
        </tr>
        <?php foreach($alunos as $aluno): ?>
        <tr>
          <td><?= htmlspecialchars($aluno['CPF']) ?></td>
          <td><?= htmlspecialchars($aluno['NOME']) ?></td>
          <td><?= htmlspecialchars($aluno['SOBRENOME']) ?></td>
          <td><?= htmlspecialchars($aluno['DATA']) ?></td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>
</div>
</body>
</html>
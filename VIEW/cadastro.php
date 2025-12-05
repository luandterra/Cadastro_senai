<?php
require_once '../CONFIG/db.php'; 
require_once '../CONTROLLER/usuario_controller.php';

$controller = new UsuarioController($conn);
$controller->cadastrar();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro - SENAI</title>
  <link rel="stylesheet" href="../CSS/cadastrar.css">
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
                      <input type="text" name="username" placeholder="Username" required>
                      <br>
                      <input type="password" name="password" placeholder="Password" required>
                      <br>
                      <input type="password" name="confirm-password" placeholder="Confirm Password" required>
                  </div>
                  <div class="direira">
                      <input type="text" name="nome" placeholder="Nome" required>
                      <br>
                      <input type="text" name="sobrenome" placeholder="Sobrenome" required>
                      <br>
                      <input type="date" name="data" required>
                  </div>
              </div>
        </div>
              <div class="botao">
                  <a href="login.php">Voltar</a>
                  <button type="submit">Cadastrar</button>
              </div>
        </form>
  </div>
</body>
</html>
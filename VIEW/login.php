<?php
require_once '../CONFIG/db.php';
require_once '../CONTROLLER/usuario_controller.php';

$controller = new UsuarioController($conn);
$controller->login();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Login - SENAI</title>
  <link rel="stylesheet" href="../CSS/login.css">
</head>
<body>
  <div class="login-container">
    <form class="login-box" method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <br><br>
      <div class="button">
        <button type="submit">Entrar</button>
        <a href="cadastro.php">Cadastrar-se</a>
      </div>
    </form>
  </div>

  <div class="direito">
    <img src="../IMAGES/SENAI_São_Paulo_logo.png" alt="">
    <p>Sistema de Gestão de atividades<br>São Carlos - SP</p>
  </div>
</body>
</html>
<?php
require_once '../MODEL/usuario_model.php';
require_once '../VIEW/usuarioView.php';

class UsuarioController {
    private $modelUsuario;
    private $view;

    public function __construct($db){
        $this->modelUsuario = new Usuario($db);
        $this->view = new UsuarioView();
    }

    public function cadastrar(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $confirm  = $_POST['confirm-password'];
            $nome     = $_POST['nome'];
            $sobrenome= $_POST['sobrenome'];
            $data     = $_POST['data'];

            if ($password === $confirm) {
                $this->modelUsuario->createUsuario($username, $password, $nome, $sobrenome, $data);
                $this->view->redirect("login.php");
            } else {
                echo "Senhas não conferem!";
            }
        }
    }

    public function login(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $usuario = $this->modelUsuario->getUsuario($username);
            if ($usuario && password_verify($password, $usuario['PASSWORD'])) {
                session_start();
                $_SESSION['usuario'] = $usuario['USERNAME'];
                $this->view->redirect("aluno.php");
            } else {
                echo "Usuário ou senha inválidos!";
            }
        }
    }

    public function logout(){
        session_start();
        session_destroy();
        $this->view->redirect("login.php");
    }
}

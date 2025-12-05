<?php
require_once '../MODEL/aluno_model.php';
require_once '../VIEW/alunoView.php';

class AlunoController {
    private $modelAluno;
    private $view;

    public function __construct($db){
        $this->modelAluno = new Aluno($db);
        $this->view = new AlunoView();
    }

    // Criar aluno
    public function createAluno(){
        $data = json_decode(file_get_contents("php://input"), true);

        if(isset($data['nome']) &&
           isset($data['sobrenome']) &&
           isset($data['data']) &&
           isset($data['cpf']) &&
           isset($data['ra']) &&
           isset($data['endereco'])
        ){
            $this->modelAluno->createAluno(
                $data['nome'],
                $data['sobrenome'],
                $data['data'],
                $data['cpf'],
                $data['ra'],
                $data['endereco']
            );
            $this->view->sendResponse(['message' => 'Aluno cadastrado com sucesso!'], 201);
        } else {
            $this->view->sendResponse(['message' => 'Dados inválidos!'], 400);
        }
    }

    // Listar todos os alunos
    public function getAlunos(){
        $alunos = $this->modelAluno->getAlunos();
        $this->view->sendResponse($alunos);
    }

    // Buscar aluno por CPF
    public function getAlunoPorCpf($cpf){
        $aluno = $this->modelAluno->getAlunoPorCpf($cpf);
        if($aluno){
            $this->view->sendResponse($aluno);
        } else {
            $this->view->sendResponse(['message' => 'Aluno não encontrado!'], 404);
        }
    }

    // Atualizar aluno
    public function updateAluno($id){
        $data = json_decode(file_get_contents("php://input"), true);

        if(isset($data['nome']) &&
           isset($data['sobrenome']) &&
           isset($data['data']) &&
           isset($data['cpf']) &&
           isset($data['ra']) &&
           isset($data['endereco'])
        ){
            $this->modelAluno->updateAluno(
                $id,
                $data['nome'],
                $data['sobrenome'],
                $data['data'],
                $data['cpf'],
                $data['ra'],
                $data['endereco']
            );
            $this->view->sendResponse(['message' => 'Aluno atualizado com sucesso!'], 200);
        } else {
            $this->view->sendResponse(['message' => 'Dados inválidos!'], 400);
        }
    }

    // Deletar aluno
    public function deleteAluno($id){
        $this->modelAluno->deleteAluno($id);
        $this->view->sendResponse(['message' => 'Aluno deletado com sucesso!'], 200);
    }
}
?>

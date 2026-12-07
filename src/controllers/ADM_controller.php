<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

require_once __DIR__ . '/../models/Professor_model.php';
require_once __DIR__ . '/../models/Aluno_model.php';
require_once __DIR__ . '/../models/TabelaDadosAlgebrando_model.php'; 

class ADM_controller
{
    private $conexao;
    private $professorModel;
    private $alunoModel;
    private $turmaModel;
    private $tabeladadosAlgebrandoModel;

    public function __construct($conexao) {
        // SEGURANÇA: Só o ADM entra neste controlador
        requireAuth('adm'); 
        $this->conexao = $conexao;
        
        // Inicialização de todos os modelos necessários
        $this->professorModel = new ProfessorModel($this->conexao);
        $this->alunoModel = new AlunoModel($this->conexao);
        
        // Se getAllTurmas está no AlunoModel, apontamos para ele
        $this->turmaModel = $this->alunoModel; 
        
        // Caso possua um AuthModel para o clima no login
        if (class_exists('AuthModel')) {
            $this->authModel = new AuthModel($this->conexao);
        }
    }

    // --- LISTAGENS ---

    public function listAluno() {
        $alunos = $this->alunoModel->getAllAlunos(); 
        include __DIR__ . '/../views/adm/ListAluno.php';
    }

    public function listProfessor() {
        $professores = $this->professorModel->getAllProfessores(); 
        include __DIR__ . '/../views/adm/ListProfessor.php';
    }

    public function showDashboard() {
        require_once __DIR__ . '/../views/adm/Dashboard_login.php';
    }

    public function showServicesPage() {
        require_once __DIR__ . '/../views/adm/Dashboard_servicos.php';
    }

    public function handleSelection() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tipo_assunto = $_POST['tipo_assunto'] ?? '';

            if ($tipo_assunto === 'servicos') {
                header("Location: index.php?controller=adm&action=showServicesPage");
            } elseif ($tipo_assunto === 'grafico') {
                header("Location: index.php?controller=grafico&action=viewProvasPorProfessorEDisciplina");
            } else {
                header("Location: index.php?controller=adm&action=showDashboard&error=opcao_invalida");
            }
            exit();
        }
    }

    // --- PROFESSOR: CADASTRO E EDIÇÃO ---

    public function showProfessorRegisterForm() {
        $isUpdating = false; 
        $professorData = []; 
        $errors = "";                
        require_once __DIR__ . '/../views/adm/Register_professor.php';
    }

    public function showEditFormProfessor($id) {
        if (!empty($id)) {
            $professorData = $this->professorModel->getProfessorById($id); 
            if ($professorData) {
                $isUpdating = true;
                include __DIR__ . '/../views/adm/Register_professor.php';
            } else {
                displayErrorPage("Professor não encontrado.", 'index.php?controller=adm&action=listProfessor');
            }
        } else {
            header("Location: index.php?controller=adm&action=listProfessor");
        }
    }

    // [ALTERADO] Validação e tratamento de erro na inserção de professor
    public function registerProfessor() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultado = $this->professorModel->registerProfessor($_POST);

            if ($resultado === true) {
                header("Location: index.php?controller=adm&action=listProfessor&success=cadastrado");
            } else {
                $errors = is_string($resultado) ? $resultado : "Erro ao cadastrar professor.";
                $professorData = $_POST;
                $isUpdating = false;
                include __DIR__ . '/../views/adm/register_professor.php';
            }
            exit();
        }
    }

    // [ALTERADO] Validação e tratamento de erro na atualização de professor
    public function updateProfessor() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_professor'])) {
            $dadosParaAtualizar = [
                'id_professor'      => trim($_POST['id_professor']),
                'registroProfessor' => trim($_POST['registroProfessor'] ?? ''),
                'nome'              => trim($_POST['nomeProfessor'] ?? ''),
                'email'             => trim($_POST['emailProfessor'] ?? ''),
                'endereco'          => trim($_POST['enderecoProfessor'] ?? ''),
                'telefone'          => trim($_POST['telefoneProfessor'] ?? ''),
            ];

            if (!empty($_POST['novaSenha'])) {
                $dadosParaAtualizar['novaSenha'] = $_POST['novaSenha'];
            }

            $resultado = $this->professorModel->updateProfessor($dadosParaAtualizar);

            if ($resultado === true) {
                header("Location: index.php?controller=adm&action=listProfessor&success=atualizado");
            } else {
                $errors = is_string($resultado) ? $resultado : "Erro ao atualizar professor.";
                $professorData = $_POST;
                $isUpdating = true;
                include __DIR__ . '/../views/adm/Register_professor.php';
            }
            exit();
        }
    }

    // --- ALUNO: CADASTRO E EDIÇÃO ---

    public function showAlunoRegisterForm() {
        $isUpdating = false;
        $alunoData = [];
        $turmas = $this->turmaModel->getAllTurmas(); 
        require_once __DIR__ . '/../views/adm/Register_aluno.php';
    }

    public function showEditFormAluno($id) {
        if (!empty($id)) {
            $alunoData = $this->alunoModel->getAlunoById($id); 
            $turmas = $this->turmaModel->getAllTurmas();

            if ($alunoData) {
                $isUpdating = true;
                include __DIR__ . '/../views/adm/Register_aluno.php';
            } else {
                displayErrorPage("Aluno não encontrado.", 'index.php?controller=adm&action=listAluno');
            }
        } else {
            header("Location: index.php?controller=adm&action=listAluno");
        }
    }

    // [ALTERADO] Validação e tratamento de erro na inserção de aluno
    public function registerAluno() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultado = $this->alunoModel->registerAluno($_POST);

            if ($resultado === true) {
                header("Location: index.php?controller=adm&action=listAluno&success=cadastrado");
            } else {
                $errors = is_string($resultado) ? $resultado : "Erro ao cadastrar aluno.";
                $alunoData = $_POST;
                $isUpdating = false;
                $turmas = $this->turmaModel->getAllTurmas();
                include __DIR__ . '/../views/adm/Register_aluno.php';
            }
            exit();
        }
    }

    // [ALTERADO] Validação e tratamento de erro na atualização de aluno
    public function updateAluno() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_aluno'])) {
            $dadosParaAtualizar = [
                'id_aluno'        => trim($_POST['id_aluno']),
                'matricula'       => trim($_POST['matricula'] ?? ''),
                'nome'            => trim($_POST['nome'] ?? ''),
                'cpf'             => trim($_POST['cpf'] ?? ''),
                'email'           => trim($_POST['email'] ?? ''),
                'data_nascimento' => trim($_POST['data_nascimento'] ?? ''),
                'endereco'        => trim($_POST['endereco'] ?? ''),
                'cidade'          => trim($_POST['cidade'] ?? ''),
                'telefone'        => trim($_POST['telefone'] ?? ''),
                'Turma_id_turma'  => trim($_POST['Turma_id_turma'] ?? ''),
            ];

            if (!empty($_POST['novaSenha'])) {
                $dadosParaAtualizar['novaSenha'] = $_POST['novaSenha'];
            }

            $resultado = $this->alunoModel->updateAluno($dadosParaAtualizar);

            if ($resultado === true) {
                header("Location: index.php?controller=adm&action=listAluno&success=atualizado");
            } else {
                $errors = is_string($resultado) ? $resultado : "Erro ao atualizar aluno.";
                $alunoData = $dadosParaAtualizar;
                $isUpdating = true;
                $turmas = $this->turmaModel->getAllTurmas();
                include __DIR__ . '/../views/adm/Register_aluno.php';
            }
            exit();
        }
    }

    // --- EXCLUSÃO ---

    public function deleteProfessor($id) {
        if (!empty($id)) {
            $this->professorModel->deleteProfessor($id);
        }
        header("Location: index.php?controller=adm&action=listProfessor");
        exit();
    }

    public function deleteAluno($id) {
        if (!empty($id)) {
            $this->alunoModel->deleteAluno($id);
        }
        header("Location: index.php?controller=adm&action=listAluno");
        exit();
    }

    // --- AUXILIARES E LOGIN ---

    public function showLoginForm() {
        if (isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
            $this->redirectByRole($_SESSION['tipo_usuario']);
            return;
        }
        // Fallback para o clima se o modelo existir
        $clima = (isset($this->authModel)) ? $this->authModel->getWeather("Machado,MG") : null;
        require_once __DIR__ . '/../views/auth/Login.php';
    }

    private function redirectByRole($tipo) {
        if ($tipo === 'adm') {
            header("Location: index.php?controller=adm&action=showServicesPage");
        } elseif ($tipo === 'professor') {
            header("Location: index.php?controller=dashboard&action=showProfessorDashboard");
        } else {
            header("Location: index.php?controller=dashboard&action=showAlunoDashboard");
        }
        exit();
    }
}

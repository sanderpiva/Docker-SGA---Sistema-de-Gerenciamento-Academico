<?php


require_once __DIR__ . '/../models/Aluno_model.php'; // Adicione esta linha!
require_once __DIR__ . '/../models/DinamicActions_model.php'; // Adicione esta linha!
require_once __DIR__ . '/../models/Turma_model.php'; // Adicione esta linha!

class Aluno_controller
{
    private $turmaModel; 
    private $alunoModel;
    private $dinamicActions; 
    private $conexao; 
    
    /**
     * Construtor da classe Turma_controller.
     * Recebe a conexão com o banco de dados para passar ao modelo.
     * @param object $conexao Objeto de conexão com o banco de dados.
     */
    public function __construct($conexao) {
        
        $this->conexao = $conexao; 
        $this->alunoModel = new AlunoModel($this->conexao); 
        $this->dinamicActions = new DinamicActionsModel($this->conexao); 
        $this->turmaModel = new TurmaModel($this->conexao);
        //
        $this->questaoModel = new QuestoesModel($this->conexao);
        
         
    }

    public function showDashboard()
    {   
        requireAuth('aluno');
        echo "<h1>Bem-vindo ao Dashboard do Aluno</h1>";
        require_once __DIR__ . '/../views/aluno/Dashboard_login.php';
    }

    public function showStaticServicesPage()
    {
        requireAuth('aluno');
        require_once __DIR__ . '/../views/aluno/Dashboard_algebrando.php'; // ATENÇÃO: Verifique este caminho
    }

    
    public function handleSelection()
    {
        requireAuth('aluno');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tipo_atividade = $_POST['tipo_atividade'] ?? '';

            if ($tipo_atividade === 'dinamica') {
                
                header("Location: index.php?controller=aluno&action=showDynamicServicesPage");
                exit();
            } elseif ($tipo_atividade === 'estatica') {
                header("Location: index.php?controller=aluno&action=showStaticServicesPage");
                exit();
            } else {
                $error = "Selecione uma opção válida.";
                require_once __DIR__ . '/../views/aluno/Dashboard_login.php';
            }
        } else {
            $error = "Requisição inválida."; // Mensagem mais apropriada para GET em um handler POST
            require_once __DIR__ . '/../views/aluno/Dashboard_login.php';
        }
    }

    //Matemática Estática: Algebrando
    // 🔥 Novo método para acessar PA.php
    public function viewPA() {
        requireAuth('aluno');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        
        $_SESSION['pa_status'] = 1;
        
        require_once __DIR__ . '/../views/aluno/matematica-estatica/pa.php';
    }

    // 🔥 Novo método para acessar PG.php
    public function viewPG() {
        requireAuth('aluno');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        
        $_SESSION['pg_status'] = 1;
        
        require_once __DIR__ . '/../views/aluno/matematica-estatica/pg.php';

    }
    // 🔥 Novo método para acessar Porcentagem.php
    public function viewPorcentagem() {
        requireAuth('aluno');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        
        $_SESSION['porcentagem_status'] = 1;
        
        require_once __DIR__ . '/../views/aluno/matematica-estatica/porcentagem.php';
    }
    // 🔥 Novo método para acessar Proporcao.php
    public function viewProporcao() {
        requireAuth('aluno');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        
        $_SESSION['proporcao_status'] = 1;
        
        require_once __DIR__ . '/../views/aluno/matematica-estatica/proporcao.php';
    }

    // 🔥 Novo método para acessar Prova.php
    public function viewProva() {
       requireAuth('aluno'); 
       if (session_status() === PHP_SESSION_NONE) {
        session_start();
        }

        // Zera as variáveis de progresso das atividades
         unset($_SESSION['pa_status'], $_SESSION['pg_status'], $_SESSION['porcentagem_status'], $_SESSION['proporcao_status']);

        require_once __DIR__ . '/../views/aluno/matematica-estatica/prova.php';

    }
    //FIM Matemática Estática: Algebrando

    public function showDynamicOptions() {
        requireAuth('aluno');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || $_SESSION['tipo_usuario'] !== 'aluno') {
            header("Location: index.php?controller=auth&action=showLoginForm");
            exit();
        }
        $erro_form = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['turma_selecionada']) && !empty($_POST['turma_selecionada']) &&
                isset($_POST['disciplina_selecionada']) && !empty($_POST['disciplina_selecionada'])) {
                $_SESSION['turma_selecionada'] = $_POST['turma_selecionada'];
                $_SESSION['disciplina_selecionada'] = $_POST['disciplina_selecionada'];
                header('Location: index.php?controller=aluno&action=showDynamicServicesPage');
                exit();
            } else {
                $erro_form = "Por favor, selecione tanto a Turma quanto a Disciplina.";
            }
        }
        $turmas = $this->alunoModel->getAllTurmas();
        $disciplinas = $this->alunoModel->getAllDisciplinas();
        require_once __DIR__ . '/../views/aluno/Dinamic_selection.php';
    }

    public function showDynamicServicesPage()
    {   
        requireAuth('aluno');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || $_SESSION['tipo_usuario'] !== 'aluno') {
            header("Location: index.php?controller=auth&action=showLoginForm");
            exit();
        }

        $turma_selecionada = $_SESSION['turma_selecionada'] ?? null;
        $disciplina_selecionada = $_SESSION['disciplina_selecionada'] ?? null;

        if (!$turma_selecionada || !$disciplina_selecionada) {
            $_SESSION['erro_selecao'] = "Por favor, selecione a turma e a disciplina para ver os conteúdos.";
            header('Location: index.php?controller=aluno&action=showDynamicOptions');
            //exit();
        }

        $conteudos = $this->dinamicActions->getConteudosPorTurmaEDisciplina($turma_selecionada, $disciplina_selecionada);

        
        $erro_conexao = null; 

        require_once __DIR__ . '/../views/aluno/Dashboard_dinamico.php';
    }

    public function detalheConteudoDinamico() {
        requireAuth('aluno');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        
        if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || $_SESSION['tipo_usuario'] !== 'aluno') {
            header("Location: index.php?controller=auth&action=showLoginForm");
            exit(); 
        }

        $id_conteudo = $_GET['id'] ?? null; 

        $conteudo = false; 
        $erro = null; 
        $imagem_associada = null; 

        if (!$id_conteudo || !is_numeric($id_conteudo)) {
            $erro = "ID de conteúdo inválido ou não fornecido.";
        } else {
            $conteudo = $this->dinamicActions->getConteudoById((int)$id_conteudo);

            if (!$conteudo) {
                $erro = "Conteúdo não encontrado para o ID fornecido.";
            }
        }
        
        
        require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'aluno' . DIRECTORY_SEPARATOR . 'Detalhe_conteudo.php';
    }

    //EXERCICIOS DINAMICOS: TESTE
    // NOVO MÉTODO: Para o exercício de Progressão Aritmética (PA)
    public function exercicioPA() {
        requireAuth('aluno');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || $_SESSION['tipo_usuario'] !== 'aluno') {
            header("Location: index.php?controller=auth&action=showLoginForm");
            exit();
        }

        require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'aluno' . DIRECTORY_SEPARATOR . 'exercicio_pa.php';
    }

    //Tentativa de fazer prova dinamica

    public function showQuestionsTest() { 
        requireAuth('aluno');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || $_SESSION['tipo_usuario'] !== 'aluno') {
            header("Location: index.php?controller=auth&action=showLoginForm");
            exit();
        }

        $disciplina_selecionada = $_SESSION['disciplina_selecionada'] ?? null; 

        if (!is_numeric($disciplina_selecionada)) {
            $erro = "Disciplina não selecionada ou inválida na sessão.";
            $questoes_prova = []; // [MUDANÇA 1]: Inicialize como um array vazio para a view
            require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'aluno' . DIRECTORY_SEPARATOR . 'Prova-dinamica.php';
            return; // Interrompe a execução
        }
        
        $disciplina_selecionada = (int)$disciplina_selecionada;

        $questoes_encontradas = $this->alunoModel->getQuestionsTest($disciplina_selecionada); // [MUDANÇA 4]: Use $this->alunoModel se for o mesmo arquivo do controller

        if (empty($questoes_encontradas)) { 
            $erro = "Nenhuma questão encontrada para a disciplina selecionada."; // [MUDANÇA 6]: Mensagem de erro mais precisa
            $questoes_prova = []; // Garante que a variável para a view é um array vazio
        } else {
            $questoes_prova = $questoes_encontradas; // Atribui o array de questões para a variável da view
        }

        require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'aluno' . DIRECTORY_SEPARATOR . 'Prova-dinamica.php';
    }
}
?>

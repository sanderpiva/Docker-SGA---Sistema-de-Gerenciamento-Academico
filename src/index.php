<?php
require_once __DIR__ . '/config/conexao.php'; 

$conexao = conectarBD();

if ($conexao === null) {
    echo "<h1>Erro Crítico: Não foi possível conectar ao banco de dados.</h1>";
    exit(); 
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Inclusão de todos os controladores
require_once __DIR__ . '/controllers/Auth_controller.php';
require_once __DIR__ . '/controllers/Dashboard_controller.php';
require_once __DIR__ . '/controllers/Professor_controller.php';
require_once __DIR__ . '/controllers/Aluno_controller.php';
require_once __DIR__ . '/controllers/Turma_controller.php';
require_once __DIR__ . '/controllers/Disciplina_controller.php';
require_once __DIR__ . '/controllers/Matricula_controller.php';
require_once __DIR__ . '/controllers/Prova_controller.php';
require_once __DIR__ . '/controllers/Questoes_controller.php';
require_once __DIR__ . '/controllers/Respostas_controller.php';
require_once __DIR__ . '/controllers/Conteudo_controller.php';
require_once __DIR__ . '/controllers/ADM_controller.php'; 
require_once __DIR__ . '/app/controllers/Grafico_controller.php';
    
function redirect($url) {
    header("Location: " . $url);
    exit(); 
}

function displayErrorPage($message, $homeUrl = 'index.php?controller=auth&action=showLoginForm') {
    global $errorMessage, $homeUrlForButton;
    $errorMessage = $message;
    $homeUrlForButton = $homeUrl;
    require __DIR__ . '/views/auth/error.php'; 
    exit(); 
}

/**
 * Função de Autenticação Central
 */
function requireAuth($allowedType = null) {
    if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
        header("Location: index.php?controller=auth&action=showLoginForm");
        exit();
    }

    if ($allowedType && $_SESSION['tipo_usuario'] !== $allowedType) {
        // Se for ADM, ele ignora o erro de tipo e prossegue
        if ($_SESSION['tipo_usuario'] === 'adm') {
            return;
        }
        $tipoNome = $allowedType === 'adm' ? 'Administradores' : ucfirst($allowedType) . 's';
        displayErrorPage("Acesso Negado. Esta área é exclusiva para $tipoNome.");
    }
}

$controllerParam = $_GET['controller'] ?? 'auth';
$actionParam = $_GET['action'] ?? 'showLoginForm';

$formattedName = (strtolower($controllerParam) === 'adm') ? 'ADM' : ucfirst($controllerParam);
$controllerClassName = $formattedName . '_controller';

if (!class_exists($controllerClassName)) {
    displayErrorPage("Controller '$controllerClassName' not found.");
}

// Controllers que recebem a conexão com o banco no construtor
$controllersWithDb = [
    'Turma_controller', 'Professor_controller', 'Aluno_controller', 
    'Conteudo_controller', 'Disciplina_controller', 'Matricula_controller', 
    'Prova_controller', 'Questoes_controller', 'Respostas_controller', 
    'Grafico_controller', 'ADM_controller'
];

if (in_array($controllerClassName, $controllersWithDb)) {
    $controller = new $controllerClassName($conexao);
} else {
    $controller = new $controllerClassName();
}

$methodToCall = $actionParam;

if (method_exists($controller, $methodToCall)) {
    
    // Configuração de Restrições
    $professorOnly = ['Conteudo_controller', 'Prova_controller', 'Questoes_controller', 'Respostas_controller'];
    $admOnly = ['ADM_controller', 'Turma_controller', 'Disciplina_controller', 'Matricula_controller', 'Grafico_controller'];

    // LÓGICA DE PROTEÇÃO CENTRALIZADA
    if ($controllerClassName !== 'Auth_controller') {
        
        // 1. VERIFICAÇÃO DE PASSE LIVRE PARA ADM
        // Se o usuário for ADM, ele ignora as listas restritivas e o sistema prossegue
        if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'adm') {
            // Permitir acesso total
        } 
        else {
            // 2. REGRAS PARA OUTROS USUÁRIOS
            if (in_array($controllerClassName, $professorOnly)) {
                requireAuth('professor');
            } 
            elseif (in_array($controllerClassName, $admOnly)) {
                requireAuth('adm');
            }
        }
    }

    // Gerenciamento de Rotas Específicas
    switch ($methodToCall) {
        case 'showEditForm':
        case 'showEditFormProfessor':
        case 'showEditFormAluno':
            if ($controllerClassName === 'Matricula_controller') {
                $controller->$methodToCall($_GET['aluno_id'] ?? null, $_GET['disciplina_id'] ?? null);
            } else {
                $controller->$methodToCall($_GET['id'] ?? null);
            }
            break;
        case 'delete':  
        case 'deleteProfessor':
        case 'deleteAluno':
            $controller->$methodToCall($_GET['id'] ?? null);
            break;
        case 'handleCreatePost': 
        case 'handleUpdatePost':
        case 'updateAluno':
        case 'updateProfessor':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller->$methodToCall($_POST);
            } else {
                displayErrorPage("Método inválido.");
            }
            break;
        default:
            $controller->$methodToCall();
            break;
    }
} else {
    displayErrorPage("Ação '$actionParam' não encontrada no controlador.");
}
<?php

require_once __DIR__ . '/../models/Auth_model.php';

class Auth_controller {
    private $authModel;
    private $conexao; // Adicionado para manter consistência

    // AJUSTE: Recebendo a conexão como os outros controladores no index.php
    public function __construct($conexao = null) {
        $this->conexao = $conexao;
        $this->authModel = new AuthModel($this->conexao);
    }

    public function showLoginForm() {
        // NOVIDADE: Se o usuário já estiver logado, redireciona para o dashboard dele.
        // Isso limpa o erro de "Acesso Negado" caso ele clique em "Voltar" ou tente acessar o login logado.
        if (isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
            $this->redirectByRole($_SESSION['tipo_usuario']);
            return;
        }

        // Mantendo ambas as opções conforme solicitado
        //$clima = $this->authModel->getWeather();  // openweathermap dinâmico
        $clima = $this->authModel->getWeather("Machado,MG");
        
        require_once __DIR__ . '/../views/auth/Login.php';
    }

    // Função auxiliar para organizar o redirecionamento por nível de acesso
    private function redirectByRole($tipo) {
        if ($tipo === 'adm') {
            redirect('index.php?controller=dashboard&action=showADMDashboard');
        } elseif ($tipo === 'professor') {
            redirect('index.php?controller=dashboard&action=showProfessorDashboard');
        } else {
            redirect('index.php?controller=dashboard&action=showAlunoDashboard');
        }
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login = $_POST['login'] ?? '';
            $senhaDigitada = $_POST['senha'] ?? '';

            if (empty($login) || empty($senhaDigitada)) {
                displayErrorPage("Por favor, preencha todos os campos de login e senha.", 'index.php?controller=auth&action=showLoginForm');
            }

            // 1. ACESSO EXCLUSIVO DO ADM (HARDCODED)
            if ($login === 'admin' && $senhaDigitada === 'admin123') {
                $_SESSION['logado'] = true;
                $_SESSION['tipo_usuario'] = 'adm'; 
                $_SESSION['nome_usuario'] = 'Administrador';
                redirect('index.php?controller=dashboard&action=showADMDashboard');
            }

            // 2. ACESSO VIA BANCO (ALUNO E PROFESSOR)
            $user = $this->authModel->authenticate($login, $senhaDigitada);

            if ($user) {
                $_SESSION['logado'] = true;
                $_SESSION['tipo_usuario'] = $user['type']; // 'aluno' ou 'professor'
                $_SESSION['id_usuario'] = $user['data']['id_' . $user['type']];
                $_SESSION['nome_usuario'] = $user['data']['nome'];
                $_SESSION['email_usuario'] = $user['data']['email'];

                if ($user['type'] === 'aluno') {
                    $_SESSION['nome_turma'] = $user['data']['nomeTurma'] ?? 'N/A';
                    redirect('index.php?controller=dashboard&action=showAlunoDashboard');
                } else { 
                    redirect('index.php?controller=dashboard&action=showProfessorDashboard');
                }
            } else {
                displayErrorPage("Login ou senha inválidos. Por favor, tente novamente.", 'index.php?controller=auth&action=showLoginForm');
            }
        } else {
            redirect('index.php?controller=auth&action=showLoginForm');
        }
    }

    public function logout() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();   
        session_destroy(); 
        // Redireciona direto para o login com mensagem de sucesso
        header("Location: index.php?controller=auth&action=showLoginForm");
        exit();
    }

    // --- MÉTODOS DE CADASTRO E EDIÇÃO MANTIDOS ORIGINAIS ---

}
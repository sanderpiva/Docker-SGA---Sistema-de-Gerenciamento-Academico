<?php

class Dashboard_controller {

    public function __construct() {
        // Apenas verifica se está logado, sem restringir o tipo no construtor
        requireAuth(); 
    }

    public function showADMDashboard() {
        // Garante que APENAS o ADM veja esta página de seleção
        requireAuth('adm'); 
        require_once __DIR__ . '/../views/adm/Dashboard_login.php';
    }

    public function showProfessorDashboard() {
        requireAuth('professor');
        require_once __DIR__ . '/../views/professor/Dashboard_login.php';
    }

    public function showAlunoDashboard() {
        requireAuth('aluno');
        require_once __DIR__ . '/../views/aluno/Dashboard_login.php';
    }
}
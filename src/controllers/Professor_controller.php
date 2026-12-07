<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

require_once __DIR__ . '/../models/Professor_model.php';
require_once __DIR__ . '/../models/TabelaDadosAlgebrando_model.php'; 

class Professor_controller
{
    private $professorModel;
    private $conexao;
    private $tabeladadosAlgebrandoModel;

    public function __construct($conexao) {
        // AJUSTE DE SEGURANÇA: 
        // Como o ADM precisa listar professores e o Professor precisa ver seus resultados,
        // permitimos que ambos entrem no controlador, mas restringimos as ações abaixo.
        requireAuth(); 
        
        $this->conexao = $conexao;
        $this->professorModel = new ProfessorModel($this->conexao);
        $this->tabeladadosAlgebrandoModel = new TabelaDadosAlgebrandoModel($this->conexao);
    }

    /**
     * Exclusivo do Professor: Acessa as funções de Prova, Questões, etc.
     */
    public function showServicesPage() {
        requireAuth('professor'); // Bloqueia o ADM aqui
        require_once __DIR__ . '/../views/professor/Dashboard_servicos.php';
    }

    /**
     * Exclusivo do Professor: Observação de dados (Seu Conceito 1).
     */
    public function showResultsPage() {
        requireAuth('professor'); // Bloqueia o ADM aqui
        $registros = $this->tabeladadosAlgebrandoModel->getAllRecords(); 
        require_once __DIR__ . '/../views/professor/Dashboard_resultados.php';
    }

    public function handleSelection() {
        // Garante que apenas o professor use o seletor de serviços/resultados
        requireAuth('professor'); 

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tipo_assunto = $_POST['tipo_assunto'] ?? '';
            if ($tipo_assunto === 'servicos') {
                header("Location: index.php?controller=professor&action=showServicesPage");
            } elseif ($tipo_assunto === 'resultados') {
                header("Location: index.php?controller=professor&action=showResultsPage");
            }
            exit();
        }
    }
}
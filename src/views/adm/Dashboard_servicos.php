<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['logout']) && $_GET['logout'] == 'true') {
    header("Location: index.php?controller=auth&action=logout");
    exit();
}

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || $_SESSION['tipo_usuario'] !== 'adm') {
    header("Location: index.php?controller=auth&action=showLoginForm");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard do ADM</title>
    <meta charset="utf=8">
    <link rel="stylesheet" href="public/css/style.css">
    
</head>

<body class="servicos_forms">
    <div class="container">
        <div class="sections-wrapper">
            <section class="section">
                <h2>CADASTROS</h2>
                <div class="button-grid">
                    <button onclick="window.location.href='index.php?controller=turma&action=showCreateForm'">Cadastrar Turma</button>
                    <button onclick="window.location.href='index.php?controller=disciplina&action=showCreateForm'">Cadastrar Disciplina</button>
                    <button onclick="window.location.href='index.php?controller=matricula&action=showCreateForm'">Cadastrar Matricula</button>
                    <button onclick="window.location.href='index.php?controller=adm&action=showProfessorRegisterForm'">Cadastrar Professor</button>
                    <button onclick="window.location.href='index.php?controller=adm&action=showAlunoRegisterForm'">Cadastrar Aluno</button>
                
                </div>
            </section>

            <section class="section">
                <h2>CONSULTAS</h2>
                <div class="button-grid">
                    <button onclick="window.location.href='index.php?controller=turma&action=list'">Consultar Turma</button>
                    <button onclick="window.location.href='index.php?controller=disciplina&action=list'">Consultar Disciplina</button>
                    <button onclick="window.location.href='index.php?controller=matricula&action=list'">Consultar Matricula</button>
                    <button onclick="window.location.href='index.php?controller=adm&action=listProfessor'">Consultar Professor</button>
                    <button onclick="window.location.href='index.php?controller=adm&action=listAluno'">Consultar Aluno</button>
                    
                </div>
            </section>
        </div>
        <div class="home-link">
            <a href="index.php?controller=auth&action=logout">Logout -> HomePage</a>
        </div>
    </div><hr><hr><hr><hr><hr>

    <footer class="homes">
        
    </footer>
    <script src="public/js/script_footer.js"></script>

</body>
</html>    
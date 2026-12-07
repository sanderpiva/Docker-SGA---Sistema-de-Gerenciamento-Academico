<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['logout']) && $_GET['logout'] == 'true') {
    header("Location: index.php?controller=auth&action=logout");
    exit();
}

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || $_SESSION['tipo_usuario'] !== 'professor') {
    header("Location: index.php?controller=auth&action=showLoginForm");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard do Professor</title>
    <meta charset="utf=8">
    <link rel="stylesheet" href="public/css/style.css">
    
</head>

<body class="servicos_forms">
    <div class="container">
        <div class="sections-wrapper">
            <section class="section">
                <h2>CADASTROS</h2>
                <div class="button-grid">
                    <button onclick="window.location.href='index.php?controller=conteudo&action=showCreateForm'">Cadastrar Conteudo</button>
                    <button onclick="window.location.href='index.php?controller=prova&action=showCreateForm'">Cadastrar Prova</button>
                    <button onclick="window.location.href='index.php?controller=questoes&action=showCreateForm'">Cadastrar Questoes de prova</button>
                    <button onclick="window.location.href='index.php?controller=respostas&action=showCreateForm'">Cadastrar Respostas</button>
                </div>
            </section>

            <section class="section">
                <h2>CONSULTAS</h2>
                <div class="button-grid">
                    <button onclick="window.location.href='index.php?controller=conteudo&action=list'">Consultar Conteudo</button>
                    <button onclick="window.location.href='index.php?controller=prova&action=list'">Consultar Prova</button>
                    <button onclick="window.location.href='index.php?controller=questoes&action=list'">Consultar Questoes de prova</button>
                    <button onclick="window.location.href='index.php?controller=respostas&action=list'">Consultar Respostas</button>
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
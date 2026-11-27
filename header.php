<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . " | RoboTeen" : "RoboTeen" ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php"><span class="brand-icon">🤖</span> RoboTeen</a>
    <nav>
        <a href="index.php">Início</a>
        <a href="modulos.php">Aprender</a>
        <a href="desafios.php">Desafios</a>
        <?php if (!empty($_SESSION["usuario_id"])): ?>
            <a href="painel.php">Meu painel</a>
            <a class="nav-button" href="logout.php">Sair</a>
        <?php else: ?>
            <a href="login.php">Entrar</a>
            <a class="nav-button" href="cadastro.php">Cadastrar</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">

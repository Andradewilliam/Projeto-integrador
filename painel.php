<?php
$pageTitle = "Meu painel";
require "config/database.php";
require "includes/header.php";
if (empty($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}
$stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM progresso WHERE id_usuario = ?");
$stmt->execute([$_SESSION["usuario_id"]]);
$totalAtividades = (int)$stmt->fetch()["total"];
$stmt = $pdo->prepare("SELECT COALESCE(SUM(pontos), 0) AS total FROM pontuacoes WHERE id_usuario = ?");
$stmt->execute([$_SESSION["usuario_id"]]);
$totalPontos = (int)$stmt->fetch()["total"];
?>
<section class="welcome">
    <span class="eyebrow">ÁREA DO ESTUDANTE</span>
    <h1>Olá, <?= htmlspecialchars($_SESSION["usuario_nome"]) ?>! 👋</h1>
    <p>Continue aprendendo e colocando suas ideias em prática.</p>
</section>
<div class="stats-grid">
    <div class="stat-card"><span>Atividades realizadas</span><strong><?= $totalAtividades ?></strong></div>
    <div class="stat-card"><span>Pontos conquistados</span><strong><?= $totalPontos ?></strong></div>
</div>
<section class="section">
    <h2>Continue sua jornada</h2>
    <div class="card-grid">
        <a class="info-card link-card" href="modulos.php"><div class="card-icon">📚</div><h3>Ver módulos</h3><p>Acesse os conteúdos de robótica e programação.</p></a>
        <a class="info-card link-card" href="desafios.php"><div class="card-icon">🎯</div><h3>Resolver desafios</h3><p>Teste seus conhecimentos e conquiste pontos.</p></a>
    </div>
</section>
<?php require "includes/footer.php"; ?>

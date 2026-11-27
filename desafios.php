<?php
$pageTitle = "Desafios";
require "config/database.php";
require "includes/header.php";
if (empty($_SESSION["usuario_id"])) {
    echo '<div class="notice">Para registrar sua pontuação, <a href="login.php">entre na sua conta</a> ou <a href="cadastro.php">cadastre-se</a>.</div>';
}
$perguntas = [
    ["Qual componente do Arduino pode emitir luz?", ["Resistor", "LED", "Protoboard"], 1, "O LED é um componente que emite luz quando recebe corrente elétrica corretamente."],
    ["Qual estrutura usamos para tomar decisões no código?", ["if/else", "delay", "pinMode"], 0, "A estrutura if/else permite executar comandos dependendo de uma condição."],
    ["Qual ferramenta é usada para montar circuitos sem solda?", ["Motor", "Protoboard", "Bateria"], 1, "A protoboard permite montar e testar circuitos sem soldar os componentes."]
];
$mensagem = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_SESSION["usuario_id"])) {
    $acertos = 0;
    foreach ($perguntas as $i => $q) {
        if (isset($_POST["q".$i]) && (int)$_POST["q".$i] === $q[2]) $acertos++;
    }
    $pontos = $acertos * 10;
    $stmt = $pdo->prepare("INSERT INTO pontuacoes (id_usuario, pontos) VALUES (?, ?)");
    $stmt->execute([$_SESSION["usuario_id"], $pontos]);
    $mensagem = "Você acertou $acertos de 3 questões e conquistou $pontos pontos!";
}
?>
<section class="section">
    <span class="eyebrow">HORA DE PRATICAR</span>
    <h1>Desafios de conhecimento</h1>
    <p class="lead">Responda às perguntas e teste o que você aprendeu.</p>
    <?php if ($mensagem): ?><div class="alert success"><?= htmlspecialchars($mensagem) ?></div><?php endif; ?>
    <form class="quiz-card" method="post">
        <?php foreach ($perguntas as $i => $q): ?>
        <fieldset class="question">
            <legend><?= ($i+1) ?>. <?= htmlspecialchars($q[0]) ?></legend>
            <?php foreach ($q[1] as $j => $op): ?>
            <label class="option"><input type="radio" name="q<?= $i ?>" value="<?= $j ?>" required> <?= htmlspecialchars($op) ?></label>
            <?php endforeach; ?>
        </fieldset>
        <?php endforeach; ?>
        <?php if (!empty($_SESSION["usuario_id"])): ?>
            <button class="button primary" type="submit">Enviar respostas</button>
        <?php else: ?>
            <a class="button primary" href="login.php">Entrar para participar</a>
        <?php endif; ?>
    </form>
</section>
<?php require "includes/footer.php"; ?>

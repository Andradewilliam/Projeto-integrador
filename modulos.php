<?php
$pageTitle = "Aprender";
require "includes/header.php";
$modulos = [
    ["01", "Introdução à robótica", "Conheça os robôs, suas partes e aplicações no cotidiano.", "🤖"],
    ["02", "Conhecendo o Arduino", "Identifique a placa, protoboard, LEDs, resistores e sensores.", "🔌"],
    ["03", "Eletrônica básica", "Aprenda sobre circuitos, polaridade e ligações simples.", "💡"],
    ["04", "Lógica de programação", "Entenda sequência, variáveis, condições e repetições.", "🧠"],
    ["05", "Projetos práticos", "Monte um semáforo e experimente um sensor de distância.", "🛠️"]
];
?>
<section class="section">
    <span class="eyebrow">TRILHA DE APRENDIZAGEM</span>
    <h1>Explore os módulos</h1>
    <p class="lead">Aprenda um conceito de cada vez e avance no seu ritmo.</p>
    <div class="module-list">
        <?php foreach ($modulos as $m): ?>
        <article class="module-card">
            <div class="module-number"><?= $m[0] ?></div>
            <div class="module-icon"><?= $m[3] ?></div>
            <div class="module-content"><h2><?= htmlspecialchars($m[1]) ?></h2><p><?= htmlspecialchars($m[2]) ?></p></div>
            <span class="tag">Conteúdo inicial</span>
        </article>
        <?php endforeach; ?>
    </div>
    <div class="notice">Os módulos estão em fase inicial. As próximas etapas do projeto incluirão aulas completas, imagens, códigos e atividades práticas.</div>
</section>
<?php require "includes/footer.php"; ?>

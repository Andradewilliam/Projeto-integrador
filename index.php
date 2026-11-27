<?php
$pageTitle = "Início";
require "includes/header.php";
?>
<section class="hero">
    <div class="hero-content">
        <span class="eyebrow">ROBÓTICA • PROGRAMAÇÃO • CRIATIVIDADE</span>
        <h1>Descubra o mundo da <span>robótica</span>!</h1>
        <p>Aprenda lógica de programação, conheça o Arduino e transforme suas ideias em projetos de verdade.</p>
        <div class="hero-actions">
            <a class="button primary" href="cadastro.php">Começar agora</a>
            <a class="button secondary" href="modulos.php">Explorar conteúdos</a>
        </div>
    </div>
    <div class="robot-art" aria-label="Robô ilustrativo">🤖</div>
</section>

<section class="section">
    <div class="section-heading">
        <span class="eyebrow">POR ONDE COMEÇAR?</span>
        <h2>Aprenda fazendo</h2>
        <p>Conteúdos organizados para quem está começando.</p>
    </div>
    <div class="card-grid">
        <article class="info-card"><div class="card-icon">💡</div><h3>Conheça a robótica</h3><p>Entenda o que são robôs, sensores e componentes eletrônicos.</p></article>
        <article class="info-card"><div class="card-icon">🧠</div><h3>Desenvolva a lógica</h3><p>Resolva desafios com sequência, condições e repetições.</p></article>
        <article class="info-card"><div class="card-icon">🔌</div><h3>Pratique com Arduino</h3><p>Aprenda a montar circuitos e programar projetos simples.</p></article>
    </div>
</section>
<?php require "includes/footer.php"; ?>

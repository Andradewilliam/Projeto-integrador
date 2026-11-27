<?php
$pageTitle = "Entrar";
require "config/database.php";
require "includes/header.php";

$erro = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";
    $stmt = $pdo->prepare("SELECT id_usuario, nome, email, senha_hash, tipo_usuario FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha, $usuario["senha_hash"])) {
        session_regenerate_id(true);
        $_SESSION["usuario_id"] = $usuario["id_usuario"];
        $_SESSION["usuario_nome"] = $usuario["nome"];
        $_SESSION["usuario_tipo"] = $usuario["tipo_usuario"];
        header("Location: painel.php");
        exit;
    }
    $erro = "E-mail ou senha inválidos.";
}
?>
<section class="form-section">
    <form class="form-card" method="post">
        <span class="eyebrow">BEM-VINDO DE VOLTA</span>
        <h1>Entrar no RoboTeen</h1>
        <?php if (isset($_GET["cadastro"])): ?><div class="alert success">Cadastro realizado! Faça seu login.</div><?php endif; ?>
        <?php if ($erro): ?><div class="alert error"><?= htmlspecialchars($erro) ?></div><?php endif; ?>
        <label>E-mail<input type="email" name="email" required autocomplete="email"></label>
        <label>Senha<input type="password" name="senha" required autocomplete="current-password"></label>
        <button class="button primary full" type="submit">Entrar</button>
        <p class="form-note">Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
    </form>
</section>
<?php require "includes/footer.php"; ?>

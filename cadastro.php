<?php
$pageTitle = "Cadastro";
require "config/database.php";
require "includes/header.php";

$erro = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    if ($nome === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 8) {
        $erro = "Preencha os campos corretamente. A senha deve ter pelo menos 8 caracteres.";
    } else {
        $stmt = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $erro = "Este e-mail já está cadastrado.";
        } else {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha_hash, tipo_usuario) VALUES (?, ?, ?, 'estudante')");
            $stmt->execute([$nome, $email, $hash]);
            header("Location: login.php?cadastro=sucesso");
            exit;
        }
    }
}
?>
<section class="form-section">
    <form class="form-card" method="post">
        <span class="eyebrow">JUNTE-SE À TURMA</span>
        <h1>Criar conta</h1>
        <p>Cadastre-se para acompanhar suas atividades.</p>
        <?php if ($erro): ?><div class="alert error"><?= htmlspecialchars($erro) ?></div><?php endif; ?>
        <label>Nome completo<input type="text" name="nome" required maxlength="120" value="<?= htmlspecialchars($_POST["nome"] ?? "") ?>"></label>
        <label>E-mail<input type="email" name="email" required maxlength="150" value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"></label>
        <label>Senha<input type="password" name="senha" required minlength="8" autocomplete="new-password"></label>
        <button class="button primary full" type="submit">Criar minha conta</button>
        <p class="form-note">Já possui cadastro? <a href="login.php">Entrar</a></p>
    </form>
</section>
<?php require "includes/footer.php"; ?>

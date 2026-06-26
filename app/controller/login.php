<?php
// Verifica e-mail e senha. Se válidos, salva o usuário na sessão e redireciona.

session_start();

// Se já está logado, vai direto pro painel
if (isset($_SESSION['user'])) {
    header("Location: ?page=dashboard");
    exit;
}

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = md5($_POST['senha'] ?? '');          // md5 simples, conforme o projeto original

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ? AND senha = ?");
    $stmt->execute([$email, $senha]);

    if ($stmt->rowCount()) {
        $_SESSION['user'] = $stmt->fetch(PDO::FETCH_ASSOC);
        header("Location: ?page=dashboard");
        exit;
    } else {
        $erro = "E-mail ou senha incorretos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login – OS PRO</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="center-wrap">
    <div class="card">
        <h2>🔧 OS PRO</h2>

        <?php if ($erro): ?>
            <div class="alert alert-error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>E-mail</label>
                <input type="email" name="email" placeholder="seu@email.com" required>
            </div>
            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="senha" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">Entrar</button>
        </form>

        <p class="text-center">
            Não tem conta? <a href="?page=cadastro">Cadastrar</a>
        </p>
    </div>
</div>
</body>
</html>

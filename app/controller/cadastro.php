<?php
// ─── Cadastro de Funcionário ──────────────────────────────────────────────────
// Recebe nome, e-mail e senha. Insere na tabela usuarios.

session_start();

$erro    = "";
$sucesso = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = trim($_POST['nome']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = md5($_POST['senha']  ?? '');

    // Verifica se e-mail já existe
    $check = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount()) {
        $erro = "Este e-mail já está cadastrado.";
    } else {
        $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)")
            ->execute([$nome, $email, $senha]);
        $sucesso = "Cadastro realizado! <a href='?page=login'>Fazer login</a>.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro – OS PRO</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="center-wrap">
    <div class="card">
        <h2>Cadastro de Funcionário</h2>

        <?php if ($erro): ?>
            <div class="alert alert-error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <?php if ($sucesso): ?>
            <div class="alert alert-success"><?= $sucesso ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nome completo</label>
                <input type="text" name="nome" placeholder="João Silva" required>
            </div>
            <div class="form-group">
                <label>E-mail</label>
                <input type="email" name="email" placeholder="seu@email.com" required>
            </div>
            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="senha" placeholder="••••••••" required minlength="6">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">Cadastrar</button>
        </form>

        <p class="text-center">
            Já tem conta? <a href="?page=login">Fazer login</a>
        </p>
    </div>
</div>
</body>
</html>

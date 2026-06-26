<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ?page=login");
    exit;
}

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome_cliente = trim($_POST['nome_cliente'] ?? '');
    $titulo       = trim($_POST['titulo']       ?? '');
    $descricao    = trim($_POST['descricao']    ?? '');

    if ($nome_cliente === '' || $titulo === '') {
        $erro = "Nome do cliente e título são obrigatórios.";
    } else {
        // 1. Verifica se o cliente já existe, senão cria
        $stmt = $pdo->prepare("SELECT id FROM clientes WHERE nome = ?");
        $stmt->execute([$nome_cliente]);
        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($cliente) {
            $cliente_id = $cliente['id'];
        } else {
            $pdo->prepare("INSERT INTO clientes (nome) VALUES (?)")->execute([$nome_cliente]);
            $cliente_id = $pdo->lastInsertId();
        }

        // 2. Gera número único da OS
        $numero = 'OS-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        // 3. Insere a OS usando cliente_id (FK), não nome_cliente
        $pdo->prepare(
            "INSERT INTO ordens_servico (numero, cliente_id, tecnico_id, titulo, descricao)
             VALUES (?, ?, ?, ?, ?)"
        )->execute([$numero, $cliente_id, $_SESSION['user']['id'], $titulo, $descricao]);

        header("Location: ?page=dashboard");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Nova Ordem – OS PRO</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <h1>🔧 OS PRO</h1>
    <div>
        <a href="?page=dashboard">← Voltar ao painel</a>
        <a href="?page=logout">Sair</a>
    </div>
</nav>

<div class="container">
    <div class="card" style="max-width:520px; margin:40px auto;">
        <h2>Nova Ordem de Serviço</h2>

        <?php if ($erro): ?>
            <div class="alert alert-error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nome do cliente *</label>
                <input type="text" name="nome_cliente" placeholder="Ex: Maria Oliveira" required>
            </div>
            <div class="form-group">
                <label>Título do serviço *</label>
                <input type="text" name="titulo" placeholder="Ex: Troca de tela" required>
            </div>
            <div class="form-group">
                <label>Descrição</label>
                <textarea name="descricao" placeholder="Descreva o problema ou serviço…"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Salvar Ordem</button>
            <a href="?page=dashboard" class="btn btn-link" style="margin-left:12px">Cancelar</a>
        </form>
    </div>
</div>

</body>
</html>
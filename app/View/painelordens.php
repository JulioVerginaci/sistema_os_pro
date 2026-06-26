<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ?page=login");
    exit;
}

// Busca pendentes (status = 'aberta') com nome do cliente via JOIN
$pendentes = $pdo->query(
    "SELECT os.*, c.nome AS nome_cliente
     FROM ordens_servico os
     JOIN clientes c ON c.id = os.cliente_id
     WHERE os.status = 'aberta'
     ORDER BY os.aberta_em DESC"
)->fetchAll(PDO::FETCH_ASSOC);

// Busca concluídas com nome do cliente via JOIN
$concluidas = $pdo->query(
    "SELECT os.*, c.nome AS nome_cliente
     FROM ordens_servico os
     JOIN clientes c ON c.id = os.cliente_id
     WHERE os.status = 'concluida'
     ORDER BY os.atualizada_em DESC"
)->fetchAll(PDO::FETCH_ASSOC);

$nome_usuario = htmlspecialchars($_SESSION['user']['nome']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel – OS PRO</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <h1>🔧 OS PRO</h1>
    <div>
        <span>Olá, <?= $nome_usuario ?></span>
        <a href="?page=logout">Sair</a>
    </div>
</nav>

<div class="container">

    <div class="panel-header">
        <h2>Painel de Ordens</h2>
        <a href="?page=nova" class="btn btn-primary">+ Nova Ordem</a>
    </div>

    <!-- PENDENTES -->
    <div class="card">
        <h2>⏳ Serviços Pendentes
            <span style="font-size:.85rem; color:#856404; background:#fff3cd; padding:2px 10px; border-radius:20px; margin-left:8px;">
                <?= count($pendentes) ?>
            </span>
        </h2>

        <?php if (empty($pendentes)): ?>
            <p class="empty-msg">Nenhum serviço pendente. 🎉</p>
        <?php else: ?>
            <?php foreach ($pendentes as $o): ?>
            <div class="ordem-item">
                <div class="info">
                    <strong><?= htmlspecialchars($o['nome_cliente']) ?></strong>
                    <small>
                        OS #<?= htmlspecialchars($o['numero']) ?>
                        · <?= htmlspecialchars($o['titulo']) ?>
                        · Aberta em <?= date('d/m/Y H:i', strtotime($o['aberta_em'])) ?>
                    </small>
                    <?php if ($o['descricao']): ?>
                        <p class="desc"><?= htmlspecialchars($o['descricao']) ?></p>
                    <?php endif; ?>
                </div>
                <div style="text-align:right">
                    <span class="badge badge-pendente">Pendente</span><br><br>
                    <a href="?page=concluir&id=<?= $o['id'] ?>"
                       class="btn btn-success btn-sm"
                       onclick="return confirm('Marcar esta OS como concluída?')">
                        ✔ Concluir
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- HISTÓRICO -->
    <div class="card">
        <h2>✅ Histórico de Concluídas
            <span style="font-size:.85rem; color:#0a5c36; background:#d1e7dd; padding:2px 10px; border-radius:20px; margin-left:8px;">
                <?= count($concluidas) ?>
            </span>
        </h2>

        <?php if (empty($concluidas)): ?>
            <p class="empty-msg">Nenhuma ordem concluída ainda.</p>
        <?php else: ?>
            <?php foreach ($concluidas as $o): ?>
            <div class="ordem-item">
                <div class="info">
                    <strong><?= htmlspecialchars($o['nome_cliente']) ?></strong>
                    <small>
                        OS #<?= htmlspecialchars($o['numero']) ?>
                        · <?= htmlspecialchars($o['titulo']) ?>
                        · Concluída em <?= date('d/m/Y H:i', strtotime($o['atualizada_em'])) ?>
                    </small>
                    <?php if ($o['descricao']): ?>
                        <p class="desc"><?= htmlspecialchars($o['descricao']) ?></p>
                    <?php endif; ?>
                </div>
                <span class="badge badge-concluida">Concluída</span>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>
</body>
</html>
<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ?page=login");
    exit;
}

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $pdo->prepare(
        "UPDATE ordens_servico
         SET status = 'concluida',
             concluida_em  = NOW(),
             atualizada_em = NOW()
         WHERE id = ?"
    )->execute([$id]);
}

header("Location: ?page=dashboard");
exit;
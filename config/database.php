<?php
// ─── Configuração do Banco de Dados ───────────────────────────────────────────
// Altere as variáveis abaixo com os dados do seu PostgreSQL local.

$host = "localhost";
$db   = "ordem_servico";
$user = "postgres";
$pass = "root";        

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}

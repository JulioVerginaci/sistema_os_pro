<?php
// ─── Front Controller ─────────────────────────────────────────────────────────
// Único ponto de entrada do sistema. Todas as URLs passam por aqui.
// Ex: index.php?page=login  |  index.php?page=dashboard  |  etc.

require "../config/database.php";

$page = $_GET['page'] ?? 'login';

switch ($page) {
    case 'login':
        require "../app/controller/login.php";
        break;

    case 'cadastro':
        require "../app/controller/cadastro.php";
        break;

    case 'dashboard':
        require "../app/View/painelordens.php";
        break;

    case 'nova':
        require "../app/View/nova_ordem.php";
        break;

    case 'concluir':
        require "../app/controller/atualizar_status.php";
        break;

    case 'logout':
        require "../app/controller/logout.php";
        break;

    default:
        echo "Página não encontrada.";
}

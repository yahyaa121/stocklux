<?php
$page   = $_GET['page']   ?? 'login';
$action = $_GET['action'] ?? 'index';

// Protection : pages accessibles sans connexion
$publicPages = ['login', 'logout'];

if (!isset($_SESSION['user']) && !in_array($page, $publicPages)) {
    header('Location: index.php?page=login');
    exit;
}

switch ($page) {
    case 'login':
    case 'logout':
        require_once __DIR__ . '/app/Controllers/AuthController.php';
        break;

    case 'produits':
        require_once __DIR__ . '/app/Controllers/ProduitController.php';
        break;

    case 'commandes':
        require_once __DIR__ . '/app/Controllers/CommandeController.php';
        break;

    case 'dashboard':
        require_once __DIR__ . '/app/Controllers/DashboardController.php';
        break;

    case 'users':
        require_once __DIR__ . '/app/Controllers/UserController.php';
        break;

    default:
        http_response_code(404);
        echo "Page introuvable.";
        break;
}
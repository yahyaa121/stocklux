<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/User.php';

$role = $_SESSION['user']['role'] ?? '';

// Réservé à l'admin uniquement
if ($role !== 'Admin') {
    header('Location: index.php?page=dashboard');
    exit;
}

$db   = (new Database())->getConnection();
$user = new User($db);

switch ($action) {

    case 'index':
        $users = $user->getAll();
        require __DIR__ . '/../Views/users/index.php';
        break;

    case 'create':
        $erreur = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($user->emailExiste($_POST['email'])) {
                $erreur = "Cet email est déjà utilisé.";
            } else {
                $user->create($_POST);
                header('Location: index.php?page=users&action=index&success=1');
                exit;
            }
        }
        require __DIR__ . '/../Views/users/form.php';
        break;

    case 'edit':
        $current = $user->getById((int)$_GET['id']);
        if (!$current) { header('Location: index.php?page=users'); exit; }
        $erreur = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($user->emailExiste($_POST['email'], (int)$_GET['id'])) {
                $erreur = "Cet email est déjà utilisé.";
            } else {
                $user->update((int)$_GET['id'], $_POST);
                if (!empty($_POST['password'])) {
                    $user->updatePassword((int)$_GET['id'], $_POST['password']);
                }
                header('Location: index.php?page=users&action=index&success=2');
                exit;
            }
        }
        require __DIR__ . '/../Views/users/form.php';
        break;

    case 'delete':
        // Empêcher de supprimer son propre compte
        if ((int)$_GET['id'] === (int)$_SESSION['user']['idUser']) {
            header('Location: index.php?page=users&action=index&erreur=self');
            exit;
        }
        $user->delete((int)$_GET['id']);
        header('Location: index.php?page=users&action=index&success=3');
        exit;

    default:
        header('Location: index.php?page=users&action=index');
        exit;
}
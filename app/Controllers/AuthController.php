<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/User.php';

$db   = (new Database())->getConnection();
$user = new User($db);

switch ($page) {

    case 'login':
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email']    ?? '');
            $password = trim($_POST['password'] ?? '');

            if (empty($email) || empty($password)) {
                $erreur = "Veuillez remplir tous les champs.";
            } else {
                $found = $user->findByEmail($email);

                if ($found && password_verify($password, $found['password'])) {
                    $_SESSION['user'] = [
                        'idUser' => $found['idUser'],
                        'nom'    => $found['nom'],
                        'prenom' => $found['prenom'],
                        'email'  => $found['email'],
                        'role'   => $found['role'],
                    ];

                    // Redirection selon le rôle
                    match($found['role']) {
                        'Admin'      => header('Location: index.php?page=dashboard'),
                        'Vendeur'    => header('Location: index.php?page=commandes&action=caisse'),
                        'Fournisseur'=> header('Location: index.php?page=produits&action=index'),
                        default      => header('Location: index.php?page=login'),
                    };
                    exit;
                }

                $erreur = "Email ou mot de passe incorrect.";
            }
        }

        require __DIR__ . '/../Views/auth/login.php';
        break;

    case 'logout':
        session_destroy();
        header('Location: index.php?page=login');
        exit;
}
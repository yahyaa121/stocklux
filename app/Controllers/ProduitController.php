<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/Produit.php';
require_once __DIR__ . '/../Models/Categorie.php';

$db        = (new Database())->getConnection();
$produit   = new Produit($db);
$categorie = new Categorie($db);

$role = $_SESSION['user']['role'] ?? '';

switch ($action) {

    case 'index':
        $keyword     = $_GET['keyword']     ?? '';
        $idCategorie = $_GET['idCategorie'] ?? null;
        $produits    = $produit->search($keyword, $idCategorie);
        $categories  = $categorie->getAll();
        $alertes     = $produit->getAlertes();
        require __DIR__ . '/../Views/produits/index.php';
        break;

    case 'create':
        if ($role !== 'Admin') { header('Location: index.php?page=produits'); exit; }
        $categories = $categorie->getAll();
        $erreur = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ok = $produit->create($_POST);
            if ($ok) {
                header('Location: index.php?page=produits&action=index&success=1');
                exit;
            }
            $erreur = "Erreur lors de l'ajout.";
        }
        require __DIR__ . '/../Views/produits/form.php';
        break;

    case 'edit':
        if ($role !== 'Admin') { header('Location: index.php?page=produits'); exit; }
        $categories = $categorie->getAll();
        $current    = $produit->getById((int)$_GET['id']);
        $erreur     = '';
        if (!$current) { header('Location: index.php?page=produits'); exit; }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ok = $produit->update((int)$_GET['id'], $_POST);
            if ($ok) {
                header('Location: index.php?page=produits&action=index&success=2');
                exit;
            }
            $erreur = "Erreur lors de la modification.";
        }
        require __DIR__ . '/../Views/produits/form.php';
        break;

    case 'delete':
        if ($role !== 'Admin') { header('Location: index.php?page=produits'); exit; }

        $resultat = $produit->delete((int)$_GET['id']);

        if ($resultat === 'has_ventes') {
            // Suppression refusée : le produit a des ventes validées
            header('Location: index.php?page=produits&action=index&erreur=has_ventes');
        } else {
            header('Location: index.php?page=produits&action=index&success=3');
        }
        exit;

    default:
        header('Location: index.php?page=produits&action=index');
        exit;
}
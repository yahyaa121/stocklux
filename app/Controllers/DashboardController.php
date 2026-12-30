<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/Dashboard.php';

$role = $_SESSION['user']['role'] ?? '';

if ($role !== 'Admin') {
    header('Location: index.php?page=produits&action=index');
    exit;
}

$db        = (new Database())->getConnection();
$dashboard = new Dashboard($db);

$ca            = $dashboard->getChiffreAffaires();
$nbVentes      = $dashboard->getNbVentes();
$nbProduits    = $dashboard->getNbProduits();
$alertes       = $dashboard->getProduitsSousAlerte();
$caParMois     = $dashboard->getCAParMois();
$topProduits   = $dashboard->getTopProduits();
$ventesRecentes = $dashboard->getVentesRecentes();

require __DIR__ . '/../Views/dashboard/index.php';
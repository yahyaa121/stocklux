<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/Commande.php';
require_once __DIR__ . '/../Models/Produit.php';

$db       = (new Database())->getConnection();
$commande = new Commande($db);
$produit  = new Produit($db);

$role   = $_SESSION['user']['role']   ?? '';
$idUser = $_SESSION['user']['idUser'] ?? 0;

// Bloquer l'admin sur la caisse
if ($role === 'Admin' && $action === 'caisse') {
    header('Location: index.php?page=dashboard');
    exit;
}

switch ($action) {

    // Liste des commandes
    case 'index':
        $commandes = ($role === 'Admin')
            ? $commande->getAll()
            : $commande->getByVendeur($idUser);
        require __DIR__ . '/../Views/commandes/index.php';
        break;

    // Interface caisse / panier
    case 'caisse':
        $produits = $produit->getAll();
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }
        require __DIR__ . '/../Views/commandes/caisse.php';
        break;

    // Ajouter un produit au panier
    case 'ajouterPanier':
        $idProduit = (int)$_POST['idProduit'];
        $qte       = max(1, (int)$_POST['quantite']);
        $p         = $produit->getById($idProduit);

        if ($p) {
            // Quantité déjà dans le panier pour ce produit
            $dejaDansPanier = $_SESSION['panier'][$idProduit]['quantite'] ?? 0;

            // On vérifie que stock réel >= ce qu'on a déjà + ce qu'on veut ajouter
            if ($p['quantiteStock'] >= $dejaDansPanier + $qte) {
                if (isset($_SESSION['panier'][$idProduit])) {
                    $_SESSION['panier'][$idProduit]['quantite'] += $qte;
                } else {
                    $_SESSION['panier'][$idProduit] = [
                        'idProduit'  => $idProduit,
                        'nomProduit' => $p['nomProduit'],
                        'prixVente'  => $p['prixVente'],
                        'quantite'   => $qte,
                    ];
                }
            } else {
                // Stock insuffisant : on redirige avec un message d'erreur explicite
                header('Location: index.php?page=commandes&action=caisse&erreur=' . urlencode('Stock insuffisant pour ' . $p['nomProduit']));
                exit;
            }
        }

        header('Location: index.php?page=commandes&action=caisse');
        exit;

    // Retirer un produit du panier
    case 'retirerPanier':
        $idProduit = (int)$_GET['id'];
        unset($_SESSION['panier'][$idProduit]);
        header('Location: index.php?page=commandes&action=caisse');
        exit;

    // Vider le panier
    case 'viderPanier':
        $_SESSION['panier'] = [];
        header('Location: index.php?page=commandes&action=caisse');
        exit;

    // Valider la commande
    case 'valider':
        if (empty($_SESSION['panier'])) {
            header('Location: index.php?page=commandes&action=caisse&erreur=panier_vide');
            exit;
        }

        try {
            $db->beginTransaction();

            $idCommande = $commande->creer($idUser);

            foreach ($_SESSION['panier'] as $item) {
                $commande->ajouterDetail(
                    $idCommande,
                    $item['idProduit'],
                    $item['quantite'],
                    $item['prixVente']
                );
            }

            $commande->valider($idCommande);
            $db->commit();

            $_SESSION['panier'] = [];
            header('Location: index.php?page=commandes&action=index&success=1');
            exit;

        } catch (PDOException $e) {
            $db->rollBack();
            $erreurMsg = $e->getMessage();
            header('Location: index.php?page=commandes&action=caisse&erreur=' . urlencode($erreurMsg));
            exit;
        }

    // Annuler une commande (admin seulement)
    case 'annuler':
        if ($role !== 'Admin') { header('Location: index.php?page=commandes'); exit; }
        $commande->annuler((int)$_GET['id']);
        header('Location: index.php?page=commandes&action=index&success=2');
        exit;

    // Détail d'une commande
    case 'detail':
        $id      = (int)($_GET['id'] ?? 0);
        $cmd     = $commande->getById($id);
        $details = $commande->getDetails($id);

        if (!$cmd) {
            header('Location: index.php?page=commandes&action=index');
            exit;
        }

        require __DIR__ . '/../Views/commandes/detail.php';
        break;

    default:
        header('Location: index.php?page=commandes&action=index');
        exit;
}
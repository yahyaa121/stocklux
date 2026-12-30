<?php

class Dashboard {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    // Chiffre d'affaires total (commandes validées)
    public function getChiffreAffaires(): float {
        $stmt = $this->pdo->query("
            SELECT COALESCE(SUM(dc.quantite * dc.prixUnitaireHT), 0) AS ca
            FROM detailscommande dc
            JOIN commande c ON dc.idCommande = c.idCommande
            WHERE c.statut = 'Validée'
        ");
        return (float)$stmt->fetch()['ca'];
    }

    // Nombre total de ventes validées
    public function getNbVentes(): int {
        $stmt = $this->pdo->query("
            SELECT COUNT(*) AS nb FROM commande WHERE statut = 'Validée'
        ");
        return (int)$stmt->fetch()['nb'];
    }

    // Nombre total de produits
    public function getNbProduits(): int {
        $stmt = $this->pdo->query("SELECT COUNT(*) AS nb FROM produit");
        return (int)$stmt->fetch()['nb'];
    }

    // Produits en alerte de stock
    public function getProduitsSousAlerte(): array {
        $stmt = $this->pdo->query("
            SELECT p.*, c.nomCategorie
            FROM produit p
            LEFT JOIN categorie c ON p.idCategorie = c.idCategorie
            WHERE p.quantiteStock <= p.seuilAlerte
            ORDER BY p.quantiteStock ASC
        ");
        return $stmt->fetchAll();
    }

    // CA par mois (12 derniers mois)
    public function getCAParMois(): array {
        $stmt = $this->pdo->query("
            SELECT 
                DATE_FORMAT(c.dateCommande, '%Y-%m') AS mois,
                SUM(dc.quantite * dc.prixUnitaireHT)  AS ca
            FROM commande c
            JOIN detailscommande dc ON c.idCommande = dc.idCommande
            WHERE c.statut = 'Validée'
              AND c.dateCommande >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY mois
            ORDER BY mois ASC
        ");
        return $stmt->fetchAll();
    }

    // Top 5 produits les plus vendus
    public function getTopProduits(): array {
        $stmt = $this->pdo->query("
            SELECT p.nomProduit,
                   SUM(dc.quantite) AS totalVendu,
                   SUM(dc.quantite * dc.prixUnitaireHT) AS totalCA
            FROM detailscommande dc
            JOIN produit p   ON dc.idProduit  = p.idProduit
            JOIN commande c  ON dc.idCommande = c.idCommande
            WHERE c.statut = 'Validée'
            GROUP BY dc.idProduit
            ORDER BY totalVendu DESC
            LIMIT 5
        ");
        return $stmt->fetchAll();
    }

    // Ventes des 7 derniers jours
    public function getVentesRecentes(): array {
        $stmt = $this->pdo->query("
            SELECT 
                DATE(c.dateCommande) AS jour,
                COUNT(*)             AS nbVentes,
                SUM(dc.quantite * dc.prixUnitaireHT) AS ca
            FROM commande c
            JOIN detailscommande dc ON c.idCommande = dc.idCommande
            WHERE c.statut = 'Validée'
              AND c.dateCommande >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            GROUP BY jour
            ORDER BY jour ASC
        ");
        return $stmt->fetchAll();
    }
}
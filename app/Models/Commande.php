<?php

class Commande {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function creer(int $idUser): int {
        $stmt = $this->pdo->prepare("
            INSERT INTO commande (idUser) VALUES (?)
        ");
        $stmt->execute([$idUser]);
        return (int)$this->pdo->lastInsertId();
    }

    public function ajouterDetail(int $idCommande, int $idProduit, int $quantite, float $prixUnitaire): void {
        $stmt = $this->pdo->prepare("
            INSERT INTO detailscommande (idCommande, idProduit, quantite, prixUnitaireHT)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$idCommande, $idProduit, $quantite, $prixUnitaire]);
        // Le trigger SQL décrémente le stock automatiquement
    }

    public function valider(int $idCommande): void {
        $stmt = $this->pdo->prepare("
            UPDATE commande SET statut = 'Validée' WHERE idCommande = ?
        ");
        $stmt->execute([$idCommande]);
    }

    public function annuler(int $idCommande): void {
        $stmt = $this->pdo->prepare("
            UPDATE commande SET statut = 'Annulée' WHERE idCommande = ?
        ");
        $stmt->execute([$idCommande]);
        // Le trigger SQL restaure le stock automatiquement
    }

    public function getAll(): array {
        $stmt = $this->pdo->query("
            SELECT c.*, 
                   u.nom, u.prenom,
                   COUNT(dc.idDetails) AS nbArticles,
                   SUM(dc.quantite * dc.prixUnitaireHT) AS total
            FROM commande c
            LEFT JOIN user u ON c.idUser = u.idUser
            LEFT JOIN detailscommande dc ON c.idCommande = dc.idCommande
            GROUP BY c.idCommande
            ORDER BY c.dateCommande DESC
        ");
        return $stmt->fetchAll();
    }

    public function getByVendeur(int $idUser): array {
        $stmt = $this->pdo->prepare("
            SELECT c.*,
                   COUNT(dc.idDetails) AS nbArticles,
                   SUM(dc.quantite * dc.prixUnitaireHT) AS total
            FROM commande c
            LEFT JOIN detailscommande dc ON c.idCommande = dc.idCommande
            WHERE c.idUser = ?
            GROUP BY c.idCommande
            ORDER BY c.dateCommande DESC
        ");
        $stmt->execute([$idUser]);
        return $stmt->fetchAll();
    }

    public function getDetails(int $idCommande): array {
        $stmt = $this->pdo->prepare("
            SELECT dc.*, p.nomProduit
            FROM detailscommande dc
            JOIN produit p ON dc.idProduit = p.idProduit
            WHERE dc.idCommande = ?
        ");
        $stmt->execute([$idCommande]);
        return $stmt->fetchAll();
    }

    public function getById(int $idCommande): array|false {
        $stmt = $this->pdo->prepare("
            SELECT c.*, u.nom, u.prenom
            FROM commande c
            JOIN user u ON c.idUser = u.idUser
            WHERE c.idCommande = ?
        ");
        $stmt->execute([$idCommande]);
        return $stmt->fetch();
    }
}
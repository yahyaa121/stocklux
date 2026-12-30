<?php

class Produit {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAll(): array {
        $stmt = $this->pdo->query("
            SELECT p.*, c.nomCategorie
            FROM produit p
            LEFT JOIN categorie c ON p.idCategorie = c.idCategorie
            ORDER BY p.dateAjout DESC
        ");
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->pdo->prepare("
            SELECT p.*, c.nomCategorie
            FROM produit p
            LEFT JOIN categorie c ON p.idCategorie = c.idCategorie
            WHERE p.idProduit = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function search(string $keyword, ?string $idCategorie): array {
        $sql = "
            SELECT p.*, c.nomCategorie
            FROM produit p
            LEFT JOIN categorie c ON p.idCategorie = c.idCategorie
            WHERE 1=1
        ";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND p.nomProduit LIKE ?";
            $params[] = "%$keyword%";
        }
        if (!empty($idCategorie)) {
            $sql .= " AND p.idCategorie = ?";
            $params[] = $idCategorie;
        }

        $sql .= " ORDER BY p.dateAjout DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getAlertes(): array {
        $stmt = $this->pdo->query("
            SELECT * FROM produit WHERE quantiteStock <= seuilAlerte
        ");
        return $stmt->fetchAll();
    }

    public function create(array $data): bool {
        $stmt = $this->pdo->prepare("
            INSERT INTO produit (nomProduit, description, prixAchat, prixVente, quantiteStock, seuilAlerte, idCategorie)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['nomProduit'],
            $data['description']   ?? null,
            $data['prixAchat'],
            $data['prixVente'],
            $data['quantiteStock'] ?? 0,
            $data['seuilAlerte']   ?? 5,
            $data['idCategorie'],
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->pdo->prepare("
            UPDATE produit
            SET nomProduit=?, description=?, prixAchat=?, prixVente=?, quantiteStock=?, seuilAlerte=?, idCategorie=?
            WHERE idProduit=?
        ");
        return $stmt->execute([
            $data['nomProduit'],
            $data['description']   ?? null,
            $data['prixAchat'],
            $data['prixVente'],
            $data['quantiteStock'] ?? 0,
            $data['seuilAlerte']   ?? 5,
            $data['idCategorie'],
            $id,
        ]);
    }

    /**
     * Vérifie si le produit est lié à des commandes validées.
     * On ne supprime pas un produit qui a un historique de ventes.
     */
    public function aDesVentes(int $id): bool {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM detailscommande dc
            JOIN commande c ON dc.idCommande = c.idCommande
            WHERE dc.idProduit = ?
              AND c.statut = 'Validée'
        ");
        $stmt->execute([$id]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Suppression sécurisée :
     * - Bloquée si le produit a des ventes validées (préserve l'historique et le CA)
     * - Autorisée uniquement si le produit n'a jamais été vendu
     *
     * Retourne :
     *   'ok'          => suppression réussie
     *   'has_ventes'  => refusé, produit lié à des ventes validées
     */
    public function delete(int $id): string {
        if ($this->aDesVentes($id)) {
            return 'has_ventes';
        }

        // Aucune vente validée : on peut supprimer proprement
        // (les detailscommande orphelins d'éventuelles commandes annulées
        //  sont retirés via ON DELETE CASCADE sur la FK fk_details_commande,
        //  mais ici on cible ceux liés au produit directement)
        $stmt = $this->pdo->prepare("DELETE FROM detailscommande WHERE idProduit = ?");
        $stmt->execute([$id]);

        $stmt = $this->pdo->prepare("DELETE FROM produit WHERE idProduit = ?");
        $stmt->execute([$id]);

        return 'ok';
    }
}
<?php

class Categorie {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAll(): array {
        return $this->pdo->query("SELECT * FROM categorie ORDER BY nomCategorie")->fetchAll();
    }
}
<?php

class Etudiant {

    public $nom;
    public $prenom;
    public $email;
    public $telephone;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // CREATE
    public function ajouter($nom, $prenom, $email, $telephone) {
        $sql = "INSERT INTO etudiants (nom, prenom, email, telephone)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nom, $prenom, $email, $telephone]);
    }

    // READ
    public function afficher() {
        $sql = "SELECT * FROM etudiants";
        return $this->pdo->query($sql);
    }

    // UPDATE
    public function modifier($id, $nom, $prenom, $email, $telephone) {
        $sql = "UPDATE etudiants
                SET nom=?, prenom=?, email=?, telephone=?
                WHERE id=?";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nom, $prenom, $email, $telephone, $id]);
    }

    // DELETE
    public function supprimer($id) {
        $sql = "DELETE FROM etudiants WHERE id=?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
}
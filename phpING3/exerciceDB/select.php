<?php

require_once("config.php");

$sql = "SELECT * FROM etudiants";

$stmt = $pdo->query($sql);

$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>Liste des étudiants</h2>";

foreach ($etudiants as $etudiant) {
    echo "ID : " . $etudiant['id'] . "<br>";
    echo "Nom : " . $etudiant['nom'] . "<br>";
    echo "Prénom : " . $etudiant['prenom'] . "<br>";
    echo "Email : " . $etudiant['email'] . "<br>";
    echo "Téléphone : " . $etudiant['telephone'] . "<br>";
    echo "--------------------------<br>";
}


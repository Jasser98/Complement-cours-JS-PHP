<?php

require_once("config.php");

$sql = "INSERT INTO etudiants (nom, prenom, email, telephone)
VALUES (?, ?, ?, ?)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    "Jammeli",
    "Jasser",
    "jasser@gmail.com",
    12345678
]);

echo "Étudiant ajouté avec succès";


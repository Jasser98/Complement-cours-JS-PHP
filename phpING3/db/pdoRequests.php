<?php

include_once("config.php");

echo "<h2>Gestion des étudiants</h2>";

include_once("config.php");

// 1. INSERT (Ajouter)

$sql = "INSERT INTO etudiants (nom, prenom, email)
VALUES (?, ?, ?)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    "Jasser",
    "Jammeli",
    "jasser@gmail.com"
]);

echo "Étudiant ajouté avec succès <br><br>";



/*
// 2. SELECT (Lecture)


echo "<h3>Liste des étudiants :</h3>";

$sql = "SELECT * FROM etudiants";
$result = $pdo->query($sql);

while ($row = $result->fetch()) {
    echo "ID : " . $row['id'] . "<br>";
    echo "Nom : " . $row['nom'] . "<br>";
    echo "Prénom : " . $row['prenom'] . "<br>";
    echo "Email : " . $row['email'] . "<br>";
    echo "----------------------<br>";
}
*/





/*
// 3. UPDATE (Modification)


$sql = "UPDATE etudiants
SET email = ?
WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    "jasser.jammeli@gmail.com",
    1
]);

echo "<br>Email modifié avec succès <br>";
*/




// 4. DELETE (Suppression)

$sql = "DELETE FROM etudiants
WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([2]);

echo "Étudiant supprimé avec succès <br>";

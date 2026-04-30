<?php

require_once("config.php");

$sql = "UPDATE etudiants 
SET email = ? 
WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    "nouveauemail@gmail.com",
    1
]);

echo "Email modifié avec succès";


<?php
require "../exerciceDB/config.php";
require "Etudiant.php";

$etudiant = new Etudiant($pdo);

// Ajouter étudiant
$etudiant->ajouter(
    
    "Jammeli",
    "Jasser",
    "jasserjasser@gmail.com",
    "12345678"
);

// Afficher étudiants
$liste = $etudiant->afficher();

echo "<h2>Liste des étudiants</h2>";

foreach ($liste as $row) {
    echo $row["id"] . " - ";
    echo $row["nom"] . " ";
    echo $row["prenom"] . " - ";
    echo $row["email"] . " - ";
    echo $row["telephone"] . "<br>";
}


// $etudiant->supprimer(2); 

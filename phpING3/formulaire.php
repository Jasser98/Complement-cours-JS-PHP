<?php

// ============================
//    LES FORMULAIRES EN PHP
// ============================


/*
// GET vs POST
// GET  : données visibles dans l'URL, pour recherche/filtres
// POST : données cachées, pour connexion/inscription
// $_GET  : récupère les données envoyées en GET
// $_POST : récupère les données envoyées en POST
*/

/*
// Récupération des données du formulaire
if (isset($_GET['nom'])) {
    echo "Bonjour " . $_GET['nom'];
}
*/

/*
// Récupération des données du formulaire valeur unique
if (isset($_POST['nom']) && isset($_POST['sexe'])) {
    echo "Nom : " . $_POST['nom'] . "<br>";
    echo "Sexe : " . $_POST['sexe'];
}
*/


/*
// Récupération des données du formulaire valeur multiple
if (isset($_POST['lang'])) {
    foreach ($_POST['lang'] as $lang) {
        echo $lang . "<br>";
    }
}
*/





/*
// transfert de fichiers vers le serveur

if (isset($_FILES['fichier'])) {      //$_FILES → récupérer fichier

    $nom = $_FILES['fichier']['name'];
    $tmp = $_FILES['fichier']['tmp_name'];

    move_uploaded_file($tmp, "uploads/" . $nom);    //move_uploaded_file()

    echo "Fichier uploadé avec succès";
}
*/


/*
// transfert de plusieurs fichiers vers le serveur
if (isset($_FILES['fich'])) {

    foreach ($_FILES['fich']['name'] as $key => $nom) {

        $tmp = $_FILES['fich']['tmp_name'][$key];

        move_uploaded_file($tmp, "uploads/" . $nom);

        echo "Fichier uploadé : " . $nom . "<br>";
    }
}
*/







//Exercice  

if (isset($_POST['nom']) && isset($_POST['email']) && isset($_FILES['photo'])) {

    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $photo = $_FILES['photo'];

    // Vérifier champs vides
    if (empty($nom) || empty($email) || empty($photo['name'])) {
        echo "Tous les champs sont obligatoires";
    }

    // Vérifier type image
    elseif ($photo['type'] != "image/jpeg" && $photo['type'] != "image/png") {
        echo "Seules les images JPG et PNG sont autorisées";
    }

    else {
        $nomImage = time() . "_" . $photo['name'];

        // Déplacer fichier
        $destination = "uploads/" . $nomImage;

        if (move_uploaded_file($photo['tmp_name'], $destination)) {

            echo "Bienvenue " . $nom . "<br><br>";

            echo "<img src='$destination' width='200'>";
        } else {
            echo "Erreur lors de l'upload";
        }
    }

} else {
    echo "Formulaire non envoyé";
}

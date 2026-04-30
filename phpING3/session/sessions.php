<?php
/*
Une session = mémoire temporaire côté serveur

Elle permet de garder des informations entre plusieurs pages

1. Problème sans session
----> HTTP est stateless (ne garde aucune mémoire des requêtes précédentes)
Page1 → serveur (aucune mémoire)
Page2 → serveur (il oublie tout)
==> Impossible de garder des infos entre les pages

2. Solution : les sessions
Page1 → stock info (session)
Page2 → récupère info
==> On peut garder des infos entre les pages


3. Comment ça marche ?
PHP crée :
un ID unique (session_id)
stocke les données sur le serveur
Le navigateur garde cet ID (cookie)


4.Utilisation de base

Étape 1 : démarrer session : session_start();
Étape 2 : stocker des données : $_SESSION["clé"] = valeur;
Étape 3 : récupérer des données : $_SESSION["clé"]




Exepmle simple dans page1.php et page2.php




*/

//unset() → supprimer une variable
// session_start();

// $_SESSION["user"] = "Ali";
// $_SESSION[" "] = "admin";

// unset($_SESSION["user"]);

// print_r($_SESSION);



//session_destroy() → supprimer toute la session
// $_SESSION = [];    
// session_destroy();

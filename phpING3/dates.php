<?php


/*
En PHP, une date = un nombre (timestamp)
Puis on la transforme en format lisible
*/

//  echo time();

// echo date("d/m/Y");
// echo date("d/m/Y H:i:s");


//Créer une date (mktime)
// $ts = mktime(14, 0, 0, 4, 17, 2026);

// echo date("d/m/Y H:i:s", $ts);




//Vérifier si une date est valide

// echo checkdate(6, 16, 2026);




//Obtenir les composants d'une date ==> Donne les infos sous forme de tableau
$info = getdate();

echo $info["mday"];     // jour
echo "<br>";
echo $info["month"];    // mois
echo "<br>";
echo $info["year"];     // année

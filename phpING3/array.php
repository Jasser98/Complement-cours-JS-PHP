<?php
/*
//Tableaux indicés
$tab = array("PHP","Java","Python");

echo "Premier langage : ".$tab[0];
echo "<br>";
*/

/*
//Tableaux associatifs
$etudiant = [
"nom"=>"Ali",
"age"=>22,
"ville"=>"Tunis"
];

echo "Nom : ".$etudiant["nom"];
echo "<br>";
echo "Age : ".$etudiant["age"];
*/

/*
//Création d’un tableau multidimensionnel
$tabmulti = [
    ["ligne 0-colonne 0","ligne 0-colonne 1","ligne 0-colonne 2"],
    ["ligne 1-colonne 0","ligne 1-colonne 1","ligne 1-colonne 2"],
    ["ligne 2-colonne 0","ligne 2-colonne 1","ligne 2-colonne 2"],
    ["ligne 3-colonne 0","ligne 3-colonne 1","ligne 3-colonne 2"]
];

echo "<h3>Tableau multidimensionnel</h3>";
echo "<table border='1' width='100%'>";

foreach($tabmulti as $ligne)
{
    echo "<tr>";

    foreach($ligne as $valeur)
    {
        echo "<td><h3>".$valeur."</h3></td>";
    }

    echo "</tr>";
}

echo "</table>";
*/


/*
//Détermination du nombre d’éléments dans un tableau (count())
$tab = ["PHP","Java","Python"];

echo "Nombre d'elements : ";
echo count($tab);
*/





// Lecture et affichage des éléments d’un tableau (print_r())
$tabmulti = [
    ["ligne 0-colonne 0","ligne 0-colonne 1","ligne 0-colonne 2"],
    ["ligne 1-colonne 0","ligne 1-colonne 1","ligne 1-colonne 2"],
    ["ligne 2-colonne 0","ligne 2-colonne 1","ligne 2-colonne 2"],
    ["ligne 3-colonne 0","ligne 3-colonne 1","ligne 3-colonne 2"]
];
echo "<pre>";
print_r($tabmulti);
echo "</pre>";

///////////////////////////////// Arret de cours T et U 



/*
//Lecture et affichage des éléments d’un tableau avec for
$montab = ["Paris","London","Brüssel"];

for($i=0; $i<count($montab); $i++)
{
    echo "L'élément $i est $montab[$i] <br>";
}
    */


/*
//Lecture et affichage des éléments d’un tableau avec foreach

$montab = ["Paris","London","Brüssel"];
foreach($montab as $ville)
{
    echo "La ville est : $ville <br>";
}
*/


/*
//Extraction d’une partie d’un tableau (array_slice())
// array_slice($tableau, $indice_depart, $nombre_elements)
$tab = ["PHP","Java","Python","C++","JavaScript"];

$result = array_slice($tab,1,3);
print_r($result);
echo "<br><br>";

$result1 = array_slice($tab,-3,2);
print_r($result1);
echo "<br><br>";

$tab1 = ["A","B","C","D","E","F","G","H"];

$result2 = array_slice($tab1,2,-4);
print_r($result2);

echo "<br><br>";

$result3 = array_slice($tab1,-5,-2);
print_r($result3);
*/



//Les fonctions pour ajouter et supprimer des éléments dans un tableau:
/*
//array_push() : Ajoute un ou plusieurs éléments à la fin d’un tableau.
$tab = ["PHP","Java"];

array_push($tab,"Python","C++");
print_r($tab);
echo "<br><br>";
*/

/*
//array_unshift() : Ajoute un ou plusieurs éléments au début d’un tableau.
$tab = ["Java","Python"];

array_unshift($tab,"PHP");
print_r($tab); 
echo "<br><br>";
*/


/*
//array_pop() : Supprime le dernier élément du tableau.
$tab = ["PHP","Java","Python"];
array_pop($tab);
print_r($tab);
echo "<br><br>";
*/

/*
//array_shift() : Supprime le premier élément du tableau.
$tab = ["PHP","Java","Python"];
array_shift($tab);
print_r($tab);
echo "<br><br>";
*/


/*
//unset() : Supprime un élément spécifique d’un tableau en utilisant son index.
$tab = ["PHP","Java","Python"];
unset($tab[1]);
print_r($tab);
*/

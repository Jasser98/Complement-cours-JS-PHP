<?php

// $chaine = 'Bonjour tout le monde';
// echo $chaine;


// $nom = "Jasser";
// echo "Bonjour $nom <br>"; 
// echo 'Bonjour $nom';









/*
// Sequences d'échappement en PHP
// 1️ Apostrophe  \'
echo "1- Apostrophe :<br>";
echo 'Aujourd\'hui il fait beau';
echo "<br><br>";


// 2️ Guillemets \"
echo "2- Guillemets :<br>";
echo "Il a dit \"Bonjour\"";
echo "<br><br>";


// 3️ Afficher le symbole $  \$
echo "3- Symbole dollar : <br>";
echo "Le prix est de 50\$";
echo "<br><br>";


// 4️ Antislash  \\
echo "4- Antislash :<br>";
echo "Voici un antislash : \\";
echo "<br><br>";


// 5️ Nouvelle ligne \n
echo "5- Nouvelle ligne :\n";
echo "Bonjour\nTout le monde";
echo "<br><br>";


// 6️ Tabulation \t
echo "6- Tabulation :<br>";
echo "Nom\tAge<br>";
echo "Ali\t25";
echo "<br><br>";


// 7️ Séquence octale (ASCII)    \115
echo "7- Code ASCII octal :<br>";
echo "\115\171\123\121\114";
echo "<br><br>";
*/


/*
//CONCATENATION . 
echo "Bonjour " . "tout le monde";
echo "<br><br>";
// CONCATENATION AVEC VARIABLES
$prenom = "Ali";
$nom = "Ben Ali";
echo "Bonjour " . $prenom . " " . $nom;
*/



/*
//LONGUEURS DES CHAÎNES DE CARACTÈRES ET FONCTIONS ASSOCIÉES
// strlen() : retourne la longueur d'une chaîne de caractères, c'est-à-dire le nombre de caractères qu'elle contient, y compris les espaces et les caractères spéciaux.
$texte = "Bonjour";
echo strlen($texte);
echo "<br>";

// ord() : retourne le code ASCII du premier caractère d'une chaîne de caractères. 
echo "2) Code ASCII de 'A' : ";
echo ord("A");
echo "<br>";

echo "Code ASCII de 'a' : ";
echo ord("a");
echo "<br><br>";

// chr() : retourne le caractère correspondant à un code ASCII donné.
echo "3) Caractère du code 65 : ";
echo chr(65);
echo "<br>";

echo "Caractère du code 97 : ";
echo chr(97);
echo "<br>";
*/


/*
// MANIPULATION DES CHAÎNES DE CARACTÈRES
$texte = "bonjour tout le monde";

// strtoupper() : convertit une chaîne de caractères en majuscules.
echo strtoupper($texte);
echo "<br><br>";

// strtolower() : convertit une chaîne de caractères en minuscules.
$texte2 = "BONJOUR TOUT LE MONDE";
echo strtolower($texte2);
echo "<br><br>";

// ucfirst() : convertit la première lettre d'une chaîne de caractères en majuscule.
echo ucfirst($texte);
echo "<br><br>";

// ucwords() : convertit la première lettre de chaque mot en majuscule.

echo ucwords($texte);
echo "<br><br>";

// trim() : supprime les espaces au début et à la fin d'une chaîne de caractères.
$texte3 = "   PHP est facile   ";
echo trim($texte3);
echo "<br>";
*/


/*
//RECHERCHE DE SOUS-CHAÎNES
$texte = "Bonjour tout le monde";

echo "Texte : ".$texte;
echo "<br><br>";
*/
/*
//strpos : retourne la position de la première occurrence d'une sous-chaîne dans une chaîne de caractères. Si la sous-chaîne n'est pas trouvée, elle retourne false.
echo "Position de 'tout' : ";
echo strpos($texte,"tout");
echo "<br><br>";
*/
/*
//strrpos : retourne la position de la dernière occurrence d'une sous-chaîne dans une chaîne de caractères. Si la sous-chaîne n'est pas trouvée, elle retourne false.
$texte2 = "PHP est facile et PHP est puissant";

echo "Dernière position de 'PHP' : ";
echo strrpos($texte2,"PHP");
echo "<br><br>";
*/

/*
//strstr : retourne la sous-chaîne trouvée à partir de la première occurrence d'une sous-chaîne dans une chaîne de caractères. Si la sous-chaîne n'est pas trouvée, elle retourne false.
echo "Sous chaine trouvée : ";
echo strstr($texte,"tout");
echo "<br>";
*/



//COMPARAISON DE CHAÎNES DE CARACTÈRES
/*
// ==
$mot1 = "PHP";
$mot2 = "PHP";

if($mot1 == $mot2)
{
    echo "1) Les chaines sont egales";
}
else
{
    echo "1) Les chaines sont differentes";
}

*/

/*
// !=
$mot3 = "PHP";
$mot4 = "php";

if($mot3 != $mot4)
{
    echo "2) Les chaines sont differentes";
}

*/



/*
// strcmp() : compare deux chaînes de caractères de manière sensible à la casse. Elle retourne 0 si les chaînes sont égales, un nombre négatif si la première chaîne est inférieure à la seconde, et un nombre positif si la première chaîne est supérieure à la seconde
echo "3) Comparaison avec strcmp : ";
echo strcmp("Bonjour","bonjour");
*/


/*
// strcasecmp() : compare deux chaînes de caractères de manière insensible à la casse. Elle retourne 0 si les chaînes sont égales, un nombre négatif si la première chaîne est inférieure à la seconde, et un nombre positif si la première chaîne est supérieure à la seconde.
echo "4) Comparaison sans majuscules : ";
echo strcasecmp("PHP","php");
*/


 
 //TRANSFORMATION DE CHAÎNES DE CARACTÈRES EN TABLEAUX
//explode(separateur , chaine) : divise une chaîne de caractères en un tableau en utilisant un séparateur spécifié. Le séparateur peut être un espace, une virgule, ou tout autre caractère.
$texte = "Bonjour tout le monde";
$tableau = explode(" ", $texte);
print_r($tableau);
echo implode(" ", $tableau);


/*
echo "<br><br>";
//implode(separateur , tableau) : prend un tableau et le transforme en une chaîne de caractères en utilisant un séparateur spécifié.
$langages = ["PHP","Java","Python"];
echo implode(" ", $langages);
*/






/*
//EXERCICE 
$etudiants = "Ali,Sara,Mehdi,Nour,Amine";

echo "Chaine originale : " . $etudiants . "<br><br>";

$tableau_etudiants = explode(",", $etudiants);

echo "Nombre total d'etudiants : " . count($tableau_etudiants) . "<br><br>";

// 4. Afficher le premier étudiant 
echo "Premier etudiant : " . $tableau_etudiants[0] . "<br><br>";

// 5. Afficher le dernier étudiant 
$dernier = $tableau_etudiants[count($tableau_etudiants)-1];
echo "Dernier etudiant : " . $dernier . "<br><br>";

// 6. Vérifier si Mehdi existe 
if(in_array("Mehdi", $tableau_etudiants)){
    echo "Etudiant trouvé <br><br>";
}else{
    echo "Etudiant non trouvé <br><br>";
}

// // 7. Transformer le tableau en nouvelle chaine avec | 
$nouvelle_chaine = implode(" | ", $tableau_etudiants);

echo "Nouvelle chaine : " . $nouvelle_chaine;
*/